<?php
namespace App\Http\Controllers;
use App\Kan\EInvoice\{Access,Profiles,UaeProfile};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KanEInvoiceSettingsController extends Controller
{
    private function access(){Access::adminOnly();abort_unless(Profiles::ready(),503,'Run integration settings migration first.');}
    public function index(Request $r)
    {
        $this->access();$locations=Profiles::locations();
        $rows=DB::table('kan_einvoice_profiles')->orderBy('location_key')->get()->keyBy('location_key');
        $key=$r->query('location',array_key_first($locations)??''); // PHP >=7.3
        abort_unless(is_string($key) && ($key===''||array_key_exists($key,$locations)),404);
        $row=$key?Profiles::row($key):null;
        $profile=$row?Profiles::raw($row):(config('kan_einvoice.profiles',[])[$key]??[]);
        $country=old('country',$r->query('country',$profile['country']??'IN'));
        abort_unless(in_array($country,['IN','AE'],true),400,'Invalid jurisdiction.');
        $savedCountry=$profile['country']??'IN';
        // Never display registration or provider secrets from another jurisdiction.
        if($country!==$savedCountry) $profile=[];
        $hasSandbox=!empty($profile['tokens']['sandbox']);$hasProduction=!empty($profile['tokens']['production']);
        unset($profile['tokens'],$profile['bridge_token'],$profile['bridge_url']);
        $mode=config('kan_einvoice.mode','local');
        $urls=config('kan_einvoice_admin.bridge_urls',[]);
        return view('kan_einvoice.settings',compact('locations','rows','key','row','profile','mode','urls','hasSandbox','hasProduction','country','savedCountry'));
    }
    public function save(Request $r)
    {
        $this->access();
        $base=['location'=>'required|string|max:80','revision'=>'required|integer|min:0',
            'country'=>'required|in:IN,AE','enabled'=>'required|boolean','start_date'=>'nullable|date_format:Y-m-d|required_if:enabled,1',
            'name'=>'required|string|max:100','address'=>'required|string|max:100','city'=>'required|string|max:100',
            'provider_name'=>'nullable|string|max:100','provider_username'=>'nullable|string|max:100',
            'mandatory_confirmed'=>'required|boolean','password'=>'nullable|string|max:4096','password_confirmation'=>'nullable|string|max:4096'];
        $r->validate(['country'=>'required|in:IN,AE']);
        if($r->input('country')==='IN'){
            $base['provider_name']='required|string|max:100';
            $x=$r->validate($base+['tax_id'=>'required|string|max:15','state_code'=>'required|regex:/^\d{2}$/',
                'postal_code'=>'required|regex:/^[1-9]\d{5}$/','aato_10crore_or_more'=>'required|boolean']);
            if(!preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/D',$x['tax_id'])||substr($x['tax_id'],0,2)!==$x['state_code'])
                throw \Illuminate\Validation\ValidationException::withMessages(['tax_id'=>'GSTIN format and state prefix must match.']);
        } else {
            $x=$r->validate($base+[
                'tax_id'=>'nullable|string|max:15','tin'=>'required|regex:/^\d{10}$/','vat_status'=>'required|in:registered,not_registered',
                'emirate'=>'required|in:'.implode(',',UaeProfile::EMIRATES),'legal_registration_type'=>'required|in:TL,EID,PAS,CD',
                'legal_registration_id'=>'required|string|max:100','registration_authority'=>'nullable|string|max:100|required_if:legal_registration_type,TL',
                'passport_country'=>'nullable|regex:/^[A-Z]{2}$/|required_if:legal_registration_type,PAS',
                'entity_type'=>'required|in:business,government','revenue_band'=>'required|in:ge_50m,lt_50m,na,review',
                'scope_status'=>'required|in:in_scope,b2c_only,review','onboarding_status'=>'required|in:not_started,in_progress,onboarded',
            ]);
            try {
                $x=UaeProfile::normalize($x);
                if ($x['onboarding_status']==='onboarded' && trim((string)($x['provider_name']??''))==='') throw new \InvalidArgumentException('Enter the contracted ASP name.');
                if ($x['enabled']) UaeProfile::assertSupported(array_merge($x,['mandatory_confirmed'=>(bool)$x['mandatory_confirmed']]),'local');
            } catch (\InvalidArgumentException $e) {
                throw \Illuminate\Validation\ValidationException::withMessages(['einvoice'=>$e->getMessage()]);
            }
        }
        $x['provider_name']=$x['provider_name']??null;
        $x['sandbox_token']=$x['password']??null;$x['production_token']=$x['password_confirmation']??null;
        unset($x['password'],$x['password_confirmation']);
        Profiles::save($x['location'],$x,auth()->id());
        return redirect()->route('kan.einvoice.settings',['location'=>$x['location']])->with('notice','Settings saved. Connection must be tested again for external submissions.');
    }
    public function test(Request $r)
    {
        $this->access();$x=$r->validate(['location'=>'required|string|max:80']);
        $status=Profiles::test($x['location'],auth()->id());
        return redirect()->route('kan.einvoice.settings',['location'=>$x['location']])->with('notice','Connection test: '.$status.'. Local mode never contacts a provider.');
    }
    public function disable(Request $r)
    {
        $this->access();$x=$r->validate(['location'=>'required|string|max:80']);
        Profiles::disable($x['location'],auth()->id());
        return redirect()->route('kan.einvoice.settings',['location'=>$x['location']])->with('notice','New submissions disabled. Existing records and credentials retained for reconciliation.');
    }
}
