<?php
namespace App\Http\Controllers;
use App\Kan\EInvoice\{Access,Approval,SaleSource,Profiles as TaxProfiles};
use App\Kan\EWay\{Bridge,Profiles,Documents};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class KanEWayController extends Controller
{
    private function access()
    {
        Access::adminOnly();
        abort_unless(Profiles::ready()&&TaxProfiles::ready()&&Approval::ready()&&\Illuminate\Support\Facades\Schema::hasTable('kan_einvoice_documents'),503,'Install the dedicated e-Way Bill migration and existing e-Invoicing module.');
        try{return Bridge::mode();}catch(\RuntimeException $e){abort(503,$e->getMessage());}
    }
    public function settings(Request $r)
    {
        $mode=$this->access();$locations=TaxProfiles::locations();$key=$r->query('location',array_key_first($locations)??'');
        abort_unless(is_string($key)&&($key===''||array_key_exists($key,$locations)),404);
        $row=$key?Profiles::row($key):null;$p=$row?Profiles::raw($row):[];
        $hasSandbox=!empty($p['tokens']['sandbox']);$hasProduction=!empty($p['tokens']['production']);unset($p['tokens']);
        $tax=$key?TaxProfiles::row($key):null;$seller=$tax&&$tax->country==='IN'?TaxProfiles::raw($tax):[];unset($seller['tokens']);
        $counts=DB::table('kan_eway_profiles')->get();$configured=$counts->count();$enabled=$counts->where('enabled',true)->count();
        return view('kan_eway.settings',compact('mode','locations','key','row','p','seller','hasSandbox','hasProduction','configured','enabled'));
    }
    public function save(Request $r)
    {
        $this->access();$x=$r->validate(['location'=>'required|string|max:80','revision'=>'required|integer|min:0','enabled'=>'required|boolean','threshold'=>'required|integer|min:0|max:100000000',
            'provider'=>'required|string|max:100','username'=>'required|string|max:100','confirmed'=>'required|boolean','password'=>'nullable|string|max:4096','password_confirmation'=>'nullable|string|max:4096']);
        Profiles::save($x['location'],$x,auth()->id());return redirect()->route('kan.eway.settings',['location'=>$x['location']])->with('notice','Settings saved. Test the connection before external use.');
    }
    public function test(Request $r)
    {
        $this->access();$x=$r->validate(['location'=>'required|string|max:80']);$status=Profiles::test($x['location'],auth()->id());
        return redirect()->route('kan.eway.settings',['location'=>$x['location']])->with('notice','Connection test: '.$status.'. Local mode never contacts a provider.');
    }
    public function disable(Request $r)
    {
        $this->access();$x=$r->validate(['location'=>'required|string|max:80']);Profiles::disable($x['location'],auth()->id());
        return redirect()->route('kan.eway.settings',['location'=>$x['location']])->with('notice','New submissions disabled. Existing records retained.');
    }
    public function invoices()
    {
        $mode=$this->access();$sales=SaleSource::query()->with('customer')->latest('id')->paginate(25);
        $docs=DB::table('kan_eway_documents')->where('mode',$mode)->whereIn('sale_id',$sales->pluck('id'))->get()->keyBy('sale_id');
        $profiles=DB::table('kan_eway_profiles')->get()->keyBy('location_key');
        return view('kan_eway.invoices',compact('mode','sales','docs','profiles'));
    }
    public function create($sale)
    {
        $mode=$this->access();$sale=SaleSource::read($sale);$key=SaleSource::location($sale);
        $doc=Documents::forSale($sale->id,$mode);
        if($doc&&$doc->status!=='prepared')return redirect()->route('kan.eway.show',$doc->id);
        $pr=Profiles::row($key);$taxrow=TaxProfiles::row($key);
        $tax=$taxrow&&$taxrow->country==='IN'?TaxProfiles::raw($taxrow):[];unset($tax['tokens']);
        $allowed=Approval::allowed($sale);$saved=$doc?Documents::snapshot($doc)['input']:[];
        $existing=\App\Kan\EInvoice\Registry::get($sale->id,$mode);
        $knownIrn=$existing&&$existing->status==='registered'?(\App\Kan\EInvoice\Registry::result($existing)['irn']??''):'';
        return view('kan_eway.prepare',compact('mode','sale','key','doc','pr','tax','allowed','saved','knownIrn'));
    }
    public function prepare(Request $r,$sale)
    {
        $mode=$this->access();$x=$r->validate([
            'kind'=>'required|in:generate,associate','buyer_state_code'=>'required|regex:/^\d{2}$/','buyer_postal_code'=>'required|regex:/^[1-9]\d{5}$/','place_of_supply'=>'required|regex:/^\d{2}$/',
            'lines'=>'required|array|max:1000','lines.*.hsn_sac'=>'required|regex:/^\d{4}(\d{2})?(\d{2})?$/','lines.*.unit'=>'required|regex:/^[A-Z]{3}$/',
            'irn_required'=>'required|boolean','irn'=>'nullable|regex:/^[A-Fa-f0-9]{64}$/','ewb_number'=>'nullable|required_if:kind,associate|regex:/^\d{12}$/',
            'vehicle_no'=>'nullable|required_if:kind,generate|regex:/^[A-Z0-9]{4,15}$/','vehicle_type'=>'nullable|required_if:kind,generate|in:R,O',
            'distance_km'=>'nullable|required_if:kind,generate|integer|min:1|max:4000','transporter_id'=>'nullable|regex:/^[A-Z0-9]{15}$/','transporter_name'=>'nullable|string|max:100',
            'transport_doc_no'=>'nullable|string|max:30','transport_doc_date'=>'nullable|date_format:Y-m-d','confirm'=>'accepted',
        ]);
        $id=Documents::prepare($sale,$x,$mode,auth()->id());return redirect()->route('kan.eway.show',$id)->with('notice','Snapshot prepared. Review before submitting or associating.');
    }
    public function register()
    {
        $mode=$this->access();$base=DB::table('kan_eway_documents')->where('mode',$mode);
        $total=(clone $base)->count();$active=(clone $base)->where('status','active')->count();$pending=(clone $base)->whereIn('status',['sending','checking','pending','unknown','updating','cancelling'])->count();
        $rows=$base->orderByDesc('id')->paginate(30);return view('kan_eway.register',compact('mode','rows','total','active','pending'));
    }
    public function show($id)
    {
        $mode=$this->access();$row=Documents::read($id,$mode);abort_unless($row,404);
        $snap=Documents::snapshot($row);$result=Documents::result($row);$events=DB::table('kan_eway_events')->where('document_id',$id)->orderByDesc('id')->limit(40)->get();
        return view('kan_eway.show',compact('mode','row','snap','result','events'));
    }
    public function submit(Request $r,$id){return $this->act($r,$id,'submit');}
    public function status(Request $r,$id){return $this->act($r,$id,'status');}
    public function cancel(Request $r,$id){return $this->act($r,$id,'cancel');}
    public function vehicle(Request $r,$id){return $this->act($r,$id,'vehicle');}
    private function act(Request $r,$id,$action)
    {
        $mode=$this->access();$r->validate(['confirm'=>'accepted']);$extra=[];
        if($action==='cancel')$extra=$r->validate(['reason'=>'required|in:1,2,3,4','remarks'=>'required|string|max:100']);
        if($action==='vehicle')$extra=$r->validate(['vehicle_no'=>'required|regex:/^[A-Z0-9]{4,15}$/','vehicle_type'=>'required|in:R,O','from_place'=>'required|string|max:100','from_state'=>'required|regex:/^\d{2}$/','reason'=>'required|in:1,2,3,4','remarks'=>'required|string|max:100']);
        Documents::perform($id,$mode,$action,auth()->id(),$extra);
        return redirect()->route('kan.eway.show',$id)->with('notice','Operation finished. Inspect the recorded status and evidence; reconcile uncertain results.');
    }
    public function download($id)
    {
        $mode=$this->access();$row=Documents::read($id,$mode);abort_unless($row,404);
        $data=['mode'=>$mode,'status'=>$row->status,'request_id'=>$row->request_id,'snapshot'=>Documents::snapshot($row),'last_verified_result'=>Documents::result($row)];
        return response(json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),200,['Content-Type'=>'application/json','Content-Disposition'=>'attachment; filename="eway-'.$row->id.'.json"','Cache-Control'=>'no-store, private']);
    }
}
