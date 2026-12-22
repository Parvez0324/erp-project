<?php
namespace App\Kan\EInvoice;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;

class Registry
{
    public static function event($id,$actor,$action,$status,$message,$evidence=null)
    {
        DB::table('kan_einvoice_events')->insert(['document_id'=>$id,'actor_id'=>$actor,'action'=>$action,'status'=>$status,'message'=>$message,'encrypted_evidence'=>$evidence===null?null:Crypt::encryptString(json_encode($evidence,JSON_THROW_ON_ERROR)),'created_at'=>now()]);
    }
    public static function record($saleId,array $input,$mode,$actor)
    {
        return DB::transaction(function() use($saleId,$input,$mode,$actor){
            $sale=SaleSource::read($saleId,true);
            $p=SaleSource::profile($sale,true);
            if (!$p) SaleSource::fail('Configure the legal tax profile for this location.');
            Profiles::assertEnabled($sale,$mode);
            Approval::assertApproved($sale);
            $x=SaleSource::canonical($sale,$p,$input);
            $payload=Payload::build($x,$p);
            $fingerprint=hash('sha256',json_encode($x,JSON_THROW_ON_ERROR));
            $old=DB::table('kan_einvoice_documents')->where('sale_id',$saleId)->where('mode',$mode)->lockForUpdate()->first();
            if ($old) {
                if ($old->status==='prepared' || ($mode==='local' && $old->status==='simulated')) {
                    if ($old->document_key!==Payload::documentKey($x)) SaleSource::fail('Invoice legal identity changed. Review the previous document before proceeding.');
                    DB::table('kan_einvoice_documents')->where('id',$old->id)->update(['fingerprint'=>$fingerprint,'encrypted_payload'=>Crypt::encryptString(json_encode(['input'=>$input,'payload'=>$payload], JSON_THROW_ON_ERROR)),
                      'status'=>'prepared','updated_at'=>now(),'encrypted_result'=>null]);
                    self::event($old->id,$actor,'prepare','prepared','Prepared refreshed snapshot.');
                    return $old->id;
                }
                SaleSource::fail('An e-invoice record already exists. Reconcile status instead of submitting again.');
            }
            $id=DB::table('kan_einvoice_documents')->insertGetId([
                'sale_id'=>$saleId,'mode'=>$mode,'country'=>$x['country'],'location_key'=>$x['location'],
                'document_key'=>Payload::documentKey($x),'fingerprint'=>$fingerprint,'request_id'=>(string)Str::uuid(),
                'status'=>'prepared','actor_id'=>$actor,'encrypted_payload'=>Crypt::encryptString(json_encode(['input'=>$input,'payload'=>$payload],JSON_THROW_ON_ERROR)),
                'created_at'=>now(),'updated_at'=>now()]);
            self::event($id,$actor,'prepare','prepared','Validated and stored an immutable submission snapshot.');
            return $id;
        });
    }
    public static function get($saleId,$mode)
    {
        return DB::table('kan_einvoice_documents')->where('sale_id',$saleId)->where('mode',$mode)->first();
    }
    public static function snapshot($row) {return json_decode(Crypt::decryptString($row->encrypted_payload),true,512,JSON_THROW_ON_ERROR);}
    public static function result($row) {return $row->encrypted_result?json_decode(Crypt::decryptString($row->encrypted_result),true,512,JSON_THROW_ON_ERROR):[];}

