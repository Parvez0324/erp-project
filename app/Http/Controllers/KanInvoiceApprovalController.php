<?php
namespace App\Http\Controllers;
use App\User;
use App\Kan\EInvoice\{Access,Approval};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KanInvoiceApprovalController extends Controller
{
    private function ready(){abort_unless(Access::active(auth()->user()),403);abort_unless(Approval::ready(),503,'Install invoice approval migration.');}
    public function settings()
    {
        Access::adminOnly();$this->ready();
        if(\App\Kan\Workflow\Policy::active()) return redirect()->route('kan.workflow.settings',['module'=>'sales_invoices']); // KAN_WORKFLOW_CENTRAL_SETTINGS
        $policy=Approval::policy();
        $levels=json_decode($policy->levels,true);$users=User::where('is_active',1)->orderBy('name')->get(['id','name','email']);
        return view('kan_einvoice.approval_settings',compact('policy','levels','users'));
    }
    public function saveSettings(Request $r)
    {
        Access::adminOnly();$this->ready();
        if(\Illuminate\Support\Facades\Schema::hasTable('kan_workflow_policies') && (\App\Kan\Workflow\Policy::active() || (int)\App\Kan\Workflow\Policy::get('sales_invoices')->version>1)) {
            return redirect()->route('kan.workflow.settings',['module'=>'sales_invoices'])->withErrors(['workflow'=>'Save approval policy through centralized Settings.']);
        }
        $x=$r->validate(['enabled'=>'required|boolean','allow_self'=>'required|boolean','levels'=>'nullable|array|max:10','levels.*'=>'required|integer|min:1']);
        Approval::savePolicy((bool)$x['enabled'],(bool)$x['allow_self'],$x['levels']??[],auth()->id());
        return redirect()->route('kan.approvals.settings')->with('notice','Approval policy saved. Earlier requests retain their assigned levels.');
    }
    public function queue(Request $r)
    {
        $this->ready();$uid=auth()->id();$admin=Access::admin();
        $perPage=(int)$r->query('per_page',10);
        if(!in_array($perPage,[10,25,50],true)) $perPage=10;
        $q=DB::table('kan_invoice_approvals as a')->select('a.*');
        if(!$admin) $q->where(function($q)use($uid){$q->where('a.submitted_by',$uid)->orWhereExists(function($s)use($uid){$s->select(DB::raw(1))->from('kan_invoice_approval_steps as st')->whereColumn('st.approval_id','a.id')->where('st.approver_id',$uid);});});
        $rows=$q->orderByDesc('a.id')->paginate($perPage)->appends($r->query());
        $numbers=DB::table('sales')->whereIn('id',$rows->pluck('sale_id')->all())->pluck('invoice_no','id');
        $names=User::whereIn('id',$rows->pluck('submitted_by')->all())->pluck('name','id');
        return view('kan_einvoice.approval_queue',compact('rows','numbers','names','admin','perPage'));
    }
    public function show($id)
    {
        $this->ready();$row=DB::table('kan_invoice_approvals')->where('id',$id)->first();abort_unless($row,404);
        $steps=Approval::steps($row->id);$uid=auth()->id();$admin=Access::admin();
        abort_unless($admin||(int)$row->submitted_by===(int)$uid||$steps->contains(function($s)use($uid){return (int)$s->approver_id===(int)$uid;}),403);
        $snapshot=Approval::historicalSnapshot($row);$current=$steps->firstWhere('level',$row->current_level);
        $canDecide=$row->status==='pending' && $current && (int)$current->approver_id===(int)$uid && ($row->allow_self||(int)$row->submitted_by!==(int)$uid);
        $canWithdraw=$row->status==='pending'&&($admin||(int)$row->submitted_by===(int)$uid);
        $events=DB::table('kan_invoice_approval_events')->where('approval_id',$id)->orderBy('id')->get();
        $names=User::whereIn('id',array_unique(array_merge($steps->pluck('approver_id')->all(),[$row->submitted_by],$events->pluck('actor_id')->filter()->all())))->pluck('name','id');
        return view('kan_einvoice.approval_detail',compact('row','steps','snapshot','canDecide','canWithdraw','events','names','admin'));
    }
    public function invoice($id)
    {
        $this->ready();$sale=Approval::getSale($id);
        abort_unless(Access::owner($sale),403);
        $snapshot=Approval::snapshot($sale);
        return view('kan_einvoice.approval_invoice',compact('sale','snapshot'));
    }
    public function submit(Request $r,$sale)
    {
        $this->ready();$r->validate(['confirm'=>'accepted']);
        $id=Approval::submit($sale,auth()->id());
        if(!$id) return redirect()->route('kan.approvals.invoice',$sale)->with('notice','Approval is disabled for new invoices.');
        return redirect()->route('kan.approvals.show',$id)->with('notice','Invoice submitted.');
    }
    public function decide(Request $r,$id)
    {
        $this->ready();$x=$r->validate(['decision'=>'required|in:approve,reject','remark'=>'nullable|string|max:500|required_if:decision,reject']);
        $state=Approval::decide($id,auth()->id(),$x['decision'],trim($x['remark']??''));
        return redirect()->route('kan.approvals.show',$id)->with('notice','Decision recorded: '.$state.'.');
    }
    public function withdraw(Request $r,$id)
    {
        $this->ready();$x=$r->validate(['reason'=>'required|string|max:500']);
        Approval::withdraw($id,auth()->id(),$x['reason']);
        return redirect()->route('kan.approvals.show',$id)->with('notice','Approval withdrawn. Correct and submit the invoice again.');
    }
}
