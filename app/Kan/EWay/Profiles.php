<?php
namespace App\Kan\EWay;
use App\Kan\EInvoice\Profiles as TaxProfiles;
use Illuminate\Support\Facades\{DB,Schema,Crypt};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class Profiles
{
    public static function fail($msg){throw ValidationException::withMessages(['eway'=>$msg]);}
    public static function ready(){return Schema::hasTable('kan_eway_profiles')&&Schema::hasTable('kan_eway_documents')&&Schema::hasTable('kan_eway_events');}
    public static function row($key,$lock=false){$q=DB::table('kan_eway_profiles')->where('location_key',$key);if($lock)$q->lockForUpdate();return $q->first();}
    public static function tax($key,$lock=false)
    {
        $r=TaxProfiles::row($key,$lock);
        if(!$r||$r->country!=='IN')self::fail('Save an India legal registration for this location under e-Invoicing first.');
        $p=TaxProfiles::raw($r);
        if(!preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/D',$p['tax_id']??''))self::fail('Invalid seller GSTIN format.');
        return $p;
    }
    public static function raw($row){return json_decode(Crypt::decryptString($row->encrypted_profile),true,512,JSON_THROW_ON_ERROR);}
    public static function event($key,$actor,$action,$status,$msg,$id=null,$evidence=null)
    {
        DB::table('kan_eway_events')->insert(['document_id'=>$id,'location_key'=>$key,'actor_id'=>$actor,'action'=>$action,'status'=>$status,'message'=>$msg,'encrypted_evidence'=>$evidence===null?null:Crypt::encryptString(json_encode($evidence,JSON_THROW_ON_ERROR)),'created_at'=>now()]);
    }
    public static function save($key,array $x,$actor)
    {
        if(!array_key_exists($key,TaxProfiles::locations()))self::fail('Select an ERP location.');
        DB::transaction(function()use($key,$x,$actor){
            $tax=self::tax($key,true);$row=self::row($key,true);$old=$row?self::raw($row):[];
            if((int)$x['revision']!==($row?(int)$row->revision:0))self::fail('Settings changed; refresh first.');
            if($row && DB::table('kan_eway_documents')->where('location_key',$key)->whereIn('mode',['sandbox','production'])->where('status','!=','prepared')->exists() &&
                ($row->gstin!==$tax['tax_id']||($old['provider']??null)!==$x['provider']))
                self::fail('External records depend on the existing GSTIN/provider. Preserve that identity for reconciliation.');
            $p=['gstin'=>$tax['tax_id'],'provider'=>$x['provider'],'username'=>$x['username'],'confirmed'=>(bool)$x['confirmed'],
                'tokens'=>($row&&$row->gstin===$tax['tax_id']&&($old['provider']??null)===$x['provider'])?($old['tokens']??[]):[]];
            foreach(['sandbox'=>'password','production'=>'password_confirmation'] as $m=>$f)if(!empty($x[$f]))$p['tokens'][$m]=$x[$f];
            $v=['gstin'=>$p['gstin'],'enabled'=>(bool)$x['enabled'],'threshold'=>$x['threshold'],'revision'=>($row?$row->revision:0)+1,
                'encrypted_profile'=>Crypt::encryptString(json_encode($p,JSON_THROW_ON_ERROR)),'connection_status'=>'not_verified','tested_mode'=>null,'connection_hash'=>null,'tested_at'=>null,'updated_by'=>$actor,'updated_at'=>now()];
            if($row)DB::table('kan_eway_profiles')->where('location_key',$key)->update($v);else DB::table('kan_eway_profiles')->insert(['location_key'=>$key,'created_at'=>now()]+$v);
            self::event($key,$actor,'save','saved','Configuration saved. Retest connection.');
        });
    }
    public static function fingerprint(array $p,$m){return hash_hmac('sha256',json_encode([$m,$p['gstin'],$p['provider'],$p['username'],$p['confirmed'],Bridge::endpoint($m),$p['tokens'][$m]??null],JSON_THROW_ON_ERROR),config('app.key'));}
    public static function test($key,$actor)
    {
        $row=self::row($key);abort_unless($row,404);$p=self::raw($row);$mode=Bridge::mode();$status='local_only';$hash=null;
        if($mode!=='local'){
            $status='failed';
            try{
                $id=(string)Str::uuid();$r=Bridge::send($p,$mode,'health',$id,$id,[]);
                if(($r['status']??null)==='healthy'){$hash=self::fingerprint($p,$mode);$status='verified';}
            }catch(\Throwable $e){}
        }
        DB::transaction(function()use($key,$row,$mode,$hash,$status,$actor){
            $now=self::row($key,true);if(!$now||(int)$now->revision!==(int)$row->revision)self::fail('Settings changed during test; retest.');
            DB::table('kan_eway_profiles')->where('location_key',$key)->update(['connection_status'=>$status,'tested_mode'=>$mode,'connection_hash'=>$hash,'tested_at'=>now(),'updated_at'=>now()]);
            self::event($key,$actor,'test',$status,'Connection test finished.');
        });
        return $status;
    }
    public static function disable($key,$actor)
    {
        DB::transaction(function()use($key,$actor){$r=self::row($key,true);abort_unless($r,404);
            DB::table('kan_eway_profiles')->where('location_key',$key)->update(['enabled'=>false,'revision'=>$r->revision+1,'updated_by'=>$actor,'updated_at'=>now()]);
            self::event($key,$actor,'disable','disabled','New bill creation disabled; historical records retained.');
        });
    }
    public static function assertUsable($row,$mode,$new=true)
    {
        if(!$row||($new&&!$row->enabled))self::fail('Enable e-Way Bills at this location first.');
        $p=self::raw($row);
        if($mode!=='local'&&($row->connection_status!=='verified'||$row->tested_mode!==$mode||!hash_equals((string)$row->connection_hash,self::fingerprint($p,$mode))))
            self::fail('Test the saved connection in the current environment.');
        return $p;
    }
}
