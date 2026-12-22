<?php
namespace App\Kan\Finance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Pagination\LengthAwarePaginator;

/** Read-only AP presentation data. Posting remains in the original Book service. */
class PayablesOverview
{
    public static function build(Reports $r, Request $request)
    {
        $v=$request->validate([
            'ap_tab'=>['nullable',Rule::in(['overview','bills','payments','aging','vendors','reports'])],
            'vendor'=>'nullable|string|max:150',
            'page'=>'nullable|integer|min:1',
        ]);
        $tab=$v['ap_tab']??'overview';$vendor=$v['vendor']??'';$f=$r->f;
        $s=$r->subledger('ap');
        $vendors=$s['rows']->pluck('party')->unique()->sort(SORT_NATURAL|SORT_FLAG_CASE)->values();
        $term=mb_strtolower($f['q']);
        $match=function($row)use($vendor,$term){
            return ($vendor===''||$row->party===$vendor)
                && ($term===''||mb_strpos(mb_strtolower($row->party.' '.$row->number.' '.$row->external_ref),$term)!==false);
        };
        $rows=$s['rows']->filter(function($row)use($f,$match,$tab){
            // Preserve carry-forward unpaid documents and drafts.
            return ($row->document_date>=$f['from']||$row->outstanding>0||$row->status==='Draft')
                && $match($row) && ($f['doc_status']===''||$row->status===$f['doc_status'])
                && ($f['aging']===''||($row->journal_status==='posted'&&$row->outstanding>0&&$row->bucket===$f['aging']))
                && ($tab!=='aging'||$row->outstanding>0);
        })->values();
        $posted=$rows->where('journal_status','posted');
        $totals=['amount'=>$posted->sum('amount'),'paid'=>$posted->sum('paid'),'outstanding'=>$posted->sum('outstanding')];
        $perPage=10;$page=max(1,min((int)($v['page']??1),max(1,(int)ceil($rows->count()/$perPage))));
        $bills=new LengthAwarePaginator($rows->forPage($page,$perPage)->values(),$rows->count(),$perPage,$page,['path'=>$request->url(),'query'=>$request->except('page')]);
        $priorEnd=Carbon::parse($f['from'])->subDay();$days=(int)Carbon::parse($f['from'])->diffInDays(Carbon::parse($f['to']))+1;
        $priorFrom=$priorEnd->copy()->subDays($days-1);
        $prior=['period_total'=>null,'outstanding'=>null,'overdue'=>null,'next'=>null];$months=[];
        if($tab==='overview'){
            $priorR=new Reports($r->ctx,array_merge($f,['from'=>$priorFrom->toDateString(),'to'=>$priorEnd->toDateString()]));
            $prior=$priorR->subledger('ap');
            $cursor=Carbon::parse($f['to'])->startOfMonth()->subMonths(5);
            for($i=0;$i<6;$i++){
                $start=$cursor->toDateString();$end=min($f['to'],$cursor->copy()->endOfMonth()->toDateString());
                $m=(new Reports($r->ctx,array_merge($f,['from'=>$start,'to'=>$end])))->subledger('ap');
                $months[]=['label'=>$cursor->format('M Y'),'period_total'=>$m['period_total'],'outstanding'=>$m['outstanding'],'overdue'=>$m['overdue'],'next'=>$m['next']];
                $cursor->addMonth();
            }
        }
        $vendorRows=collect();$payments=null;
        if($tab==='vendors'){
            $vendorRows=$s['rows']->where('journal_status','posted')->filter($match)->groupBy('party')->map(function($rows,$name){
                return ['name'=>$name,'count'=>$rows->count(),'amount'=>$rows->sum('amount'),'paid'=>$rows->sum('paid'),'outstanding'=>$rows->sum('outstanding')];
            })->sortByDesc('outstanding')->values();
            $vp=max(1,min((int)($v['page']??1),max(1,(int)ceil($vendorRows->count()/10))));
            $vendorRows=new LengthAwarePaginator($vendorRows->forPage($vp,10)->values(),$vendorRows->count(),10,$vp,['path'=>$request->url(),'query'=>$request->except('page')]);
        }
        if($tab==='payments'){
            $q=DB::table('kf_settlements as s')->join('kf_documents as d','d.id','=','s.document_id')
                ->join('kf_journals as j','j.id','=','s.journal_id')
                ->join('kf_journals as dj','dj.id','=','d.journal_id')
                ->where('s.company',$r->ctx->company)->where('d.company',$r->ctx->company)
                ->where('j.company',$r->ctx->company)->where('dj.company',$r->ctx->company)
                ->where('j.status','posted')->where('dj.status','posted')->where('d.direction','ap')
                ->whereBetween('s.payment_date',[$f['from'],$f['to']]);
            if($f['branch']!=='')$q->where('d.branch',$f['branch']);
            if($f['center']!=='')$q->where('d.cost_center',$f['center']);
            if($vendor!=='')$q->where('d.party',$vendor);
            if($f['q']!=='')$q->where(function($x)use($f){$like='%'.$f['q'].'%';$x->where('d.party','like',$like)->orWhere('d.number','like',$like)->orWhere('s.reference','like',$like)->orWhere('d.external_ref','like',$like);});
            $payments=$q->select('s.id','s.payment_date','s.reference','s.amount','s.journal_id','d.number','d.party')->orderBy('s.payment_date','desc')->orderBy('s.id','desc')->paginate(10)->appends($request->except('page'));
        }
        $top=array_filter($s['top'],function($amount){return $amount>0;});
        return compact('tab','vendor','vendors','s','prior','months','bills','totals','vendorRows','payments','top','priorFrom','priorEnd');
    }
}
