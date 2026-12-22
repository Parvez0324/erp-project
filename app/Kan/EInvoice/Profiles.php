<?php
namespace App\Kan\EInvoice;
use Illuminate\Support\Facades\{DB,Schema,Crypt};
use Illuminate\Support\Str;
use Modules\Inventory\Entities\{ShowRoom,WareHouse};
use GuzzleHttp\Client;
use RuntimeException;

class Profiles
{
    public static function ready(){return Schema::hasTable('kan_einvoice_profiles') && Schema::hasTable('kan_einvoice_config_events');}
    public static function locations()
    {
        $list=[];
        foreach(['showroom'=>ShowRoom::class,'warehouse'=>WareHouse::class] as $type=>$class){
            foreach($class::query()->orderBy('id')->get(['id','name']) as $row) $list[$type.':'.$row->id]=$row->name.' ('.$type.':'.$row->id.')';
        }
        return $list;
    }
    public static function row($key,$lock=false)
    {
        if(!self::ready()) return null;
        $q=DB::table('kan_einvoice_profiles')->where('location_key',$key);
        if($lock) $q->lockForUpdate();
        return $q->first();
    }
    public static function raw($row)
    {
        return json_decode(Crypt::decryptString($row->encrypted_profile),true,512,JSON_THROW_ON_ERROR);
    }
    public static function get($key,$lock=false)
    {
        if(!$key) return null;
        $row=self::row($key,$lock);
        if(!$row) return config('kan_einvoice.profiles', [])[$key]??null; // former settings retained for reconciliation; new pushes require a saved v2 profile.
        $p=self::raw($row);
        $mode=config('kan_einvoice.mode','local');
        $p['bridge_url']=config('kan_einvoice_admin.bridge_urls.'.$row->country.'.'.$mode);
        // Tokens are environment-specific. Never fall back from sandbox to production credentials.
        $p['bridge_token']=$p['tokens'][$mode]??null;unset($p['tokens']);
        $p['enabled']=(bool)$row->enabled;$p['start_date']=$row->start_date;
        return $p;
    }
    public static function assertEnabled($sale,$mode)
    {
        $key=SaleSource::location($sale);$row=self::row($key,true);
        if(!$row || !$row->enabled || !$row->start_date || !$sale->date || substr((string)$sale->date,0,10)<$row->start_date)
            SaleSource::fail('Enable e-Invoicing for this legal location and ensure invoice date is on or after its start date.');
        if($row->country==='AE'){
            try{UaeProfile::assertSupported(self::get($key),$mode);}
            catch(\InvalidArgumentException $e){SaleSource::fail($e->getMessage());}
        }
        if($mode!=='local' && ($row->connection_status!=='verified' || $row->tested_mode!==$mode || !hash_equals((string)$row->connection_fingerprint,self::connectionHash(self::get($key),$mode))))
            SaleSource::fail('Test the saved regional provider connection in the current environment before pushing.');
    }
    private static function connectionHash(array $p,$mode)
    {
        $identity=[$mode,$p['country'],$p['tax_id'],$p['bridge_url']??null,$p['bridge_token']??null];
        if($p['country']==='AE' && isset($p['uae_profile_version'])) $identity[] = array_intersect_key($p,array_flip(['tin','endpoint_id','endpoint_scheme','provider_name','provider_username','onboarding_status','vat_status','legal_registration_id','legal_registration_type']));
        return hash_hmac('sha256',json_encode($identity,JSON_THROW_ON_ERROR),config('app.key'));
    }
    private static function event($key,$actor,$action,$revision)
    {
        DB::table('kan_einvoice_config_events')->insert(['location_key'=>$key,'actor_id'=>$actor,'action'=>$action,'revision'=>$revision,'created_at'=>now()]);
    }
    public static function save($key,array $data,$actor)
    {
        if(!array_key_exists($key,self::locations())) SaleSource::fail('Choose an existing ERP location.');
        DB::transaction(function()use($key,$data,$actor){
            $row=self::row($key,true);$old=$row?self::raw($row):[];
            // Reject stale settings saves, including concurrent first saves.
            if((int)($data['revision']??0)!==($row?(int)$row->revision:0)) SaleSource::fail('Configuration changed. Refresh this page before saving.');
            $country=$data['country'];$enabled=(bool)($data['enabled']??false);
            if(DB::table('kan_einvoice_documents')->where('location_key',$key)->whereIn('mode',['sandbox','production'])->whereNotIn('status',['prepared'])->exists()){
                $prior=$row?$old:(config('kan_einvoice.profiles',[])[$key]??[]);
                if(($prior['country']??'')!==$country || ($prior['tax_id']??'')!==$data['tax_id'] || ($row && ($old['provider_name']??'')!==$data['provider_name']))
                    SaleSource::fail('Existing external records depend on this registration/provider. Do not change identity; reconcile first and use a new location for a new registration.');
            }
            $p=array_intersect_key($data,array_flip(['country','name','tax_id','address','city','state_code','postal_code','emirate','endpoint_id','endpoint_scheme','provider_name','provider_username','tin','vat_status','legal_registration_type','legal_registration_id','registration_authority','passport_country','entity_type','revenue_band','scope_status','onboarding_status','uae_profile_version']));
            $p['currency']=$country==='IN'?'INR':'AED';
            // Remove other jurisdiction data; do not keep old identity-specific secrets after a country change.
            foreach($country==='IN'?['emirate','endpoint_id','endpoint_scheme','tin','vat_status','legal_registration_type','legal_registration_id','registration_authority','passport_country','entity_type','revenue_band','scope_status','onboarding_status','uae_profile_version']:['state_code','postal_code'] as $k) unset($p[$k]);
            $p['aato_10crore_or_more']=$country==='IN'?(bool)$data['aato_10crore_or_more']:null;
            $p['mandatory_confirmed']=(bool)($data['mandatory_confirmed']??false);
            $p['tokens']=$row && $row->country===$country && ($old['tax_id']??null)===$data['tax_id'] && ($old['provider_name']??null)===$data['provider_name']?($old['tokens']??[]):[];
            // Existing secrets never return in HTML. Explicit new token replaces only that environment.
            foreach(['sandbox','production'] as $mode) if(!empty($data[$mode.'_token'])) $p['tokens'][$mode]=$data[$mode.'_token'];
            $rev=$row?$row->revision+1:1;
            $values=['country'=>$country,'enabled'=>$enabled,'start_date'=>$data['start_date']??null,'revision'=>$rev,
                'encrypted_profile'=>Crypt::encryptString(json_encode($p,JSON_THROW_ON_ERROR)),'connection_status'=>'not_verified',
                'tested_mode'=>null,'connection_fingerprint'=>null,'tested_at'=>null,'updated_by'=>$actor,'updated_at'=>now()];
            if($row) DB::table('kan_einvoice_profiles')->where('location_key',$key)->update($values);
            else DB::table('kan_einvoice_profiles')->insert(['location_key'=>$key,'created_at'=>now()]+$values);
            self::event($key,$actor,'saved',$rev);
        });
    }
    public static function disable($key,$actor)
    {
        DB::transaction(function()use($key,$actor){
            $row=self::row($key,true);abort_unless($row,404);
            DB::table('kan_einvoice_profiles')->where('location_key',$key)->update(['enabled'=>false,'revision'=>$row->revision+1,'updated_at'=>now(),'updated_by'=>$actor]);
            // Disconnect means disable new pushes, not destroy credentials for outstanding reconciliations.
            self::event($key,$actor,'disabled',$row->revision+1);
        });
    }
    public static function test($key,$actor)
    {
        $row=self::row($key);abort_unless($row,404);
        try{$mode=Bridge::mode();}catch(\RuntimeException $e){SaleSource::fail($e->getMessage());}
        $p=self::get($key);$status='not_verified';
        if($mode==='local') $status='local_only';
        else {
            try{
                if($p['country']==='AE') UaeProfile::assertSupported($p,$mode);
                Bridge::configured($p,$mode);
                $challenge=(string)Str::uuid();
                $client=new Client(['connect_timeout'=>5,'timeout'=>15,'http_errors'=>false,'allow_redirects'=>false,'verify'=>true]);
                // Dedicated non-writing health operation against approved bridge. No invoices sent.
                $health=['tax_id'=>$p['tax_id']];
                if($p['country']==='AE') $health+=['tin'=>$p['tin'],'participant_id'=>UaeProfile::SCHEME.':'.$p['tin'],'required_payload_format'=>'KAN-AE-ASP-INPUT-2'];
                $res=$client->post($p['bridge_url'],['headers'=>['Authorization'=>'Bearer '.$p['bridge_token'],'Accept'=>'application/json'],
                    'json'=>['version'=>1,'operation'=>'health','request_id'=>$challenge,'country'=>$p['country'],'mode'=>$mode,'data'=>$health]]);
                $body=json_decode((string)$res->getBody(),true);
                if($res->getStatusCode()===200 && is_array($body) && ($body['status']??'')==='healthy' &&
                    ($body['request_id']??'')===$challenge && ($body['mode']??'')===$mode &&
                    ($body['country']??'')===$p['country'] && ($body['tax_id']??'')===$p['tax_id'] &&
                    ($p['country']!=='AE' || (($body['participant_id']??'')===UaeProfile::SCHEME.':'.$p['tin'] &&
                        is_array($body['accepted_payload_formats']??null) && in_array('KAN-AE-ASP-INPUT-2',$body['accepted_payload_formats'],true)))) $status='verified';
                else $status='failed';
            }catch(\Throwable $e){$status='failed';}
        }
        DB::transaction(function()use($key,$actor,$row,$status,$mode,$p){
            $current=self::row($key,true);
            if(!$current || (int)$current->revision!==(int)$row->revision) SaleSource::fail('Settings changed during connection test. Test again.');
            DB::table('kan_einvoice_profiles')->where('location_key',$key)->update(['connection_status'=>$status,'tested_mode'=>$mode,'connection_fingerprint'=>self::connectionHash($p,$mode),'tested_at'=>now(),'updated_at'=>now()]);
            self::event($key,$actor,'test_'.$status,$row->revision);
        });
        return $status;
    }
}
