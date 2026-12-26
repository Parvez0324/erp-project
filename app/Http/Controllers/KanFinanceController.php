<?php
namespace App\Http\Controllers;

use App\Kan\Finance\Book;
use App\Kan\Finance\Context;
use App\Kan\Finance\Reports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use DomainException;

class KanFinanceController extends Controller
{
    public function home()
    {
        $members=Context::memberships();$companies=(array)config('kan_finance.companies',[]);
        foreach($members as $key=>$role)if(isset($companies[$key])&&in_array($role,['viewer','maker','approver','admin'],true))return redirect()->route('kan.finance.screen',[$key,'dashboard']);
        abort(403);
    }
    private function filters(Request $request,Context $ctx,$page)
    {
        $v=Validator::make($request->query(),[
            'from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d',
            'branch'=>['nullable','string',Rule::in(array_keys($ctx->branches()))],
            'center'=>['nullable','string',Rule::in(array_keys($ctx->centers()))],
            'type'=>['nullable',Rule::in(array_keys(Book::classifications()))],
            'status'=>['nullable',Rule::in(['posted','draft'])],
            'kind'=>['nullable',Rule::in(['manual','opening','document','settlement','reversal'])],
            'q'=>'nullable|string|max:100','account'=>'nullable|integer|min:1',
            'selected'=>'nullable|integer|min:1','report'=>'nullable|string|max:40',
            'doc_status'=>['nullable',Rule::in(['Draft','Paid','Overdue','Open'])],
            'aging'=>['nullable',Rule::in(['Not due','1–30 days','31–60 days','61–90 days','90+ days'])],
        ])->validate();
        $to=$v['to']??Carbon::today()->toDateString();$from=$v['from']??Carbon::parse($to)->startOfMonth()->toDateString();
        if($from>$to||Carbon::parse($from)->diffInDays(Carbon::parse($to))>366*5)throw new DomainException('Choose a valid date range of at most five years.');
        return array_merge(['from'=>$from,'to'=>$to,'branch'=>'','center'=>'','type'=>'','status'=>'','kind'=>'','q'=>'','account'=>null,'selected'=>null,'report'=>'','doc_status'=>'','aging'=>''],array_filter($v,function($x){return $x!==null;}),['from'=>$from,'to'=>$to,'type'=>in_array($page,['trial','accounts'],true)?($v['type']??''):'']);
    }
    private function ledgerAccount(Reports $reports,$id)
    {
        $accounts=$reports->accounts()->filter(function($a){return $a->posting;});
        if($id && !$accounts->firstWhere('id',$id))throw new DomainException('Selected ledger does not belong to this company.');
        return $id?:optional($accounts->firstWhere('role','ar')?:$accounts->first())->id;
    }
    public function screen(Request $request,$company,$page)
    {
        $ctx=new Context($company);$ctx->require('read');
        foreach(['kf_books','kf_accounts','kf_periods','kf_journals','kf_lines','kf_documents','kf_settlements'] as $table){
            if(!Schema::hasTable($table)){
                return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Complete Finance V1 database setup first (run pending migrations on live).'],503);
            }
        }
        try{
            $f=$this->filters($request,$ctx,$page);
            $book=DB::table('kf_books')->where('company',$company)->first();
            if($book && $book->currency!==$ctx->currency())throw new DomainException('Configured company currency differs from the initialized finance book.');
            $data=[];$accounts=collect();$periods=collect();$members=Context::memberships();
            if($book){
                $r=new Reports($ctx,$f);$accounts=$r->accounts();$periods=DB::table('kf_periods')->where('company',$company)->orderBy('period','desc')->get();
                $data['account_id']=$this->ledgerAccount($r,$f['account']);
                if($page==='dashboard')$data['dashboard']=$r->dashboard();
                if($page==='payables')$data['ap']=\App\Kan\Finance\PayablesOverview::build($r,$request);
                if($page==='receivables')$data['ar']=\App\Kan\Finance\ReceivablesOverview::build($r,$request);
                if($page==='ledger'){$data['ledger']=$r->ledger($data['account_id']);$data['trial']=$r->trial();$data['gl_count']=$r->journalQuery(true,$f['from'],$f['to'])->count();}
                if($page==='trial')$data['trial']=$r->trial();
                if($page==='journals'||$page==='opening'){
                    if($page==='journals'){
                        $q=$r->journalQuery(false,$f['from'],$f['to']);
                        $counts=(clone $q)->select('j.status','j.kind')->selectRaw('COUNT(*) AS n')->groupBy('j.status','j.kind')->get();
                        $data['gl_stats']=['total'=>(int)$counts->sum('n'),'posted'=>(int)$counts->where('status','posted')->sum('n'),'draft'=>(int)$counts->where('status','draft')->sum('n'),'reversal'=>(int)$counts->where('status','posted')->where('kind','reversal')->sum('n')];
                        if($f['status']!=='')$q->where('j.status',$f['status']);
                        if(($f['kind']??'')!=='')$q->where('j.kind',$f['kind']);
                        if($f['q']!=='')$q->where(function($q)use($f){$term='%'.$f['q'].'%';$q->where('j.reference','like',$term)->orWhere('j.memo','like',$term);});
                        $data['journals']=$q->leftJoin('kf_lines as l','l.journal_id','=','j.id')->select('j.id','j.entry_date','j.kind','j.status','j.reference','j.memo','j.branch','j.cost_center','j.created_by','j.reversal_of')->selectRaw('COALESCE(SUM(l.debit),0) AS debit, COALESCE(SUM(l.credit),0) AS credit')->groupBy('j.id','j.entry_date','j.kind','j.status','j.reference','j.memo','j.branch','j.cost_center','j.created_by','j.reversal_of')->orderBy('j.entry_date','desc')->orderBy('j.id','desc')->paginate(15)->appends($request->query());
                    if(!$f['selected']&&$data['journals']->count())$f['selected']=$data['journals']->first()->id;
                    }else{$data['journals']=$r->journalList();}
                    if($page==='opening'){
                        $data['opening']=DB::table('kf_journals as j')->join('kf_lines as l','l.journal_id','=','j.id')->join('kf_accounts as a','a.id','=','l.account_id')->where('j.company',$company)->where('a.company',$company)->where('j.kind','opening')->when($f['branch']!=='',function($q)use($f){$q->where('j.branch',$f['branch']);})->where('j.entry_date','<=',$f['to'])->select('j.id','j.status','j.entry_date','j.branch','a.code','a.name','a.type','l.debit','l.credit','l.memo')->orderBy('j.id')->orderBy('a.code')->get();
                    }
                    if($f['selected']){
                        $data['selected']=DB::table('kf_journals')->where('company',$company)->where('id',$f['selected'])->first();
                        if($data['selected']){
                            $data['selected_lines']=DB::table('kf_lines as l')->join('kf_accounts as a','a.id','=','l.account_id')->where('a.company',$company)->where('l.journal_id',$data['selected']->id)->select('a.code','a.name','l.debit','l.credit','l.memo')->get();
                            $data['reversed']=DB::table('kf_journals')->where('company',$company)->where('reversal_of',$data['selected']->id)->exists();
                        }
                    }
                }
                if($page==='reports'&&$f['report']!==''){
                    abort_unless(isset(Reports::catalog()[$f['report']]),404);
                    $data['report']=$r->report($f['report'],$data['account_id']);
                }
            }
            return view('kan_finance.workspace',compact('ctx','page','f','book','data','accounts','periods','members'));
        }catch(DomainException $e){
            return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>$e->getMessage()],422);
        }
    }
    private function validateAction(Request $r,Context $ctx,$action)
    {
        $dimension=['branch'=>['required','string',Rule::in(array_keys($ctx->branches()))],
            'cost_center'=>['nullable','string',Rule::in(array_keys($ctx->centers()))],
            'date'=>'required|date_format:Y-m-d'];
        $journal=array_merge($dimension,['reference'=>'required|string|max:100','memo'=>'required|string|max:255',
            'lines'=>'required|array|min:2|max:100','lines.*.account_id'=>'nullable|integer|min:1',
            'lines.*.debit'=>'nullable|string|max:16','lines.*.credit'=>'nullable|string|max:16','lines.*.memo'=>'nullable|string|max:255']);
        $rules=[
            'initialize'=>[],
            'account'=>['code'=>'required|string|max:32|regex:/^[A-Za-z0-9._-]+$/','name'=>'required|string|max:120','type'=>['required',Rule::in(array_keys(Book::classifications()))],'classification'=>'required|string|max:32','parent_id'=>'nullable|integer|min:1','posting'=>'required|boolean'],
            'deactivate'=>['id'=>'required|integer|min:1'],
            'period'=>['period'=>'required|date_format:Y-m'],'close-period'=>['period'=>'required|date_format:Y-m'],
            'journal'=>$journal,'opening'=>$journal,
            'post'=>['id'=>'required|integer|min:1'],'discard'=>['id'=>'required|integer|min:1'],
            'reverse'=>['id'=>'required|integer|min:1','date'=>'required|date_format:Y-m-d','reason'=>'required|string|max:255'],
            'document'=>array_merge($dimension,['direction'=>['required',Rule::in(['ar','ap'])],'number'=>'required|string|max:80','party'=>'required|string|max:150','external_ref'=>'nullable|string|max:100','due_date'=>'required|date_format:Y-m-d','opening_item'=>'nullable|boolean','original_date'=>'nullable|date_format:Y-m-d','net'=>'required|string|max:16','tax'=>'required|string|max:16','account_id'=>'nullable|integer|min:1']),
            'settle'=>['document_id'=>'required|integer|min:1','date'=>'required|date_format:Y-m-d','amount'=>'required|string|max:16','reference'=>'required|string|max:100','bank_account_id'=>'required|integer|min:1'],
        ];
        abort_unless(isset($rules[$action]),404);
        return $r->validate($rules[$action]);
    }
    public function action(Request $request,$company,$action)
    {
        $ctx=new Context($company);
        $caps=['initialize'=>'admin','account'=>'admin','deactivate'=>'admin','period'=>'admin','close-period'=>'admin','journal'=>'make','opening'=>'admin','post'=>'post','discard'=>'make','reverse'=>'post','document'=>'make','settle'=>'post'];
        abort_unless(isset($caps[$action]),404);$ctx->require($caps[$action]);
        $v=$this->validateAction($request,$ctx,$action);$book=new Book($ctx);
        $page=$request->input('_return','dashboard');if(!in_array($page,['dashboard','payables','receivables','ledger','journals','trial','accounts','opening','reports'],true))$page='dashboard';
        try{
            switch($action){
                case 'initialize':$book->initialize();break;
                case 'account':$book->addAccount($v);break;
                case 'deactivate':$book->deactivate($v['id']);break;
                case 'period':$book->period($v['period']);break;
                case 'close-period':$book->period($v['period'],true);break;
                case 'journal':$book->journal($v);break;
                case 'opening':$book->journal($v,true);break;
                case 'post':$book->post($v['id']);break;
                case 'discard':$book->discard($v['id']);break;
                case 'reverse':$book->reverse($v['id'],$v['date'],$v['reason']);break;
                case 'document':$book->document($v);break;
                case 'settle':$book->settle($v);break;
            }
            $params=[$company,$page];
            if(isset($v['date'])){$params['from']=Carbon::parse($v['date'])->startOfMonth()->toDateString();$params['to']=max($v['date'],Carbon::today()->toDateString());}
            return redirect()->route('kan.finance.screen',$params)->with('kf_notice','Operation completed. Financial records have been updated.');
        }catch(DomainException $e){
            return redirect()->route('kan.finance.screen',[$company,$page])->withErrors(['finance'=>$e->getMessage()])->withInput();
        }
    }
    private function safeCsv($value)
    {
        $text=(string)$value;
        // Neutralize spreadsheet formula injection from text fields. Signed
        // numeric values produced by Money::decimal are intentionally numeric.
        if(preg_match('/^\s*[=+\-@\t\r]/',$text)&&!preg_match('/^-?[0-9]+(?:\.[0-9]+)?$/D',$text))return "'".$text;
        return $text;
    }
    public function export(Request $request,$company,$report)
    {
        $ctx=new Context($company);$ctx->require('read');abort_unless(isset(Reports::catalog()[$report]),404);
        try{
            $f=$this->filters($request,$ctx,'reports');$r=new Reports($ctx,$f);$data=$r->report($report,$this->ledgerAccount($r,$f['account']));
            return response()->streamDownload(function()use($data,$ctx,$f){
                $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
                fputcsv($out,['Company',$this->safeCsv($ctx->settings['name']??$ctx->company),'Currency',$ctx->currency(),'From',$f['from'],'To',$f['to'],'Branch',$this->safeCsv($f['branch']?:'All'),'Cost center',$this->safeCsv($f['center']?:'All')]);
                fputcsv($out,$data['headers']);foreach($data['rows'] as $row)fputcsv($out,array_map([$this,'safeCsv'],$row));fclose($out);
            },'KAN-finance-'.$report.'-'.$f['to'].'.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'no-store']);
        }catch(DomainException $e){return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>$e->getMessage()],422);}
    }
}
