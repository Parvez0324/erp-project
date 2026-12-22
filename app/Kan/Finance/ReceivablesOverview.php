<?php
namespace App\Kan\Finance;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/** Read-only AR dashboard. Posting, settlement and authorization remain in Book/Context. */
class ReceivablesOverview
{
    public static function build(Reports $r, Request $request)
    {
        $v=$request->validate(['customer'=>'nullable|string|max:150','page'=>'nullable|integer|min:1']);
        $customer=$v['customer']??'';$f=$r->f;$s=$r->subledger('ar');
        $customers=$s['rows']->pluck('party')->unique()->sort(SORT_NATURAL|SORT_FLAG_CASE)->values();
        $term=mb_strtolower($f['q']);
        $rows=$s['rows']->filter(function($row)use($f,$customer,$term){
            return ($row->document_date>=$f['from']||$row->outstanding>0||$row->status==='Draft')
                && ($customer===''||$row->party===$customer)
                && ($term===''||mb_strpos(mb_strtolower($row->party.' '.$row->number.' '.$row->external_ref),$term)!==false)
                && ($f['doc_status']===''||$row->status===$f['doc_status'])
                && ($f['aging']===''||($row->journal_status==='posted'&&$row->outstanding>0&&$row->bucket===$f['aging']));
        })->values();
        $perPage=10;$page=max(1,min((int)($v['page']??1),max(1,(int)ceil($rows->count()/$perPage))));
        $invoices=new LengthAwarePaginator($rows->forPage($page,$perPage)->values(),$rows->count(),$perPage,$page,['path'=>$request->url(),'query'=>$request->except('page')]);

        // Fully settled normal invoices as of the selected cutoff. V1 has no receipt reversals.
        $settled=DB::table('kf_settlements as s')->join('kf_documents as d','d.id','=','s.document_id')
            ->join('kf_journals as j','j.id','=','s.journal_id')->join('kf_journals as dj','dj.id','=','d.journal_id')
            ->where('s.company',$r->ctx->company)->where('d.company',$r->ctx->company)
            ->where('j.company',$r->ctx->company)->where('dj.company',$r->ctx->company)
            ->where('j.status','posted')->where('dj.status','posted')->where('d.direction','ar')
            ->where('d.opening_item',false)->where('s.payment_date','<=',$f['to'])
            ->where('dj.entry_date','<=',$f['to']);
        if($f['branch']!=='')$settled->where('d.branch',$f['branch']);
        if($f['center']!=='')$settled->where('d.cost_center',$f['center']);
        $settled=$settled->select('d.id','d.document_date','d.amount')
            ->selectRaw('MAX(s.payment_date) AS final_date')->groupBy('d.id','d.document_date','d.amount')
            ->havingRaw('SUM(s.amount) = d.amount')->limit(10001)->get();
        if($settled->count()>10000)throw new \DomainException('Collection-history scope exceeds 10,000 invoices. Narrow the branch scope.');
        $daysFor=function($from,$to)use($settled){
            $sum=0;$count=0;
            foreach($settled as $invoice){
                if($invoice->final_date<$from||$invoice->final_date>$to||$invoice->final_date<$invoice->document_date)continue;
                $sum+=(int)Carbon::parse($invoice->document_date)->diffInDays(Carbon::parse($invoice->final_date));$count++;
            }
            return $count?round($sum/$count,1):null;
        };
        $active=function($sub,$from){
            return $sub['rows']->where('journal_status','posted')->filter(function($row)use($from){
                return $row->outstanding>0||(!$row->opening_item&&$row->document_date>=$from);
            })->pluck('party')->unique()->count();
        };
        $snapshot=function($sub,$from,$to)use($daysFor,$active){
            return ['period_total'=>$sub['period_total'],'outstanding'=>$sub['outstanding'],'overdue'=>$sub['overdue'],
                'collection_days'=>$daysFor($from,$to),'active_customers'=>$active($sub,$from)];
        };
        $metrics=$snapshot($s,$f['from'],$f['to']);
        $days=(int)Carbon::parse($f['from'])->diffInDays(Carbon::parse($f['to']))+1;
        $priorEnd=Carbon::parse($f['from'])->subDay();$priorFrom=$priorEnd->copy()->subDays($days-1);
        $pf=array_merge($f,['from'=>$priorFrom->toDateString(),'to'=>$priorEnd->toDateString()]);
        $prior=$snapshot((new Reports($r->ctx,$pf))->subledger('ar'),$pf['from'],$pf['to']);
        $months=[];$cursor=Carbon::parse($f['to'])->startOfMonth()->subMonths(5);
        for($i=0;$i<6;$i++){
            $start=$cursor->toDateString();$end=min($f['to'],$cursor->copy()->endOfMonth()->toDateString());
            $m=(new Reports($r->ctx,array_merge($f,['from'=>$start,'to'=>$end])))->subledger('ar');
            $months[]=array_merge(['label'=>$cursor->format('M Y')],$snapshot($m,$start,$end));$cursor->addMonth();
        }
        // Finance V1 has no customer-industry field. Only explicit per-company mappings are used.
        $mappings=(array)config('kan_finance_ar.customer_types',[]);
        $mapping=(array)($mappings[$r->ctx->company]??[]);
        $categories=[];
        foreach($s['rows']->where('journal_status','posted') as $row){
            if($row->outstanding<=0)continue;
            $type=$mapping[$row->party]??'Unclassified';
            if(!is_string($type)||trim($type)==='')$type='Unclassified';
            $type=trim($type);$categories[$type]=($categories[$type]??0)+(int)$row->outstanding;
        }
        arsort($categories);
        if(count($categories)>6){
            $first=array_slice($categories,0,5,true);$rest=array_sum(array_slice($categories,5,null,true));
            $other='Other customer types';while(isset($first[$other]))$other.=' +';
            $first[$other]=$rest;$categories=$first;
        }
        $top=array_filter($s['top'],function($amount){return $amount>0;});
        return compact('s','customer','customers','invoices','metrics','prior','months','categories','top','priorFrom','priorEnd');
    }
}
