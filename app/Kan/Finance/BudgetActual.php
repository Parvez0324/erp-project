<?php
namespace App\Kan\Finance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DomainException;

/** Read-only projection: one authorized company, all branches, integer minor units. */
class BudgetActual
{
    private $ctx;
    public function __construct(Context $ctx){$ctx->require('read');$this->ctx=$ctx;}
    public function snapshot($fy,$cutoff){
        $company=$this->ctx->company;$start=sprintf('%04d-04-01',$fy);$end=sprintf('%04d-03-31',$fy+1);
        $cutoff=min($cutoff,$end);$months=[];
        for($i=0;$i<12;$i++)$months[]=Carbon::parse($start)->addMonths($i)->format('Y-m');
        $accounts=DB::table('kf_accounts')->where('company',$company)->whereIn('type',['income','expense'])->where('posting',1)->get()->keyBy('code');
        $centers=$this->ctx->centers();$cfg=(array)config('kan_finance_budget.companies.'.$company,[]);
        $maps=(array)($cfg['centers']??[]);$projects=(array)($cfg['projects']??[]);$facts=[];
        $make=function($month,$code,$center) use($accounts,$centers,$maps,$projects,$cutoff){
            $a=$accounts->get($code);$m=$maps[$center]??[];$p=(string)($m['project']??'');$meta=$projects[$p]??[];
            return ['month'=>$month,'code'=>(string)$code,'name'=>$a->name,'type'=>$a->type,'center'=>$center,'centerName'=>(string)($centers[$center]??($center?:'Unassigned')),
                'department'=>(string)($m['department']??'Unassigned'),'group'=>(string)($m['group']??'Unassigned'),'project'=>$p?:'Unassigned','projectName'=>(string)($meta['name']??($p?:'Unassigned')),
                'portfolio'=>(string)($meta['portfolio']??'Unassigned'),'status'=>(string)($meta['status']??'Unassigned'),
                'progress'=>isset($meta['progress'])&&is_numeric($meta['progress'])?max(0,min(100,(int)$meta['progress'])):null,
                'actual'=>$month<=substr($cutoff,0,7)?0:null,'budget'=>null,'forecast'=>null];
        };
        if($cutoff>=$start){
            $rows=DB::table('kf_lines as l')->join('kf_journals as j','j.id','=','l.journal_id')->join('kf_accounts as a','a.id','=','l.account_id')
                ->where('j.company',$company)->where('a.company',$company)->where('j.status','posted')->where('j.kind','<>','opening')
                ->whereBetween('j.entry_date',[$start,$cutoff])->whereIn('a.type',['income','expense'])->where('a.posting',1)
                ->selectRaw("SUBSTR(j.entry_date,1,7) as month, a.code, j.cost_center, SUM(CASE WHEN a.type='income' THEN l.credit-l.debit ELSE l.debit-l.credit END) as amount")
                ->groupBy(DB::raw('SUBSTR(j.entry_date,1,7)'),'a.code','j.cost_center')->limit(20001)->get();
            if(count($rows)>20000)throw new DomainException('Report scope exceeds 20,000 grouped records. Ask your administrator to build a summarized data source.');
            foreach($rows as $r){$center=(string)$r->cost_center;$key=json_encode([$r->month,(string)$r->code,$center]);$f=$make($r->month,$r->code,$center);$f['actual']=(int)$r->amount;$facts[$key]=$f;}
        }
        $seen=[];foreach((array)($cfg['plan']??[]) as $r){
            if(!is_array($r)||!isset($r['month'])||!is_string($r['month'])||!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D',$r['month']))throw new DomainException('Invalid budget month in server configuration.');
            if(!in_array($r['month'],$months,true))continue;
            $code=(string)($r['account']??'');$center=(string)($r['center']??'');
            if(!$accounts->has($code)||($center!==''&&!array_key_exists($center,$centers)))throw new DomainException('Budget configuration references an unknown posting account or cost center.');
            $key=json_encode([$r['month'],$code,$center]);if(isset($seen[$key]))throw new DomainException('Duplicate budget record for month, account and cost center.');$seen[$key]=true;
            $f=$facts[$key]??$make($r['month'],$code,$center);
            foreach(['budget','forecast'] as $metric){$v=$r[$metric.'_minor']??null;if($v!==null&&(!is_int($v)||abs($v)>9000000000000))throw new DomainException('Budget/forecast values must be integer minor units within the supported range.');$f[$metric]=$v;}
            $facts[$key]=$f;
        }
        if(count($facts)>20000)throw new DomainException('Report scope exceeds 20,000 grouped records.');
        $sum=0;foreach($facts as $f)foreach(['actual','budget','forecast'] as $metric){$sum+=abs($f[$metric]??0);if($sum>9000000000000000)throw new DomainException('Report amounts exceed the supported calculation range.');}
        return ['facts'=>array_values($facts),'months'=>$months,'asOf'=>$cutoff,'planConfigured'=>count($seen)>0,'centerMap'=>count($maps)>0];
    }
}
