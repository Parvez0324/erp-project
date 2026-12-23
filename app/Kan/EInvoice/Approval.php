<?php
namespace App\Kan\EInvoice;

use App\User;
use Modules\Sale\Entities\Sale;
use Illuminate\Support\Facades\{DB,Schema,Crypt};
use Illuminate\Validation\ValidationException;

class Approval
{
    public static function ready()
    {
        return Schema::hasTable('kan_invoice_policy') && Schema::hasTable('kan_invoice_approvals') &&
            Schema::hasTable('kan_invoice_approval_steps') && Schema::hasTable('kan_invoice_approval_events');
    }
    public static function fail($message){throw ValidationException::withMessages(['approval'=>$message]);}
    public static function policy($lock=false)
    {
        if(!self::ready()) self::fail('Install the invoice-approval migration first.');
        $q=DB::table('kan_invoice_policy')->where('id',1);
        if($lock) $q->lockForUpdate();
        $p=$q->first();
        if(!$p) self::fail('Approval policy is missing. Contact the administrator.');
        return $p;
    }
    public static function latest($saleId,$lock=false)
    {
        $q=DB::table('kan_invoice_approvals')->where('sale_id',$saleId)->orderByDesc('revision');
        if($lock) $q->lockForUpdate();
        return $q->first();
    }
    public static function steps($id){return DB::table('kan_invoice_approval_steps')->where('approval_id',$id)->orderBy('level')->get();}
    public static function event($id,$saleId,$actor,$action,$message)
    {
        DB::table('kan_invoice_approval_events')->insert(['approval_id'=>$id,'sale_id'=>$saleId,'actor_id'=>$actor,'action'=>$action,'message'=>$message,'created_at'=>now()]);
    }
    public static function savePolicy($enabled,$allowSelf,array $levels,$actor)
    {
        DB::transaction(function()use($enabled,$allowSelf,$levels,$actor){
            $p=self::policy(true);
            $ids=array_values(array_map('intval',$levels));
            if(($enabled && count($ids)<1)||count($ids)>10||count($ids)!==count(array_unique($ids)))
                self::fail('Select one to ten different active approvers in sequence.');
            if(User::query()->where('is_active',1)->whereIn('id',$ids)->count()!==count($ids))
                self::fail('Every approver must be an active ERP user.');
            DB::table('kan_invoice_policy')->where('id',1)->update(['enabled'=>$enabled,'allow_self'=>$allowSelf,'levels'=>json_encode($ids,JSON_THROW_ON_ERROR),'version'=>$p->version+1,'updated_by'=>$actor,'updated_at'=>now()]);
            self::event(null,null,$actor,'policy_changed','Policy version '.($p->version+1).'; enabled='.($enabled?'yes':'no').'; self approval='.($allowSelf?'yes':'no').'; ordered user IDs='.implode(',',$ids));
        });
    }
    public static function eligible(Sale $s){return (int)$s->type===1 && !(int)$s->is_draft;}
    public static function getSale($id,$lock=false)
    {
        $q=Sale::query()->whereKey($id)->where('type',1)->where('is_draft',0);
        if($lock) $q->lockForUpdate();
        return $q->firstOrFail();
    }
    // Payment/status and legacy posting fields are deliberately excluded to avoid reapproval due to cash collection.
    // Include all financial/document identity data and relevant party fields; capture without credential fields.
    public static function snapshot(Sale $sale)
    {
        $sale->load('items.productSku.product','customer');
        $header=[];
        foreach(['id','invoice_no','date','ref_no','customer_id','agent_user_id','saleable_type','saleable_id','amount','total_quantity','total_discount','total_tax','tax_id','shipping_charge','other_charge','payable_amount','discount_amount','discount_type','notes','return_status'] as $key)
            $header[$key]=(string)$sale->$key;
        $buyer=[];
        foreach(['id','name','business_name','tax_number','country_id','state','city','address','email'] as $key)
            $buyer[$key]=(string)$sale->customer->$key;
        $lines=[];
        foreach($sale->items->sortBy('id') as $line){
            $item=[];
            foreach(['id','productable_id','productable_type','product_sku_id','quantity','price','tax','discount','sub_total','return_quantity','return_amount'] as $key)
                $item[$key]=(string)$line->$key;
            $item['description']=(string)optional($line->productSku->product)->product_name;
            $item['product_type']=(string)optional($line->productSku->product)->product_type;
            $lines[]=$item;
        }
        $p=SaleSource::profile($sale);
        $seller=$p?array_intersect_key($p,array_flip(['country','currency','tax_id','name','address','city','state_code','postal_code','emirate','endpoint_id','endpoint_scheme'])):[];
        if(($p['country']??'')==='AE') $seller+=array_intersect_key($p,array_flip(['tin','vat_status','legal_registration_id','legal_registration_type','registration_authority','passport_country']));
        ksort($seller);
        return ['invoice'=>$header,'buyer'=>$buyer,'seller'=>$seller,'items'=>$lines];
    }
    public static function hash(array $snapshot){return hash('sha256',json_encode($snapshot,JSON_THROW_ON_ERROR));}
    public static function historicalSnapshot($row){return json_decode(Crypt::decryptString($row->encrypted_snapshot),true,512,JSON_THROW_ON_ERROR);}
    public static function submit($id,$actor,$automatic=false)
    {
        return DB::transaction(function()use($id,$actor,$automatic){
            $sale=self::getSale($id,true); $user=User::find($actor);
            if(!Access::owner($sale,$user)) self::fail('Only the invoice creator or a system administrator may submit it.');
            $policy=self::policy(true);$last=self::latest($id,true);
            if(!$policy->enabled && !$last) return null; // future unsubmitted invoice is not subject to disabled policy
            if($last && $last->status==='pending') {
                if($automatic) return $last->id;
                self::fail('This invoice already has a pending approval request.');
            }
            $snap=self::snapshot($sale);$hash=self::hash($snap);
            if($last && $last->status==='approved' && hash_equals($last->fingerprint,$hash)) return $last->id;
            if(DB::table('kan_einvoice_documents')->where('sale_id',$id)->where('mode','production')->whereNotIn('status',['prepared'])->exists())
                self::fail('Production submission already attempted. Preserve the original invoice and reconcile.');
            // Disabling the policy never waives existing requests, including rejected/withdrawn revisions.
            $levels=$policy->enabled?json_decode($policy->levels,true):self::steps($last->id)->pluck('approver_id')->all();
            $allowSelf=$policy->enabled?(bool)$policy->allow_self:(bool)$last->allow_self;
            $version=$policy->enabled?$policy->version:$last->policy_version;
            if($policy->enabled) $levels=\App\Kan\Workflow\Policy::invoiceLevels($sale,$levels); // KAN_WORKFLOW_RULES_V1
            $levels=array_values(array_map('intval',$levels));
            if(!$levels || count($levels)>10 || count($levels)!==count(array_unique($levels)) ||
                User::query()->where('is_active',1)->whereIn('id',$levels)->count()!==count($levels))
                self::fail('Configured approvers are unavailable. Ask the administrator to update the workflow.');
            if(!$allowSelf && (in_array((int)$actor,$levels,true)||in_array((int)$sale->created_by,$levels,true)))
                self::fail('Self-approval is disabled. Ask another authorised submitter or update the approval policy.');
            $req=DB::table('kan_invoice_approvals')->insertGetId(['sale_id'=>$id,'revision'=>$last?$last->revision+1:1,'policy_version'=>$version,
                'allow_self'=>$allowSelf,'status'=>'pending','current_level'=>1,'submitted_by'=>$actor,
                'fingerprint'=>$hash,'encrypted_snapshot'=>Crypt::encryptString(json_encode($snap,JSON_THROW_ON_ERROR)),
                'created_at'=>now(),'updated_at'=>now()]);
            foreach($levels as $i=>$uid) DB::table('kan_invoice_approval_steps')->insert(['approval_id'=>$req,'level'=>$i+1,'approver_id'=>$uid,'status'=>$i===0?'pending':'waiting']);
            self::event($req,$id,$actor,'submitted','Submitted for sequential approval; policy version '.$version.'.');
            return $req;
        });
    }
    // Called only on the normal non-preview invoice submission; no action if feature is not enabled.
    public static function autoSubmit($sale,$actor,$preview=false)
    {
        if($preview || !($sale instanceof Sale) || !self::eligible($sale)) return;
        if(!self::ready()) {if(Schema::hasTable('kan_invoice_policy')) self::fail('Approval migration incomplete.'); return;}
        // Store runs within a transaction; failure aborts that invoice submission.
        self::submit($sale->id,$actor,true);
    }
    public static function decide($id,$actor,$decision,$remark)
    {
        $initial=DB::table('kan_invoice_approvals')->where('id',$id)->first();
        abort_unless($initial,404);
        return DB::transaction(function()use($initial,$actor,$decision,$remark){
            $sale=self::getSale($initial->sale_id,true);
            $row=self::latest($sale->id,true);
            if(!$row || (int)$row->id!==(int)$initial->id || $row->status!=='pending') self::fail('Request is no longer pending.');
            $user=User::find($actor); if(!Access::active($user)) abort(403);
            $step=DB::table('kan_invoice_approval_steps')->where('approval_id',$row->id)->where('level',$row->current_level)->lockForUpdate()->first();
            if(!$step || $step->status!=='pending' || (int)$step->approver_id!==(int)$actor) abort(403);
            if(!$row->allow_self && (int)$row->submitted_by===(int)$actor) abort(403);
            if(!hash_equals($row->fingerprint,self::hash(self::snapshot($sale)))){
                self::close($row,'stale',$actor,'Invoice or master information changed; submit a new revision.');
                return 'stale';
            }
            if($decision==='reject' && trim($remark)==='') self::fail('Enter a rejection reason.');
            DB::table('kan_invoice_approval_steps')->where('id',$step->id)->update(['status'=>$decision==='approve'?'approved':'rejected','remark'=>$remark,'decided_at'=>now()]);
            self::event($row->id,$sale->id,$actor,$decision,'Level '.$step->level.($remark!==''?' — '.$remark:''));
            if($decision==='reject'){
                self::close($row,'rejected',$actor,'Approval rejected.');
                return 'rejected';
            }
            $next=DB::table('kan_invoice_approval_steps')->where('approval_id',$row->id)->where('level',$step->level+1)->first();
            if($next){
                DB::table('kan_invoice_approval_steps')->where('id',$next->id)->update(['status'=>'pending']);
                DB::table('kan_invoice_approvals')->where('id',$row->id)->update(['current_level'=>$next->level,'updated_at'=>now()]);
                return 'pending';
            }
            DB::table('kan_invoice_approvals')->where('id',$row->id)->update(['status'=>'approved','updated_at'=>now()]);
            self::event($row->id,$sale->id,$actor,'final_approval','All configured levels approved.');
            return 'approved';
        });
    }
    private static function close($row,$state,$actor,$message)
    {
        DB::table('kan_invoice_approvals')->where('id',$row->id)->update(['status'=>$state,'updated_at'=>now()]);
        DB::table('kan_invoice_approval_steps')->where('approval_id',$row->id)->whereIn('status',['pending','waiting'])->update(['status'=>'skipped']);
        self::event($row->id,$row->sale_id,$actor,$state,$message);
    }
    public static function withdraw($id,$actor,$reason)
    {
        $initial=DB::table('kan_invoice_approvals')->where('id',$id)->first();abort_unless($initial,404);
        DB::transaction(function()use($initial,$actor,$reason){
            $sale=self::getSale($initial->sale_id,true);$row=self::latest($sale->id,true);
            $user=User::find($actor);
            abort_unless($row && Access::active($user) && (Access::admin($user)||(int)$row->submitted_by===(int)$actor),403);
            if((int)$row->id!==(int)$initial->id || $row->status!=='pending') self::fail('Only a pending current revision can be withdrawn.');
            self::close($row,'withdrawn',$actor,$reason);
        });
    }
    public static function invalidateForChange($saleId,$actor)
    {
        if(!self::ready()) return;
        $row=self::latest($saleId,true);
        if($row && $row->status==='pending') self::fail('Withdraw the pending invoice approval before editing the invoice.');
        if($row && $row->status==='approved') self::close($row,'stale',$actor,'Invoice mutation invalidated approval.');
    }
    // Called inside the same sale lock / DB transaction as gateway preparation/submission.
    public static function assertApproved(Sale $sale)
    {
        if(!self::eligible($sale)) self::fail('Only final regular sales invoices are supported.');
        $policy=self::policy(true);$row=self::latest($sale->id,true);
        if(!$row && !$policy->enabled) return;
        if(!$row || $row->status!=='approved' || !hash_equals($row->fingerprint,self::hash(self::snapshot($sale))))
            self::fail('Submit the current invoice revision for approval and complete every level before e-Invoicing.');
    }
    public static function allowed(Sale $sale)
    {
        if(!self::eligible($sale)) return true;
        if(!self::ready()) return false;
        $p=self::policy();$r=self::latest($sale->id);
        return (!$r && !$p->enabled)||($r && $r->status==='approved' && hash_equals($r->fingerprint,self::hash(self::snapshot($sale))));
    }
}
