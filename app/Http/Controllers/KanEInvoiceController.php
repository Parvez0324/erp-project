<?php
namespace App\Http\Controllers;
use App\Kan\EInvoice\{Bridge,Registry,SaleSource,Access,Approval,Profiles,UaeProfile};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class KanEInvoiceController extends Controller
{
    private function access()
    {
        // The existing ERP gives system_user system-wide Sales access. Do not extend to staff automatically.
        Access::adminOnly();
        abort_unless(Approval::ready() && Profiles::ready(),503,'Install both e-Invoicing and approval migrations.');
        abort_unless(Schema::hasTable('kan_einvoice_documents') && Schema::hasTable('kan_einvoice_events'),503,'Run the dedicated e-invoice migration first.');
        try{return Bridge::mode();}catch(\RuntimeException $e){abort(503,$e->getMessage());}
    }
    public function index(Request $r)
    {
        $mode=$this->access();
        $perPage=(int)$r->query('per_page',10);
        if(!in_array($perPage,[10,25,50],true)) $perPage=10;
        $sales=SaleSource::query()->with('customer')->latest('id')->paginate($perPage)->appends($r->query());
        $rows=DB::table('kan_einvoice_documents')->where('mode',$mode)->whereIn('sale_id',$sales->pluck('id'))->get()->keyBy('sale_id');
        return view('kan_einvoice.index',compact('sales','rows','mode','perPage'));
    }
    public function review($id)
    {
        $mode=$this->access(); $sale=SaleSource::read($id); $profile=SaleSource::profile($sale);
        $approvalAllowed=Approval::allowed($sale);
        $profileRow=Profiles::row(SaleSource::location($sale));
        $profileEnabled=$profileRow && $profileRow->enabled && $profileRow->start_date && substr((string)$sale->date,0,10)>=$profileRow->start_date;
        $uaeReadiness=null;
        if(($profile['country']??'')==='AE'){
            try{UaeProfile::assertSupported($profile,$mode);}
            catch(\InvalidArgumentException $e){$uaeReadiness=$e->getMessage();$profileEnabled=false;}
        }
        $row=Registry::get($id,$mode); $snapshot=$row?Registry::snapshot($row):[];
        $result=$row?Registry::result($row):[];
        $events=$row?DB::table('kan_einvoice_events')->where('document_id',$row->id)->orderByDesc('id')->limit(30)->get():collect();
        return view('kan_einvoice.review',compact('sale','profile','mode','row','snapshot','result','events','approvalAllowed','profileEnabled','uaeReadiness'));
    }
    public function prepare(Request $r,$id)
    {
        $mode=$this->access();
        $data=$r->validate([
            'confirm'=>'accepted','buyer_state_code'=>'nullable|string|max:2','buyer_postal_code'=>'nullable|string|max:6',
            'place_of_supply'=>'nullable|string|max:2','buyer_emirate'=>'nullable|string|max:50',
            'buyer_tin'=>'nullable|regex:/^\d{10}$/','due_date'=>'nullable|date_format:Y-m-d',
            'payment_means'=>'nullable|in:30,48,10,20,1',
            'lines'=>'required|array|max:1000','lines.*.hsn_sac'=>'nullable|string|max:8','lines.*.unit'=>'required|string|max:3'
        ]);
        try {Registry::record($id,$data,$mode,auth()->id());}
        catch(\InvalidArgumentException $e){throw ValidationException::withMessages(['einvoice'=>$e->getMessage()]);}
        catch(\Illuminate\Database\QueryException $e){throw ValidationException::withMessages(['einvoice'=>'Invoice identity conflicts with another record, or storage failed. Review the existing records before trying again.']);}
        return redirect()->route('kan.einvoice.review',$id)->with('notice','Payload prepared. Review the exact data before submission.');
    }
    public function submit(Request $r,$id){return $this->act($r,$id,'submit');}
    public function status(Request $r,$id){return $this->act($r,$id,'status');}
    public function cancel(Request $r,$id){return $this->act($r,$id,'cancel');}
    private function act(Request $r,$id,$action)
    {
        $mode=$this->access();$r->validate(['confirm'=>'accepted']);
        $cancel=$action==='cancel'?$r->validate(['reason'=>'required|in:1,2,3,4','remarks'=>'required|string|max:100']):[];
        try {Registry::perform($id,$mode,$action,auth()->id(),$cancel);}
        catch(\InvalidArgumentException $e){throw ValidationException::withMessages(['einvoice'=>$e->getMessage()]);}
        catch(\RuntimeException $e){throw ValidationException::withMessages(['einvoice'=>$e->getMessage()]);}
        return redirect()->route('kan.einvoice.review',$id)->with('notice','Inspect the current status and evidence. Unknown status requires reconciliation.');
    }
    public function download($id)
    {
        $mode=$this->access();$sale=SaleSource::read($id);$row=Registry::get($sale->id,$mode);abort_unless($row,404);
        $history=DB::table('kan_einvoice_events')->where('document_id',$row->id)->whereNotNull('encrypted_evidence')->orderBy('id')->get()->map(function($event){
            return ['at'=>$event->created_at,'action'=>$event->action,'status'=>$event->status,'evidence'=>json_decode(\Illuminate\Support\Facades\Crypt::decryptString($event->encrypted_evidence),true)];
        });
        return response(json_encode(['history'=>$history,'mode'=>$mode,'status'=>$row->status,'request_id'=>$row->request_id,'payload'=>Registry::snapshot($row)['payload'],'result'=>Registry::result($row)],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),200,[
            'Content-Type'=>'application/json','Content-Disposition'=>'attachment; filename="einvoice-'.$row->id.'.json"','Cache-Control'=>'no-store, private']);
    }
}
