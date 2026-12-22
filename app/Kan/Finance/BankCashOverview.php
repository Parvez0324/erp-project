<?php
namespace App\Kan\Finance;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use DomainException;

class BankCashOverview
{
    private $ctx;
    public function __construct(Context $ctx){$this->ctx=$ctx;}
    private function lines($branch=''){
        $q=DB::table('kf_journals as j')->join('kf_lines as l','l.journal_id','=','j.id')->join('kf_accounts as a','a.id','=','l.account_id')
            ->where('j.company',$this->ctx->company)->where('a.company',$this->ctx->company)
            ->where('j.status','posted')->where('a.type','asset')->where('a.classification','cash')->where('a.posting',true);
        if($branch!=='')$q->where('j.branch',$branch);
        return $q;
    }
    public function snapshot($from,$to,$branch){
        $ctx=$this->ctx;
        $metadata=(array)(config('kan_finance_bank.accounts',[])[$ctx->company]??[]);
        $accounts=[];$running=[];
        $opening=(clone $this->lines($branch))->where(function($q)use($from){$q->where('j.entry_date','<',$from)->orWhere(function($q)use($from){$q->where('j.entry_date',$from)->where('j.kind','opening');});})->select('a.id')->selectRaw('SUM(l.debit-l.credit) AS amount')->groupBy('a.id')->get()->keyBy('id');
        foreach(DB::table('kf_accounts')->where('company',$ctx->company)->where('type','asset')->where('classification','cash')->where('posting',true)->orderBy('code')->get() as $a){
            $m=(array)($metadata[$a->code]??[]);$kind=$m['kind']??$a->role;
            if(!in_array($kind,['bank','cash'],true))$kind='unclassified';
            $last4=(string)($m['last4']??'');$last4=preg_match('/^[0-9]{4}$/D',$last4)?$last4:'';
            $o=(int)($opening->get($a->id)->amount??0);
            $accounts[$a->id]=['id'=>(int)$a->id,'code'=>$a->code,'name'=>$a->name,'kind'=>$kind,'institution'=>(string)($m['institution']??''),'last4'=>$last4,'type'=>(string)($m['type']??''),'description'=>(string)($m['description']??''),'center'=>(string)($m['center']??''),'active'=>(bool)$a->active,'opening'=>$o,'balance'=>$o,'in'=>0,'out'=>0,'openingMovement'=>0];
            $running[$a->id]=$o;
        }
        $q=$this->lines($branch)->where('j.entry_date','>=',$from)->where('j.entry_date','<=',$to)
            ->where(function($q)use($from){$q->where('j.entry_date','<>',$from)->orWhere('j.kind','<>','opening');});
        $rows=$q->leftJoin('kf_settlements as st',function($join)use($ctx){$join->on('st.journal_id','=','j.id')->where('st.company',$ctx->company);})
            ->leftJoin('kf_documents as doc',function($join)use($ctx){$join->on('doc.id','=','st.document_id')->where('doc.company',$ctx->company);})
            ->select('doc.party','j.id as journal','j.entry_date as date','j.reference','j.memo','j.kind','j.branch','j.cost_center','l.id','l.account_id','l.debit','l.credit')
            ->orderBy('j.entry_date')->orderBy('j.id')->orderBy('l.id')->limit(10001)->get();
        if($rows->count()>10000)throw new DomainException('This period contains more than 10,000 cash ledger lines. Narrow the date range.');
        // An internal transfer must have balanced cash legs and no other ledger lines.
        $allCounts=[];
        $ids=$rows->pluck('journal')->unique()->values()->all();
        foreach(array_chunk($ids,500) as $batch){
            foreach(DB::table('kf_lines as l')->join('kf_journals as j','j.id','=','l.journal_id')->where('j.company',$ctx->company)->whereIn('j.id',$batch)->select('j.id')->selectRaw('COUNT(*) AS n')->groupBy('j.id')->get() as $count)$allCounts[$count->id]=(int)$count->n;
        }
        $journalStats=[];$in=0;$out=0;$transfers=0;
        foreach($rows->groupBy('journal') as $id=>$group){
            $net=0;$positive=0;foreach($group as $r){$n=(int)$r->debit-(int)$r->credit;$net+=$n;$positive+=max(0,$n);}
            $openingKind=$group->first()->kind==='opening';
            $transfer=!$openingKind && $net===0 && $positive>0 && $group->count()===($allCounts[$id]??-1) && $group->pluck('account_id')->unique()->count()>1;
            $journalStats[$id]=$transfer;
            if(!$openingKind){if($transfer)$transfers+=$positive;else{$in+=max(0,$net);$out+=max(0,-$net);}}
        }
        $transactions=[];
        foreach($rows as $r){
            $id=$r->account_id;$a=&$accounts[$id];$n=(int)$r->debit-(int)$r->credit;
            $running[$id]+=$n;$a['balance']=$running[$id];
            if($r->kind==='opening'){$a['openingMovement']+=$n;$type='Opening';}
            else{$a['in']+=max(0,$n);$a['out']+=max(0,-$n);$type=$journalStats[$r->journal]?'Transfer':($r->kind==='reversal'?'Adjustment':($n>=0?'Receipt':'Payment'));}
            $transactions[]=['id'=>(int)$r->id,'journal'=>(int)$r->journal,'date'=>$r->date,'reference'=>$r->reference,'description'=>$r->memo,'party'=>$r->party??'','account'=>(int)$id,'accountName'=>$a['name'],'kind'=>$a['kind'],'type'=>$type,'amount'=>$n,'balance'=>$running[$id],'status'=>'Posted','branch'=>$ctx->branches()[$r->branch]??$r->branch,'center'=>$ctx->centers()[$r->cost_center]??''];
            unset($a);
        }
        // Eight month-end observations, with the final date capped at the chosen as-of date.
        $first=Carbon::parse($to)->startOfMonth()->subMonths(7);$trend=[];
        for($i=0;$i<8;$i++){
            $month=$first->copy()->addMonths($i);$asOf=min($to,$month->copy()->endOfMonth()->toDateString());
            $amounts=$this->lines($branch)->where('j.entry_date','<=',$asOf)->select('a.id')->selectRaw('SUM(l.debit-l.credit) AS amount')->groupBy('a.id')->get();
            $bank=0;$cash=0;foreach($amounts as $amt){$kind=$accounts[$amt->id]['kind']??'unclassified';if($kind==='bank')$bank+=(int)$amt->amount;if($kind==='cash')$cash+=(int)$amt->amount;}
            $trend[]=['label'=>$month->format('M y'),'bank'=>$bank,'cash'=>$cash];
        }
        return ['accounts'=>array_values($accounts),'transactions'=>array_reverse($transactions),'trend'=>$trend,'totals'=>['receipts'=>$in,'payments'=>$out,'transfers'=>$transfers,'journals'=>count($journalStats)]];
    }
}
