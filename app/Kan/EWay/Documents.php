<?php
namespace App\Kan\EWay;
use App\Kan\EInvoice\{SaleSource,Approval,Payload,Registry};
use Illuminate\Support\Facades\{DB,Crypt};
use Illuminate\Support\Str;
use RuntimeException;
class Documents
{
    public static function read($id,$mode){return DB::table('kan_eway_documents')->where('id',$id)->where('mode',$mode)->first();}
    public static function forSale($id,$mode){return DB::table('kan_eway_documents')->where('sale_id',$id)->where('mode',$mode)->first();}
    public static function snapshot($r){return json_decode(Crypt::decryptString($r->encrypted_payload),true,512,JSON_THROW_ON_ERROR);}
    public static function result($r){return $r->encrypted_result?json_decode(Crypt::decryptString($r->encrypted_result),true,512,JSON_THROW_ON_ERROR):[];}
    private static function check($ok,$msg){if(!$ok)Profiles::fail($msg);}
    public static function build($sale,array $tax,array $x,$mode)
    {
        $tax['country']='IN';$tax['currency']='INR';
        // The e-invoice 30-day rule is not the EWB generation window.
        // The bridge must separately enforce IRN applicability and validate any linked IRN.
        $tax['aato_10crore_or_more']=false;
        $canonical=SaleSource::canonical($sale,$tax,$x);
        foreach($canonical['lines'] as $l)self::check(!$l['service'] && substr((string)$l['hsn_sac'],0,2)!=='99','Goods-only invoices are supported; service/SAC lines require separate review.');
        self::check(count($canonical['lines'])>0,'No goods found.');
        try{$payload=Payload::build($canonical,$tax);}catch(\InvalidArgumentException $e){Profiles::fail($e->getMessage());}
        $identity=['gstin'=>$tax['tax_id'],'buyer_gstin'=>$canonical['buyer']['tax_id'],'invoice_no'=>$canonical['number'],
            'invoice_date'=>$canonical['date'],'invoice_total'=>number_format($payload['ValDtls']['TotInvVal'],2,'.',''),'document_type'=>'INV'];
        $irn=strtolower(trim($x['irn']??''));
        $einvoice=Registry::get($sale->id,$mode);
        if($x['kind']==='generate'&&$einvoice&&$einvoice->status==='cancelled')self::check(false,'The linked ERP e-invoice is cancelled. Review the invoice before moving goods.');
        if($einvoice&&$einvoice->status==='registered'){
            $known=strtolower((string)(Registry::result($einvoice)['irn']??''));
            if($known){self::check(!$irn||$irn===$known,'IRN differs from the registered ERP e-invoice.');$irn=$known;}
        }
        if($x['kind']==='generate'){
            $today=new \DateTimeImmutable('today',new \DateTimeZone('Asia/Kolkata'));
            $d=new \DateTimeImmutable($canonical['date'],new \DateTimeZone('Asia/Kolkata'));
            self::check($d<=$today && $d->diff($today)->days<=180,'Generation requires a document dated within the preceding 180 days.');
            self::check(!$x['irn_required']||preg_match('/^[a-f0-9]{64}$/D',$irn),'Enter the verified IRN where applicable.');
            self::check(isset($x['distance_km'],$x['vehicle_type']) && in_array($x['vehicle_type'],['R','O'],true),'Road distance and vehicle type required.');
            self::check(!empty($x['vehicle_no'])&&preg_match('/^[A-Z0-9]{4,15}$/D',$x['vehicle_no']),'Enter a road vehicle number without spaces or punctuation.');
        }
        $transport=$x['kind']==='generate'?['mode'=>'road','vehicle_no'=>$x['vehicle_no'],'vehicle_type'=>$x['vehicle_type'],'distance_km'=>(int)$x['distance_km'],
            'transporter_id'=>$x['transporter_id']??null,'transporter_name'=>$x['transporter_name']??null,'transport_doc_no'=>$x['transport_doc_no']??null,'transport_doc_date'=>$x['transport_doc_date']??null]:null;
        if($transport){self::check((bool)$transport['transport_doc_no']===(bool)$transport['transport_doc_date'],'Transport document number and date must be provided together.');}
        return ['input'=>$x,'identity'=>$identity,'document_key'=>Payload::documentKey($canonical),'invoice_snapshot'=>$payload,
            'irn'=>$irn?:null,'transport'=>$transport,'source'=>'approved_erp_goods_invoice','dispatch'=>'seller_registered_address','delivery'=>'buyer_registered_address'];
    }
    private static function hash(array $snap){return hash('sha256',json_encode($snap,JSON_THROW_ON_ERROR));}
    public static function prepare($saleId,array $x,$mode,$actor)
    {
        return DB::transaction(function()use($saleId,$x,$mode,$actor){
            $sale=SaleSource::read($saleId,true);$key=SaleSource::location($sale);$tax=Profiles::tax($key,true);
            $profile=Profiles::row($key,true);$p=Profiles::assertUsable($profile,$mode);self::check($p['gstin']===$tax['tax_id'],'Saved location GSTIN has changed; reconfigure first.');
            Approval::assertApproved($sale);
            $snap=self::build($sale,$tax,$x,$mode);$doc=$snap['identity'];
            $old=DB::table('kan_eway_documents')->where('sale_id',$saleId)->where('mode',$mode)->lockForUpdate()->first();
            $data=['location_key'=>$key,'gstin'=>$p['gstin'],'document_key'=>$snap['document_key'],'invoice_no'=>$doc['invoice_no'],'invoice_date'=>$doc['invoice_date'],'invoice_total'=>$doc['invoice_total'],
                'fingerprint'=>self::hash($snap),'provider'=>$p['provider'],'endpoint_hash'=>Bridge::endpointHash($mode),'encrypted_payload'=>Crypt::encryptString(json_encode($snap,JSON_THROW_ON_ERROR)),
                'reference_number'=>$x['kind']==='associate'?$x['ewb_number']:null,'status'=>'prepared','updated_at'=>now()];
            if($old){
                self::check($old->status==='prepared'&&$old->document_key===$snap['document_key'],'A bill attempt already exists or invoice identity changed. Reconcile instead of generating again.');
                DB::table('kan_eway_documents')->where('id',$old->id)->update($data);$id=$old->id;
            }else{$id=DB::table('kan_eway_documents')->insertGetId($data+['sale_id'=>$saleId,'mode'=>$mode,'request_id'=>(string)Str::uuid(),'created_at'=>now()]);}
            Profiles::event($key,$actor,'prepare','prepared','Reviewed ERP source snapshot prepared.',$id);return $id;
        });
    }
    public static function perform($id,$mode,$action,$actor,array $extra=[])
    {
        $initial=self::read($id,$mode);abort_unless($initial,404);
        $ctx=DB::transaction(function()use($id,$initial,$mode,$action,$actor,$extra){
            $sale=null;$tax=null;
            if($action==='submit'){$sale=SaleSource::read($initial->sale_id,true);$tax=Profiles::tax(SaleSource::location($sale),true);}
            $pr=Profiles::row($initial->location_key,true);$p=Profiles::assertUsable($pr,$mode,$action==='submit');
            $row=DB::table('kan_eway_documents')->where('id',$id)->where('mode',$mode)->lockForUpdate()->first();abort_unless($row,404);
            self::check($row->gstin===$p['gstin']&&$row->provider===$p['provider']&&hash_equals($row->endpoint_hash,Bridge::endpointHash($mode)),'Restore original taxpayer/provider endpoint before reconciliation.');
            $snap=self::snapshot($row);$body=[];$op=$row->operation_id;
            if($action==='submit'){
                self::check($row->status==='prepared','Already attempted. Reconcile rather than retry.');
                self::check(SaleSource::location($sale)===$row->location_key && $tax['tax_id']===$row->gstin,'Invoice location or GSTIN changed.');
                Approval::assertApproved($sale);
                $fresh=self::build($sale,$tax,$snap['input'],$mode);
                self::check(hash_equals($row->fingerprint,self::hash($fresh)),'Invoice or registration changed. Prepare the corrected snapshot again.');
                $op=(string)Str::uuid();$operation=$snap['input']['kind'];
                $body=['identity'=>$snap['identity'],'invoice'=>$snap['invoice_snapshot'],'irn'=>$snap['irn'],'transport'=>$snap['transport'],'dispatch'=>$snap['dispatch'],'delivery'=>$snap['delivery'],'reference_number'=>$row->reference_number];
            }elseif($action==='status'){
                self::check($mode!=='local'&&$op&&in_array($row->status,['active','cancelled','pending','unknown','sending','checking','cancelling','updating'],true),'No external status to reconcile.');
                if(in_array($row->status,['sending','checking','cancelling','updating'],true))self::check(strtotime($row->updated_at)<time()-120,'Operation in flight; wait two minutes before reconciliation.');
                $operation='status';$body=['identity'=>$snap['identity'],'ewb_number'=>$row->ewb_number,'reference_number'=>$row->reference_number,'last_operation'=>$row->last_operation];
            }elseif(in_array($action,['cancel','vehicle'],true)){
                self::check($mode!=='local'&&$row->status==='active'&&$row->ewb_number,'Only a verified active external bill can be changed.');
                if($action==='cancel')self::check($row->generated_at_iso&&time()>=strtotime($row->generated_at_iso)&&time()-strtotime($row->generated_at_iso)<86400,'Cancellation requires a valid generation timestamp inside 24 hours; provider must also confirm eligibility.');
                else self::check($row->valid_until_iso&&strtotime($row->valid_until_iso)>time(),'Vehicle update requires currently valid bill.');
                $operation=$action;$op=(string)Str::uuid();$body=['identity'=>$snap['identity'],'ewb_number'=>$row->ewb_number]+$extra;
            }else throw new RuntimeException('Invalid action.');
            $working=$action==='status'?'checking':($action==='cancel'?'cancelling':($action==='vehicle'?'updating':'sending'));
            $attempt=(string)Str::uuid();
            DB::table('kan_eway_documents')->where('id',$id)->update(['status'=>$working,'operation_id'=>$op,'attempt_id'=>$attempt,'updated_at'=>now()]+($action==='status'?[]:['last_operation'=>$operation]));
            Profiles::event($row->location_key,$actor,$operation,$working,'Operation started.',$id);
            return [$row,$p,$snap,$operation,$op,$attempt,$working,$body];
        });
        list($row,$p,$snap,$operation,$op,$attempt,$working,$body)=$ctx;
        $result=null;$status='unknown';
        try{
            if($mode==='local'){
                $status=$operation==='associate'?'reference_only':'simulated';$result=['status'=>$status,'message'=>'Local record only. No provider or government contacted.'];
            }else{
                $result=Bridge::validateResult(Bridge::send($p,$mode,$operation,$row->request_id,$op,$body),$snap['identity'],$row->ewb_number,$row->reference_number);
                $status=$result['status'];
                if($row->ewb_number && $status==='rejected')throw new RuntimeException('Mutation rejection requires authoritative bill state.');
                if($operation==='generate'&&$status==='cancelled')throw new RuntimeException('Unexpected cancellation response.');
            }
        }catch(\Throwable $e){$result=null;$status='unknown';}
        try{
            DB::transaction(function()use($row,$result,$status,$attempt,$working,$actor,$operation){
                $locked=DB::table('kan_eway_documents')->where('id',$row->id)->lockForUpdate()->first();
                if(!$locked||$locked->attempt_id!==$attempt||$locked->status!==$working)return;
                $changes=['status'=>$status,'updated_at'=>now()];
                if($result!==null){
                    // Keep the last authoritative evidence when a pending response follows an active bill.
                    if(!$locked->ewb_number||in_array($status,['active','cancelled'],true))$changes['encrypted_result']=Crypt::encryptString(json_encode($result,JSON_THROW_ON_ERROR));
                    if(in_array($status,['active','cancelled'],true)){
                        $changes+=['ewb_number'=>(string)$result['ewb_number'],'generated_at_iso'=>$result['generated_at'],'valid_until_iso'=>$result['valid_until']];
                    }
                }
                DB::table('kan_eway_documents')->where('id',$row->id)->update($changes);
                Profiles::event($row->location_key,$actor,$operation,$status,$status==='unknown'?'Ambiguous result. Reconcile; do not resubmit.':'Operation completed: '.$status,$row->id,$result);
            });
        }catch(\Throwable $e){
            // Duplicate official number or storage failure: preserve ambiguity, never issue another submission.
            DB::table('kan_eway_documents')->where('id',$row->id)->where('attempt_id',$attempt)->where('status',$working)->update(['status'=>'unknown','updated_at'=>now()]);
        }
    }
}
