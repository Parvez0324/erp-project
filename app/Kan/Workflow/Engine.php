<?php
namespace App\Kan\Workflow;
use App\User;
use App\Kan\EInvoice\Access;
use Illuminate\Support\Facades\{DB,Crypt};
final class Engine
{
    private static function transactionRequired(): void {
        Policy::requireReady();
        if(DB::transactionLevel()<1) throw new \RuntimeException('Workflow guard requires the same database transaction as the document write/action.');
    }
    private static function adapter(string $module): DocumentAdapter {
        $a=Policy::adapter($module); if(!$a) Policy::fail('Verified transaction adapter is not registered.'); return $a;
    }
    public static function latest(string $module,int $id,bool $lock=false) {
        $q=DB::table('kan_workflow_requests')->where('module',$module)->where('document_id',$id)->orderByDesc('revision');
        if($lock)$q->lockForUpdate(); return $q->first();
    }
    public static function steps(int $id) {return DB::table('kan_workflow_steps')->where('request_id',$id)->orderBy('level')->get();}
    public static function snapshot($row): array {return json_decode(Crypt::decryptString($row->encrypted_snapshot),true,512,JSON_THROW_ON_ERROR);}
    private static function capture(DocumentAdapter $a,$doc): array {
        // Metadata is part of the immutable approved fingerprint, not separately client-controlled.
        return ['reference'=>$a->reference($doc),'maker_id'=>$a->makerId($doc),'currency'=>$a->currency($doc),'amount'=>$a->amount($doc),'document'=>$a->snapshot($doc)];
    }
    private static function hash(array $snapshot): string {return hash('sha256',json_encode($snapshot,JSON_THROW_ON_ERROR));}
    private static function close($row,string $status,?int $actor,string $reason): void {
        DB::table('kan_workflow_requests')->where('id',$row->id)->update(['status'=>$status,'updated_at'=>now()]);
        DB::table('kan_workflow_steps')->where('request_id',$row->id)->whereIn('status',['waiting','pending'])->update(['status'=>'skipped']);
        Policy::event($row->module,$row->id,$actor,$status,$reason);
    }
    // Call after draft persistence (within the host transaction) and before any financial posting, notification, dispatch etc.
    public static function submit(string $module,int $id,int $actor): ?int {
        self::transactionRequired(); $a=self::adapter($module);
        $doc=$a->load($id,true); $user=User::find($actor);
        abort_unless(Access::active($user)&&(int)auth()->id()===$actor&&$a->canSubmit($doc,$user),403);
        $p=Policy::get($module,true); $last=self::latest($module,$id,true);
        if(!$p->enabled&&!$last) return null;
        $snap=self::capture($a,$doc); $hash=self::hash($snap);
        if($last&&$last->status==='pending'){
            if(!hash_equals($last->fingerprint,$hash)) Policy::fail('Withdraw the changed pending request before resubmission.');
            return (int)$last->id;
        }
        if($last&&$last->status==='approved'&&hash_equals($last->fingerprint,$hash)) return (int)$last->id;
        if($last&&$last->status==='approved') self::close($last,'stale',$actor,'Document snapshot changed before resubmission.');
        if($p->enabled){
            $rules=json_decode($p->rules,true,512,JSON_THROW_ON_ERROR);
            try{$rule=RuleSet::choose($rules,$snap['currency'],$snap['amount']);}catch(\InvalidArgumentException $e){Policy::fail($e->getMessage());}
            $levels=$rule['levels']; $name=$rule['name']; $version=$p->version; $allowSelf=(bool)$p->allow_self;
        }else{
            // Disabling a policy does not waive an existing rejected/withdrawn/stale revision.
            $levels=self::steps($last->id)->pluck('approver_id')->map(function($v){return (int)$v;})->all();
            $version=$last->policy_version; $allowSelf=(bool)$last->allow_self; $name=$last->rule_name;
        }
        $levels=array_values(array_map('intval',$levels));
        if(!$levels||count($levels)>10||count($levels)!==count(array_unique($levels))||
            User::where('is_active',1)->whereIn('id',$levels)->count()!==count($levels)) Policy::fail('Configured approvers are unavailable. Ask the administrator to revise the policy.');
        $maker=(int)$snap['maker_id']; if($maker<1) Policy::fail('The source document must have a verified creator.');
        if(!$allowSelf&&(in_array($actor,$levels,true)||in_array($maker,$levels,true))) Policy::fail('Self-approval is disabled; choose reviewers who are not the creator or submitter.');
        $rid=DB::table('kan_workflow_requests')->insertGetId([
            'module'=>$module,'document_id'=>$id,'reference'=>mb_substr($snap['reference'],0,160),'revision'=>$last?$last->revision+1:1,
            'policy_version'=>$version,'rule_name'=>$name,'allow_self'=>$allowSelf,'maker_id'=>$maker,'submitted_by'=>$actor,
            'status'=>'pending','current_level'=>1,'fingerprint'=>$hash,'encrypted_snapshot'=>Crypt::encryptString(json_encode($snap,JSON_THROW_ON_ERROR)),
            'created_at'=>now(),'updated_at'=>now()
        ]);
        foreach($levels as $i=>$uid) DB::table('kan_workflow_steps')->insert(['request_id'=>$rid,'level'=>$i+1,'approver_id'=>$uid,'status'=>$i===0?'pending':'waiting']);
        Policy::event($module,$rid,$actor,'submitted','Rule '.$name.'; policy version '.$version.'.');
        return (int)$rid;
    }
    public static function assertApproved(string $module,int $id): void {
        self::transactionRequired(); $a=self::adapter($module); $doc=$a->load($id,true);
        $p=Policy::get($module,true); $r=self::latest($module,$id,true);
        if(!$r&&!$p->enabled)return;
        if(!$r||$r->status!=='approved'||!hash_equals($r->fingerprint,self::hash(self::capture($a,$doc)))) Policy::fail('Complete approval of this document revision before processing.');
    }
    public static function beforeChange(string $module,int $id): void {
        self::transactionRequired(); $a=self::adapter($module); $a->load($id,true);
        $r=self::latest($module,$id,true);
        if($r&&$r->status==='pending') Policy::fail('Withdraw pending approval before editing the document.');
        if($r&&$r->status==='approved') self::close($r,'stale',auth()->id(),'Material document change invalidated approval.');
    }
    public static function beforeDelete(string $module,int $id): void {
        self::transactionRequired(); self::adapter($module)->load($id,true);
        if(self::latest($module,$id,true)) Policy::fail('Document has approval history. Use the audited cancellation workflow instead of deleting.');
    }
    public static function decide(int $id,int $actor,string $decision,string $remark): string {
        Policy::requireReady(); abort_unless((int)auth()->id()===$actor&&Access::active(auth()->user()),403);
        if(!in_array($decision,['approve','reject','return'],true)||strlen($remark)>500||($decision!=='approve'&&trim($remark)==='')) Policy::fail('Provide a valid decision and reason.');
        $initial=DB::table('kan_workflow_requests')->where('id',$id)->first(); abort_unless($initial,404);
        return DB::transaction(function()use($initial,$actor,$decision,$remark){
            $a=self::adapter($initial->module); $doc=$a->load((int)$initial->document_id,true);
            $r=self::latest($initial->module,(int)$initial->document_id,true);
            if(!$r||(int)$r->id!==(int)$initial->id||$r->status!=='pending') Policy::fail('This revision is no longer pending.');
            $step=DB::table('kan_workflow_steps')->where('request_id',$r->id)->where('level',$r->current_level)->lockForUpdate()->first();
            abort_unless($step&&$step->status==='pending'&&(int)$step->approver_id===$actor,403);
            abort_unless($r->allow_self||((int)$r->maker_id!==$actor&&(int)$r->submitted_by!==$actor),403);
            if(!hash_equals($r->fingerprint,self::hash(self::capture($a,$doc)))){
                self::close($r,'stale',$actor,'Document changed after submission. Resubmit.');return 'stale';
            }
            $state=['approve'=>'approved','reject'=>'rejected','return'=>'returned'][$decision];
            DB::table('kan_workflow_steps')->where('id',$step->id)->update(['status'=>$state,'remark'=>$remark,'decided_at'=>now()]);
            Policy::event($r->module,$r->id,$actor,$decision,'Level '.$step->level.($remark!==''?': '.$remark:''));
            if($decision!=='approve'){self::close($r,$state,$actor,'Approval ended.');return $state;}
            $next=DB::table('kan_workflow_steps')->where('request_id',$r->id)->where('level',$step->level+1)->first();
            if($next){
                DB::table('kan_workflow_steps')->where('id',$next->id)->update(['status'=>'pending']);
                DB::table('kan_workflow_requests')->where('id',$r->id)->update(['current_level'=>$next->level,'updated_at'=>now()]);return 'pending';
            }
            DB::table('kan_workflow_requests')->where('id',$r->id)->update(['status'=>'approved','updated_at'=>now()]);
            Policy::event($r->module,$r->id,$actor,'final_approval','All levels approved. Final posting remains subject to the source module.');
            return 'approved';
        });
    }
    public static function withdraw(int $id,int $actor,string $reason): void {
        Policy::requireReady();abort_unless((int)auth()->id()===$actor&&Access::active(auth()->user()),403);
        if(trim($reason)===''||strlen($reason)>500) Policy::fail('Enter a withdrawal reason.');
        $initial=DB::table('kan_workflow_requests')->where('id',$id)->first();abort_unless($initial,404);
        DB::transaction(function()use($id,$initial,$actor,$reason){
            self::adapter($initial->module)->load((int)$initial->document_id,true);
            $r=self::latest($initial->module,(int)$initial->document_id,true);
            abort_unless($r&&(Access::admin()||(int)$r->submitted_by===$actor),403);
            if((int)$r->id!==$id||$r->status!=='pending') Policy::fail('Only the pending current revision may be withdrawn.');
            self::close($r,'withdrawn',$actor,$reason);
        });
    }
}
