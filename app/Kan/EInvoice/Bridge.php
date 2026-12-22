<?php
namespace App\Kan\EInvoice;

use GuzzleHttp\Client;
use RuntimeException;

class Bridge
{
    public static function mode()
    {
        $mode=config('kan_einvoice.mode','local');
        if (!in_array($mode,['local','sandbox','production'],true)) throw new RuntimeException('Invalid e-invoice mode.');
        if ($mode==='production' && (config('kan_einvoice.production_enabled')!==true || config('kan_einvoice.production_reviewed')!==true))
            throw new RuntimeException('Production tax submissions are disabled.');
        return $mode;
    }
    public static function configured(array $p,$mode)
    {
        if ($mode==='local') return;
        $url=$p['bridge_url']??'';
        $parts=parse_url($url);
        if (!$parts || ($parts['scheme']??'')!=='https' || empty($parts['host']) ||
            isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment']) || empty($p['bridge_token']))
            throw new RuntimeException('Configure an approved HTTPS adapter endpoint and token in the regional profile.');
        if (($p['mandatory_confirmed']??false)!==true)
            throw new RuntimeException('Confirm taxpayer scope, registration and provider onboarding before external submissions.');
    }

    public static function send(array $p,$mode,$action,$requestId,$country,array $body=[])
    {
        self::configured($p,$mode);
        if ($mode==='local') return ['status'=>'simulated','message'=>'Local simulation only. No tax authority or ASP contacted.'];
        // This endpoint is a custom KAN bridge contract, not an IRP or ASP vendor URL.
        // NO automatic retry of a submission; ambiguous outcomes are reconciled by request_id.
        $client=new Client(['connect_timeout'=>5,'timeout'=>20,'http_errors'=>false,'allow_redirects'=>false,'verify'=>true]);
        $res=$client->post($p['bridge_url'],[
            'headers'=>['Authorization'=>'Bearer '.$p['bridge_token'],'Accept'=>'application/json','Idempotency-Key'=>$requestId.':'.$action],
            'json'=>['version'=>1,'country'=>$country,'mode'=>$mode,'operation'=>$action,'request_id'=>$requestId,'data'=>$body],
        ]);
        if ($res->getStatusCode()<200 || $res->getStatusCode()>=300) throw new RuntimeException('Uncertain provider result. Reconcile using the original request ID.');
        $data=json_decode((string)$res->getBody(),true);
        if (!is_array($data) || ($data['request_id']??'')!==$requestId || ($data['mode']??'')!==$mode || ($data['country']??'')!==$country)
            throw new RuntimeException('Uncorrelated provider response.');
        $st=$data['status']??'';
        $allowed=$country==='IN'?['pending','registered','rejected','cancelled']:['pending','submitted','delivered','rejected'];
        if (!in_array($st,$allowed,true)) throw new RuntimeException('Unrecognized response status.');
        if ($st==='registered' && (!preg_match('/^[a-fA-F0-9]{64}$/D',(string)($data['irn']??'')) ||
            empty($data['ack_no']) || empty($data['ack_date']) || empty($data['signed_qr_code']) || empty($data['signed_invoice'])))
            throw new RuntimeException('Missing IRP registration evidence.');
        if ($country==='AE' && in_array($st,['submitted','delivered'],true) && empty($data['provider_reference']))
            throw new RuntimeException('Missing ASP tracking reference.');
        if ($country==='AE' && $st==='delivered' && (($data['buyer_delivery_status']??'')!=='accepted' || ($data['tax_reporting_status']??'')!=='accepted'))
            throw new RuntimeException('UAE delivery and tax reporting acknowledgements are not both confirmed.');
        // Bridge is responsible for verifying authenticity of signatures and provider evidence.
        return $data;
    }
}
