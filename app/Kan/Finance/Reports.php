<?php
namespace App\Kan\Finance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Reports
{
    public $ctx; public $f;
    public function __construct(Context $ctx,array $filters){$this->ctx=$ctx;$this->f=$filters;}
    public function accounts(){return DB::table('kf_accounts')->where('company',$this->ctx->company)->orderBy('code')->get();}
    public function journalQuery($posted=true,$start=null,$end=null)
    {
        $q=DB::table('kf_journals as j')->where('j.company',$this->ctx->company);
        if($posted)$q->where('j.status','posted');
        if($start)$q->where('j.entry_date','>=',$start);
        if($end)$q->where('j.entry_date','<=',$end);
        if($this->f['branch']!=='')$q->where('j.branch',$this->f['branch']);
        if($this->f['center']!=='')$q->where('j.cost_center',$this->f['center']);
        return $q;
    }
    public function lines($start=null,$end=null)
    {
        return $this->journalQuery(true,$start,$end)->join('kf_lines as l','l.journal_id','=','j.id')->join('kf_accounts as a','a.id','=','l.account_id')->where('a.company',$this->ctx->company);
    }
    public function trial()
    {
        $start=$this->f['from'];$end=$this->f['to'];
        // Initial opening journals on the start day contribute to opening, not period movement.
        $agg=$this->lines(null,$end)->select('l.account_id')
          ->selectRaw('SUM(CASE WHEN j.entry_date < ? OR (j.entry_date = ? AND j.kind = ?) THEN l.debit-l.credit ELSE 0 END) AS opening',[$start,$start,'opening'])
          ->selectRaw('SUM(CASE WHEN j.entry_date >= ? AND NOT (j.entry_date = ? AND j.kind = ?) THEN l.debit ELSE 0 END) AS debit',[$start,$start,'opening'])
          ->selectRaw('SUM(CASE WHEN j.entry_date >= ? AND NOT (j.entry_date = ? AND j.kind = ?) THEN l.credit ELSE 0 END) AS credit',[$start,$start,'opening'])
          ->groupBy('l.account_id')->get()->keyBy('account_id');
        $out=[];
        foreach($this->accounts() as $a){
            if(!$a->posting || ($this->f['type']!=='' && $a->type!==$this->f['type']))continue;
            $r=$agg->get($a->id);$o=(int)($r->opening??0);$d=(int)($r->debit??0);$c=(int)($r->credit??0);$close=$o+$d-$c;
            $out[]=['id'=>$a->id,'code'=>$a->code,'name'=>$a->name,'type'=>$a->type,'classification'=>$a->classification,'opening_debit'=>max(0,$o),'opening_credit'=>max(0,-$o),'debit'=>$d,'credit'=>$c,'closing_debit'=>max(0,$close),'closing_credit'=>max(0,-$close),'closing'=>$close,'opening'=>$o];
        }
        return $out;
    }
    public function ledger($account)
    {
        $a=$this->accounts()->firstWhere('id',$account);if(!$a||!$a->posting)return ['account'=>null,'opening'=>0,'debit'=>0,'credit'=>0,'closing'=>0,'rows'=>[]];
        $start=$this->f['from'];$end=$this->f['to'];
        $base=$this->lines(null,$end)->where('l.account_id',$a->id);
        $opening=(int)(clone $base)->where(function($q)use($start){$q->where('j.entry_date','<',$start)->orWhere(function($q)use($start){$q->where('j.entry_date',$start)->where('j.kind','opening');});})->sum(DB::raw('l.debit-l.credit'));
        $q=(clone $base)->where('j.entry_date','>=',$start)->where(function($q)use($start){$q->where('j.entry_date','<>',$start)->orWhere('j.kind','<>','opening');});
        $d=(int)(clone $q)->sum('l.debit');$c=(int)(clone $q)->sum('l.credit');
        $rows=$q->select('j.id','j.entry_date','j.reference','j.memo','j.branch','j.cost_center','j.kind','l.debit','l.credit','l.id as line_id')->orderBy('j.entry_date')->orderBy('j.id')->orderBy('l.id')->limit(5001)->get();
        if($rows->count()>5000)throw new \DomainException('Ledger exceeds 5,000 lines. Narrow the date range before viewing/exporting.');
        $balance=$opening;foreach($rows as $r){$balance+=(int)$r->debit-(int)$r->credit;$r->balance=$balance;}
        return ['account'=>$a,'opening'=>$opening,'debit'=>$d,'credit'=>$c,'closing'=>$opening+$d-$c,'rows'=>$rows];
    }
    public function documents($direction)
    {
        $end=$this->f['to'];
        $paid=DB::table('kf_settlements')->select('document_id')->selectRaw('SUM(amount) AS paid')->where('company',$this->ctx->company)->where('payment_date','<=',$end)->groupBy('document_id');
        $q=DB::table('kf_documents as d')->join('kf_journals as j','j.id','=','d.journal_id')
          ->leftJoinSub($paid,'s',function($join){$join->on('s.document_id','=','d.id');})
          ->where('d.company',$this->ctx->company)->where('j.company',$this->ctx->company)->where('d.direction',$direction)->where('j.entry_date','<=',$end);
        if($this->f['branch']!=='')$q->where('d.branch',$this->f['branch']);
        if($this->f['center']!=='')$q->where('d.cost_center',$this->f['center']);
        $rows=$q->select('d.*','j.status as journal_status','j.created_by','j.entry_date as posting_date')->selectRaw('COALESCE(s.paid,0) AS paid')->orderBy('d.document_date','desc')->orderBy('d.id','desc')->limit(10001)->get();
        if($rows->count()>10000)throw new \DomainException('Document scope exceeds 10,000 records. Restrict to a branch or earlier as-of date.');
        foreach($rows as $r){
            $r->amount=(int)$r->amount;$r->paid=(int)$r->paid;
            $r->outstanding=$r->journal_status==='posted'?$r->amount-$r->paid:0;
            $r->days=max(0,(int)Carbon::parse($r->due_date)->diffInDays(Carbon::parse($end),false));
            $r->bucket=$r->due_date>=$end?'Not due':($r->days<=30?'1–30 days':($r->days<=60?'31–60 days':($r->days<=90?'61–90 days':'90+ days')));
            $r->status=$r->journal_status==='draft'?'Draft':($r->outstanding===0?'Paid':($r->days>0?'Overdue':'Open'));
        }
        return $rows;
    }
    public function subledger($direction)
    {
        $rows=$this->documents($direction);$posted=$rows->where('journal_status','posted');
        $period=$posted->filter(function($r){return !$r->opening_item && $r->document_date>=$this->f['from'];});
        $aging=['Not due'=>0,'1–30 days'=>0,'31–60 days'=>0,'61–90 days'=>0,'90+ days'=>0];$top=[];$overdue=0;$next=0;
        $asOf=$this->f['to'];$nextDate=Carbon::parse($asOf)->addDays(30)->toDateString();
        foreach($posted as $r){
            $aging[$r->bucket]+=$r->outstanding;$top[$r->party]=($top[$r->party]??0)+$r->outstanding;
            if($r->days>0)$overdue+=$r->outstanding;
            if($r->due_date>=$asOf&&$r->due_date<=$nextDate)$next+=$r->outstanding;
        }
        arsort($top);
        return ['rows'=>$rows,'period_total'=>$period->sum('amount'),'outstanding'=>$posted->sum('outstanding'),'overdue'=>$overdue,'next'=>$next,'aging'=>$aging,'top'=>array_slice($top,0,5,true),'parties'=>$posted->pluck('party')->unique()->count(),'collected'=>$posted->sum('paid')];
    }
    public function profit($from,$to)
    {
        $r=$this->lines($from,$to)->whereIn('a.type',['income','expense'])->select('a.type','a.classification')->selectRaw('SUM(l.debit-l.credit) AS net')->groupBy('a.type','a.classification')->get();
        $out=['revenue'=>0,'operating_revenue'=>0,'expense'=>0,'operating_expense'=>0,'cost_of_sales'=>0,'other_income'=>0,'other_expense'=>0,'income_tax'=>0];
        foreach($r as $x){
            $n=(int)$x->net;
            if($x->type==='income'){$out['revenue']-=$n;if($x->classification==='operating_income')$out['operating_revenue']-=$n;else $out['other_income']-=$n;}
            else{$out['expense']+=$n;if(isset($out[$x->classification]))$out[$x->classification]+=$n;}
        }
        $out['gross']=$out['operating_revenue']-$out['cost_of_sales'];
        $out['operating']=$out['gross']-$out['operating_expense'];$out['net']=$out['revenue']-$out['expense'];
        return $out;
    }
    public function cash($from,$to)
    {
        $q=$this->lines(null,$to)->where('a.classification','cash');
        $opening=(int)(clone $q)->where(function($x)use($from){$x->where('j.entry_date','<',$from)->orWhere('j.kind','opening');})->sum(DB::raw('l.debit-l.credit'));
        // Net movement per journal across all cash accounts avoids counting internal cash transfers as external flow.
        $rows=(clone $q)->where('j.entry_date','>=',$from)->where('j.kind','<>','opening')->select('j.id')->selectRaw('SUM(l.debit-l.credit) AS movement')->groupBy('j.id')->get();
        $in=0;$out=0;foreach($rows as $r){$n=(int)$r->movement;if($n>0)$in+=$n;else$out-=$n;}
        return ['opening'=>$opening,'in'=>$in,'out'=>$out,'closing'=>$opening+$in-$out];
    }
    public function dashboard()
    {
        $f=$this->f;$p=$this->profit($f['from'],$f['to']);
        $n=Carbon::parse($f['from'])->diffInDays(Carbon::parse($f['to']))+1;
        $priorEnd=Carbon::parse($f['from'])->subDay();$priorStart=$priorEnd->copy()->subDays($n-1);
        $prev=$this->profit($priorStart->toDateString(),$priorEnd->toDateString());
        $months=[];$cursor=Carbon::parse($f['to'])->startOfMonth()->subMonths(5);
        for($i=0;$i<6;$i++){
            $start=$cursor->toDateString();$end=min($cursor->copy()->endOfMonth()->toDateString(),$f['to']);
            $months[]=['label'=>$cursor->format('M Y'),'profit'=>$this->profit($start,$end),'cash'=>$this->cash($start,$end)];$cursor->addMonth();
        }
        $position=$this->dashboardPosition($p);
        $priorFilters=array_merge($f,['from'=>$priorStart->toDateString(),'to'=>$priorEnd->toDateString()]);
        $prior=new self($this->ctx,$priorFilters);
        $priorPosition=$prior->dashboardPosition($prev);
        $expenseRows=$this->lines($f['from'],$f['to'])->where('a.type','expense')
            ->select('a.id','a.name')->selectRaw('SUM(l.debit-l.credit) AS amount')
            ->groupBy('a.id','a.name')->get();
        $categories=[];
        foreach($expenseRows as $row){
            $value=(int)$row->amount;
            if($value!==0)$categories[]=['label'=>$row->name,'amount'=>$value];
        }
        usort($categories,function($a,$b){return abs($b['amount'])<=>abs($a['amount']);});
        // A pie has no truthful representation of negative shares.
        $hasCredit=false;
        foreach($categories as $cat)if($cat['amount']<0)$hasCredit=true;
        if(count($categories)>6){
            $rest=array_slice($categories,5);$categories=array_slice($categories,0,5);
            $categories[]=['label'=>'Other accounts','amount'=>array_sum(array_column($rest,'amount'))];
        }
        return array_merge($position,[
            'profit'=>$p,'previous'=>$prev,'months'=>$months,
            'cash'=>$this->cash($f['from'],$f['to']),
            'ar'=>$this->subledger('ar'),'ap'=>$this->subledger('ap'),
            'ar_previous'=>$prior->subledger('ar')['outstanding'],
            'ap_previous'=>$prior->subledger('ap')['outstanding'],
            'previous_ratios'=>$priorPosition['ratios'],
            'expense_categories'=>$categories,'expense_has_credit'=>$hasCredit,
            'prior_from'=>$priorStart->toDateString(),'prior_to'=>$priorEnd->toDateString(),
        ]);
    }
    private function dashboardPosition(array $p)
    {
        $trial=$this->trial();$ca=0;$cl=0;$assets=0;$liab=0;$equity=0;
        foreach($trial as $r){
            $bal=$r['closing'];
            if($r['type']==='asset'){$assets+=$bal;if(in_array($r['classification'],['cash','current_asset'],true))$ca+=$bal;}
            if($r['type']==='liability'){$liab-=$bal;if($r['classification']==='current_liability')$cl-=$bal;}
            if($r['type']==='equity')$equity-=$bal;
            if(in_array($r['type'],['income','expense'],true))$equity-=$bal;
        }
        $pct=function($a,$b){return $b>0?round(100*$a/$b,1):null;};
        $ratios=['Gross margin %'=>$pct($p['gross'],$p['operating_revenue']),'Operating margin %'=>$pct($p['operating'],$p['operating_revenue']),'Net margin %'=>$pct($p['net'],$p['revenue']),'Current ratio'=>$cl>0?round($ca/$cl,2):null,'Liabilities / equity'=>$equity>0?round($liab/$equity,2):null];
        return ['ratios'=>$ratios,'assets'=>$assets,'liabilities'=>$liab,'equity'=>$equity];
    }
    public function journalList()
    {
        $q=$this->journalQuery(false,$this->f['from'],$this->f['to']);
        if($this->f['status']!=='')$q->where('j.status',$this->f['status']);
        if($this->f['q']!=='')$q->where(function($q){$term='%'.$this->f['q'].'%';$q->where('j.reference','like',$term)->orWhere('j.memo','like',$term);});
        $q->leftJoin('kf_lines as l','l.journal_id','=','j.id')->select('j.id','j.entry_date','j.kind','j.status','j.reference','j.memo','j.branch','j.cost_center','j.created_by','j.reversal_of')->selectRaw('COALESCE(SUM(l.debit),0) AS debit, COALESCE(SUM(l.credit),0) AS credit')->groupBy('j.id','j.entry_date','j.kind','j.status','j.reference','j.memo','j.branch','j.cost_center','j.created_by','j.reversal_of');
        return $q->orderBy('j.entry_date','desc')->orderBy('j.id','desc')->paginate(15)->appends(request()->query());
    }
    public static function catalog()
    {
        return [
            'ledger'=>['Ledger reports','General ledger','Account activity with opening, debits, credits and running balance.'],
            'trial'=>['Trial balance & balances','Trial balance','Opening, movement and closing debit and credit balances.'],
            'balance-sheet'=>['Financial statements','Balance sheet','As-of position including cumulative income less expenses in equity.'],
            'profit-loss'=>['Financial statements','Profit & loss','Income and expenses for the selected date range.'],
            'activity'=>['Activity & transactions','Account activity','Individual posted account lines.'],
            'account-summary'=>['Ledger reports','Account summary','Account-wise opening, movement and closing net balances.'],
            'journal-register'=>['Activity & transactions','Journal register','Posted journal lines with account, debit and credit.'],
            'opening'=>['Trial balance & balances','Opening balances','Posted opening journal lines, through the as-of date.'],
            'ar-aging'=>['Subledger','Receivables aging','Posted open customer invoices by aging bucket.'],
            'ap-aging'=>['Subledger','Payables aging','Posted open supplier bills by aging bucket.'],
            'cash'=>['Financial statements','Cash movement summary','Net cash movements by journal; not a statutory cash-flow statement.'],
            'reconciliation'=>['Reconciliation','Control account reconciliation','AR and AP general ledger totals versus document balances.'],
        ];
    }
    public function report($key,$account=null)
    {
        $headers=[];$rows=[];$m=function($v){return Money::decimal($v);};
        if(in_array($key,['trial','account-summary'],true)){
            $headers=['Code','Account','Type','Opening Dr','Opening Cr','Movement Dr','Movement Cr','Closing Dr','Closing Cr','Closing net'];
            foreach($this->trial() as $r)$rows[]=[$r['code'],$r['name'],$r['type'],$m($r['opening_debit']),$m($r['opening_credit']),$m($r['debit']),$m($r['credit']),$m($r['closing_debit']),$m($r['closing_credit']),$m($r['closing'])];
        }elseif(in_array($key,['ledger','activity'],true)){
            $x=$this->ledger($account);
            $headers=['Date','Journal','Reference','Narration','Debit','Credit','Running balance'];
            if($x['account']){
                $rows[]=['','', 'Opening balance',$x['account']->name,'','',$m($x['opening'])];
                foreach($x['rows'] as $r)$rows[]=[$r->entry_date,'JE-'.$r->id,$r->reference,$r->memo,$m($r->debit),$m($r->credit),$m($r->balance)];
                $rows[]=['','','Closing balance','',$m($x['debit']),$m($x['credit']),$m($x['closing'])];
            }
        }elseif($key==='profit-loss'){
            $headers=['Particulars','Amount'];$p=$this->profit($this->f['from'],$this->f['to']);
            foreach(['operating_revenue'=>'Operating revenue','cost_of_sales'=>'Cost of sales','gross'=>'Gross profit','operating_expense'=>'Operating expenses','operating'=>'Operating profit','other_income'=>'Other income','other_expense'=>'Other expenses','income_tax'=>'Income tax expense','net'=>'Net profit'] as $k=>$label)$rows[]=[$label,$m($p[$k])];
        }elseif($key==='balance-sheet'){
            $headers=['Account','Type','Amount (normal sign)'];$tot=['asset'=>0,'liability'=>0,'equity'=>0];$profit=0;
            foreach($this->trial() as $r){
                $type=$r['type'];$v=$r['closing'];
                if(isset($tot[$type])){$normal=$type==='asset'?$v:-$v;$tot[$type]+=$normal;$rows[]=[$r['code'].' '.$r['name'],$type,$m($normal)];}
                else $profit-=$v;
            }
            $rows[]=['Cumulative income less expenses','equity',$m($profit)];
            $rows[]=['Total assets','asset',$m($tot['asset'])];$rows[]=['Total liabilities','liability',$m($tot['liability'])];$rows[]=['Total equity incl. cumulative result','equity',$m($tot['equity']+$profit)];$rows[]=['Difference','control',$m($tot['asset']-$tot['liability']-$tot['equity']-$profit)];
        }elseif(in_array($key,['ar-aging','ap-aging'],true)){
            $headers=['Number','Party','Document date','Due date','Outstanding','Aging'];
            foreach($this->documents(substr($key,0,2)) as $r)if($r->outstanding>0)$rows[]=[$r->number,$r->party,$r->document_date,$r->due_date,$m($r->outstanding),$r->bucket];
        }elseif($key==='journal-register'||$key==='opening'){
            $headers=['Date','Journal','Account','Reference','Narration','Debit','Credit'];
            $q=$this->lines($key==='opening'?null:$this->f['from'],$this->f['to']);
            if($key==='opening')$q->where('j.kind','opening');
            $data=$q->select('j.entry_date','j.id','a.code','a.name','j.reference','j.memo','l.debit','l.credit')->orderBy('j.entry_date')->orderBy('j.id')->orderBy('l.id')->limit(5001)->get();
            if($data->count()>5000)throw new \DomainException('More than 5,000 report lines. Narrow the filters.');
            foreach($data as $r)$rows[]=[$r->entry_date,'JE-'.$r->id,$r->code.' '.$r->name,$r->reference,$r->memo,$m($r->debit),$m($r->credit)];
        }elseif($key==='cash'){
            $headers=['Particulars','Amount'];$x=$this->cash($this->f['from'],$this->f['to']);
            foreach(['opening'=>'Opening cash','in'=>'Inflows','out'=>'Outflows','closing'=>'Closing cash'] as $k=>$label)$rows[]=[$label,$m($x[$k])];
        }elseif($key==='reconciliation'){
            $headers=['Control','Ledger','Subledger','Difference'];
            foreach(['ar','ap'] as $role){
                $a=$this->accounts()->firstWhere('role',$role);
                $net=$a?(int)$this->lines(null,$this->f['to'])->where('a.id',$a->id)->sum(DB::raw('l.debit-l.credit')):0;
                if($role==='ap')$net=-$net;$sub=$this->subledger($role)['outstanding'];$rows[]= [strtoupper($role),$m($net),$m($sub),$m($net-$sub)];
            }
        }else abort(404);
        return ['headers'=>$headers,'rows'=>$rows];
    }
}
