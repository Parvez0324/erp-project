<?php
namespace App\Kan\EWay;
use GuzzleHttp\Client;
use RuntimeException;
class Bridge
{
    public static function mode()
    {
        $m=config('kan_eway.mode','local');
        if(!in_array($m,['local','sandbox','production'],true)) throw new RuntimeException('Invalid e-Way Bill mode.');
        if($m==='production' && (config('kan_eway.production_enabled')!==true || config('kan_eway.production_reviewed')!==true))
            throw new RuntimeException('Production is locked until provider and ERP controls are reviewed and enabled.');
        return $m;
    }
    public static function endpoint($mode)
    {
        if($mode==='local')return '';
        $url=(string)config('kan_eway.urls.'.$mode);
        $p=parse_url($url);
        if(!$p || ($p['scheme']??'')!=='https' || empty($p['host']) || isset($p['user'])||isset($p['pass'])||isset($p['query'])||isset($p['fragment']))
            throw new RuntimeException('Configure a trusted HTTPS KAN e-Way Bill adapter endpoint.');
        return $url;
    }
    public static function endpointHash($mode){return hash('sha256',self::endpoint($mode));}
    public static function send(array $p,$mode,$action,$request,$operation,array $body)
    {
        if($mode==='local')throw new RuntimeException('Local mode must never call the provider.');
        $url=self::endpoint($mode);
        $token=$p['tokens'][$mode]??null;
        if(!$token || empty($p['confirmed']))throw new RuntimeException('Provider onboarding and environment token required.');
        $client=new Client(['connect_timeout'=>5,'timeout'=>20,'http_errors'=>false,'allow_redirects'=>false,'verify'=>true]);
        $res=$client->post($url,['headers'=>['Authorization'=>'Bearer '.$token,'Accept'=>'application/json','Idempotency-Key'=>$action==='status'?(string)\Illuminate\Support\Str::uuid():$operation.':'.$action],
            'json'=>['version'=>1,'product'=>'ewaybill','mode'=>$mode,'gstin'=>$p['gstin'],'operation'=>$action,'request_id'=>$request,'operation_id'=>$operation,'data'=>$body]]);
        if($res->getStatusCode()<200||$res->getStatusCode()>=300)throw new RuntimeException('Uncertain adapter outcome.');
        $raw=(string)$res->getBody();if(strlen($raw)>1000000)throw new RuntimeException('Oversized response.');
        $r=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
        if(!is_array($r)||($r['request_id']??null)!==$request||($r['operation_id']??null)!==$operation||($r['mode']??null)!==$mode||($r['gstin']??null)!==$p['gstin'])
            throw new RuntimeException('Uncorrelated adapter response.');
        return $r;
    }
    public static function validateResult(array $r,array $identity,$knownNumber=null,$expectedNumber=null)
    {
        $st=$r['status']??'';
        if(!in_array($st,['active','cancelled','pending','rejected'],true))throw new RuntimeException('Unknown adapter status.');
        if(in_array($st,['active','cancelled'],true)){
            $number=(string)($r['ewb_number']??'');
            if(!preg_match('/^\d{12}$/D',$number)||($knownNumber && $knownNumber!==$number)||($expectedNumber && $expectedNumber!==$number))
                throw new RuntimeException('Invalid or mismatched e-Way Bill number.');
            $doc=$r['document']??[];
            foreach(['gstin','buyer_gstin','invoice_no','invoice_date','invoice_total','document_type'] as $k)
                if(!is_array($doc)||!isset($doc[$k])||(string)$doc[$k]!== (string)$identity[$k])throw new RuntimeException('Bill does not match the approved ERP invoice.');
            foreach(['generated_at','valid_until'] as $k){
                $v=(string)($r[$k]??'');$d=\DateTimeImmutable::createFromFormat(DATE_ATOM,$v);
                if(!$d||$d->format(DATE_ATOM)!==$v)throw new RuntimeException('Missing or invalid provider timestamp.');
            }
            if(strtotime($r['valid_until'])<strtotime($r['generated_at'])||empty($r['evidence'])||!is_array($r['evidence']))
                throw new RuntimeException('Missing verified government evidence.');
        }
        return $r;
    }
}
