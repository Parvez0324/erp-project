<?php
namespace App\Http\Controllers;
use App\Kan\Workflow\{Policy,Engine};
use App\Kan\EInvoice\{Access,Approval};
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class KanWorkflowController extends Controller
{
    private function ready(): void {abort_unless(Access::active(auth()->user()),403);Policy::requireReady();}
    public function settings(Request $r) {
        Access::adminOnly();$this->ready();
        $module=(string)$r->query('module','purchase_orders'); abort_unless(isset(Policy::names()[$module]),404);
        $groups=Policy::MODULES;$names=Policy::names();$policies=[];
        foreach($names as $key=>$label){$p=Policy::effective($key);$p->connected=Policy::connected($key);$policies[$key]=$p;}
        $p=$policies[$module];$rules=json_decode($p->rules,true,512,JSON_THROW_ON_ERROR);
        $users=User::where('is_active',1)->orderBy('name')->get(['id','name']);
        return view('kan_workflow.settings',compact('module','groups','names','policies','p','rules','users'));
    }
    public function save(Request $r,$module) {
        Access::adminOnly();$this->ready();abort_unless(isset(Policy::names()[$module]),404);
        $v=$r->validate(['enabled'=>'required|boolean','allow_self'=>'required|boolean','version'=>'required|integer|min:1','rules'=>'nullable|array|max:20','rules.*.name'=>'required|string|max:100','rules.*.currency'=>'required|in:ANY,INR,AED,USD,EUR,GBP','rules.*.min'=>'nullable|string|max:15','rules.*.max'=>'nullable|string|max:15','rules.*.levels'=>'required|array|min:1|max:10','rules.*.levels.*'=>'required|integer|min:1']);
        Policy::save($module,(bool)$v['enabled'],(bool)$v['allow_self'],$v['rules']??[],auth()->id(),(int)$v['version']);
        return redirect()->route('kan.workflow.settings',['module'=>$module])->with('notice','Approval policy saved. Existing requests keep their assigned approvers.');
    }
    public function submit(Request $r,$module,$id) {
        $this->ready();$r->validate(['confirm'=>'accepted']);
        abort_unless(Policy::adapter($module)!==null,404);
        $rid=DB::transaction(function()use($module,$id){return Engine::submit($module,(int)$id,(int)auth()->id());});
        if(!$rid)return redirect()->route('kan.workflow.queue')->with('notice','No approval required for this new document.');
        return redirect()->route('kan.workflow.show',$rid)->with('notice','Document submitted for approval.');
    }
    public function queue(Request $r) {
        $this->ready();$uid=auth()->id();$admin=Access::admin();
        $tab=$r->query('tab','mine');abort_unless(in_array($tab,['mine','submitted','history','all'],true),404);
        if($tab==='all')abort_unless($admin,403);
        $q=DB::table('kan_workflow_requests as a')->selectRaw("a.id,a.module,a.reference,a.revision,a.status,a.current_level,a.submitted_by,a.created_at,'engine' as source");
        $legacy=DB::table('kan_invoice_approvals as a')->leftJoin('sales as s','s.id','=','a.sale_id')->selectRaw("a.id,'sales_invoices' as module,COALESCE(s.invoice_no,CAST(a.sale_id AS CHAR)) as reference,a.revision,a.status,a.current_level,a.submitted_by,a.created_at,'invoice' as source");
        foreach([[$q,'kan_workflow_steps','request_id'],[$legacy,'kan_invoice_approval_steps','approval_id']] as $set){
            [$query,$table,$fk]=$set;
            $assigned=function($s)use($table,$fk,$uid){$s->select(DB::raw(1))->from($table.' as st')->whereColumn('st.'.$fk,'a.id')->where('st.approver_id',$uid);};
            if($tab==='mine') $query->where('a.status','pending')->whereExists(function($s)use($assigned){$assigned($s);$s->where('st.status','pending')->whereColumn('st.level','a.current_level');});
            elseif($tab==='submitted')$query->where('a.submitted_by',$uid);
            elseif($tab==='history')$query->where('a.status','!=','pending')->where(function($s)use($uid,$assigned){$s->where('a.submitted_by',$uid)->orWhereExists($assigned);});
        }
        $rows=DB::query()->fromSub($q->unionAll($legacy),'requests')->orderByDesc('created_at')->orderByDesc('id')->paginate(25)->appends(['tab'=>$tab]);
        $names=Policy::names();$users=User::whereIn('id',$rows->pluck('submitted_by')->unique()->all())->pluck('name','id');
        return view('kan_workflow.queue',compact('rows','names','users','admin','tab'));
    }
    public function show($id){
        $this->ready();$row=DB::table('kan_workflow_requests')->where('id',$id)->first();abort_unless($row,404);
        $steps=Engine::steps($row->id);$uid=(int)auth()->id();$admin=Access::admin();
        abort_unless($admin||(int)$row->submitted_by===$uid||$steps->contains(function($s)use($uid){return (int)$s->approver_id===$uid;}),403);
        $current=$steps->firstWhere('level',$row->current_level);
        $canDecide=$row->status==='pending'&&$current&&$current->status==='pending'&&(int)$current->approver_id===$uid&&($row->allow_self||((int)$row->maker_id!==$uid&&(int)$row->submitted_by!==$uid));
        $canWithdraw=$row->status==='pending'&&($admin||(int)$row->submitted_by===$uid);
        $snapshot=Engine::snapshot($row);$events=DB::table('kan_workflow_events')->where('request_id',$row->id)->orderBy('id')->get();
        $users=User::whereIn('id',array_unique(array_merge($steps->pluck('approver_id')->all(),[$row->submitted_by],$events->pluck('actor_id')->filter()->all())))->pluck('name','id');
        $names=Policy::names();
        $canPost=false;
        if($admin&&$row->status==='approved'&&in_array($row->module,['purchase_orders','expenses'],true)){
            $doc=Policy::adapter($row->module)->load((int)$row->document_id,false);
            $canPost=$row->module==='purchase_orders'?(int)$doc->status===0:(int)$doc->voucher->is_approve===0;
        }
        return view('kan_workflow.show',compact('row','steps','snapshot','events','users','names','canDecide','canWithdraw','canPost'));
    }
    public function decide(Request $r,$id){
        $this->ready();$v=$r->validate(['decision'=>'required|in:approve,reject,return','remark'=>'nullable|string|max:500']);
        $state=Engine::decide((int)$id,auth()->id(),$v['decision'],trim($v['remark']??''));
        return redirect()->route('kan.workflow.show',$id)->with('notice','Decision recorded: '.$state.'.');
    }
    public function postDocument(Request $r,$id){
        Access::adminOnly();$this->ready();$r->validate(['confirm'=>'accepted']);
        $initial=DB::table('kan_workflow_requests')->where('id',$id)->first();abort_unless($initial&&in_array($initial->module,['purchase_orders','expenses'],true),404);
        DB::transaction(function()use($initial){
            $module=$initial->module;$docId=(int)$initial->document_id;
            $doc=Policy::adapter($module)->load($docId,true);
            $row=Engine::latest($module,$docId,true);
            if(!$row||(int)$row->id!==(int)$initial->id)Policy::fail('Only the latest approved revision can be posted.');
            Engine::assertApproved($module,$docId);
            if($module==='purchase_orders'){
                if((int)$doc->status!==0)Policy::fail('Purchase is already posted.');
                app(\Modules\Purchase\Repositories\PurchaseOrderRepositoryInterface::class)->approve($docId);
            }else{
                if((int)$doc->voucher->is_approve!==0)Policy::fail('Expense voucher is already posted.');
                app(\Modules\Account\Repositories\VoucherRepositoryInterface::class)->status_approval(['id'=>$doc->voucher_id,'status'=>1]);
            }
            Policy::event($module,$row->id,(int)auth()->id(),'posted','Administrator completed the source module posting action.');
        });
        return redirect()->route('kan.workflow.show',$id)->with('notice','Approved document posted using the existing ERP accounting process.');
    }
    public function withdraw(Request $r,$id){
        $this->ready();$v=$r->validate(['reason'=>'required|string|max:500']);Engine::withdraw((int)$id,auth()->id(),$v['reason']);
        return redirect()->route('kan.workflow.show',$id)->with('notice','Request withdrawn. Correct and submit the document again.');
    }
}