    public static function perform($saleId,$mode,$action,$actor,array $cancel=[])
    {
        // Lock sale and document in the same order as prepare. Network call occurs AFTER commit.
        $context=DB::transaction(function() use($saleId,$mode,$action,$actor,$cancel){
            $sale=SaleSource::read($saleId,true);
            $p=SaleSource::profile($sale,true);
            if (!$p) SaleSource::fail('Location profile is missing.');
            Bridge::configured($p,$mode);
            $row=DB::table('kan_einvoice_documents')->where('sale_id',$saleId)->where('mode',$mode)->lockForUpdate()->first();
            if (!$row || $row->country!==$p['country'] || $row->location_key!==SaleSource::location($sale))
                SaleSource::fail('No matching document for this mode and location.');
            $snap=self::snapshot($row);
            $sellerTax=$row->country==='IN'?($snap['payload']['SellerDtls']['Gstin']??''):($snap['payload']['seller']['tax_id']??'');
            if ($sellerTax!==($p['tax_id']??'')) SaleSource::fail('Original taxpayer profile has changed. Restore the correct registration before reconciliation.');
            $body=[];
            if ($action==='submit') {
                Profiles::assertEnabled($sale,$mode);
                Approval::assertApproved($sale);
                if ($row->status!=='prepared') SaleSource::fail('Submission has already been attempted. Use status reconciliation.');
                $x=SaleSource::canonical($sale,$p,$snap['input']);
                $payload=Payload::build($x,$p);
                if (!hash_equals($row->fingerprint,hash('sha256',json_encode($x,JSON_THROW_ON_ERROR)))) SaleSource::fail('Invoice changed. Review and prepare again.');
                $body=['payload'=>$payload];
            } elseif ($action==='status') {
                // Sending may have timed out/crashed; status only, never re-send the invoice.
                if (!in_array($row->status,['pending','submitted','unknown','sending','cancelling','checking'],true))
                    SaleSource::fail('No pending provider outcome.');
                if (in_array($row->status,['sending','cancelling','checking'],true) && strtotime($row->updated_at)>time()-120)
                    SaleSource::fail('Request is in flight. Wait 2 minutes before reconciliation.');
            } elseif ($action==='cancel') {
                if ($mode==='local' || $row->country!=='IN' || $row->status!=='registered')
                    SaleSource::fail('Only an externally registered India IRN can be cancelled here.');
                $last=self::result($row);
                $ack=\DateTimeImmutable::createFromFormat(DATE_ATOM,(string)($last['ack_date']??''));
                if (!$ack || time()<$ack->getTimestamp() || time()-$ack->getTimestamp()>=86400)
                    SaleSource::fail('Cancellation requires a valid acknowledgement timestamp within the IRP 24-hour window.');
                $body=['irn'=>$last['irn'],'reason'=>$cancel['reason'],'remarks'=>$cancel['remarks']];
            } else throw new RuntimeException('Invalid operation.');
            $working=$action==='cancel'?'cancelling':($action==='submit'?'sending':'checking');
            // A checking process that crashes can be recovered after timeout as unknown.
            DB::table('kan_einvoice_documents')->where('id',$row->id)->update(['status'=>$working,'updated_at'=>now()]+($action==='submit'?['submitted_at'=>now()]:[]));
            self::event($row->id,$actor,$action,$working,'Operation started.');
            return [$row,$p,$body,$working];
        });
        list($row,$p,$body,$working)=$context;
        try {
            $result=Bridge::send($p,$mode,$action,$row->request_id,$row->country,$body);
            if ($action==='cancel' && !in_array($result['status'],['cancelled','pending','registered'],true)) throw new RuntimeException('Cancellation outcome unclear.');
            if ($action==='submit' && $result['status']==='cancelled') throw new RuntimeException('Unexpected cancellation response.');
            $status=$result['status'];
        } catch (\Throwable $e) {
            // Never persist secret tokens, transport exceptions or untrusted provider error text in logs.
            $result=null;$status='unknown';
        }
        DB::transaction(function() use($row,$working,$result,$status,$actor,$action){
            $locked=DB::table('kan_einvoice_documents')->where('id',$row->id)->lockForUpdate()->first();
            if ($locked->status!==$working) return; // A concurrent reconciliation already resolved it.
            $changes=['status'=>$status,'updated_at'=>now()];
            if ($result!==null) {
                $changes['encrypted_result']=Crypt::encryptString(json_encode($result,JSON_THROW_ON_ERROR));
                $changes['provider_reference']=substr((string)($result['provider_reference']??$result['irn']??''),0,190)?:$locked->provider_reference;
                $changes['resolved_at']=now();
            }
            DB::table('kan_einvoice_documents')->where('id',$row->id)->update($changes);
            self::event($row->id,$actor,$action,$status,$status==='unknown'?'Ambiguous transport/response. Do not resubmit. Reconcile.':'Operation completed: '.$status,$result);
        });
    }
}
