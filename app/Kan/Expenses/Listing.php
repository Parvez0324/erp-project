<?php
namespace App\Kan\Expenses;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Account\Entities\Voucher;
final class Listing {
    public static function base(int $scope,string $currency) {
        $accounts=DB::table('transactions as t')->join('chart_accounts as a','a.id','=','t.account_id')
            ->where('t.voucherable_type',(new Voucher)->getMorphClass())->whereIn('t.voucherable_id',DB::table('expenses')->where('showroom_id',$scope)->select('voucher_id'))->groupBy('t.voucherable_id')
            ->selectRaw("t.voucherable_id, GROUP_CONCAT(DISTINCT CASE WHEN t.type='Dr' THEN a.name END SEPARATOR ', ') expense_accounts, GROUP_CONCAT(DISTINCT CASE WHEN t.type='Cr' THEN a.name END SEPARATOR ', ') paid_through, SUM(CASE WHEN t.type='Cr' AND a.configuration_group_id IN (1,2) THEN t.amount ELSE 0 END) paid_credit, MIN(CASE WHEN t.type='Dr' THEN a.id END) account_id, GROUP_CONCAT(DISTINCT CASE WHEN t.type='Dr' THEN a.id END) account_ids");
        $workflow=Schema::hasTable('kan_workflow_requests');
        $v=DB::table('expenses as e')->join('vouchers as v','e.voucher_id','=','v.id')
            ->leftJoinSub($accounts,'a',function($j){$j->on('a.voucherable_id','=','v.id');})
            ->leftJoin('kan_expense_receipts as r',function($j){$j->on('r.expense_id','=','e.id')->on('r.showroom_id','=','e.showroom_id');})
            ->where('e.showroom_id',$scope);
        $wfStatus="NULL";
        if($workflow){
            $latest=DB::table('kan_workflow_requests')->where('module','expenses')->groupBy('document_id')->selectRaw('document_id, MAX(id) last_id');
            $v->leftJoinSub($latest,'wl',function($j){$j->on('e.id','=','wl.document_id');})->leftJoin('kan_workflow_requests as w','w.id','=','wl.last_id');
            $wfStatus="CASE WHEN v.is_approve=0 THEN w.status ELSE NULL END";
        }
        $v->selectRaw("e.id expense_id,r.id receipt_id,v.id voucher_id,COALESCE(r.bill_date,v.date) expense_date,v.date payment_date,COALESCE(a.expense_accounts,'—') account_name,a.account_id,a.account_ids,COALESCE(r.reference,v.tx_id) reference, r.vendor, a.paid_through,r.billable,r.due_date,r.filename,v.amount,? currency,COALESCE(r.currency,?) document_currency,COALESCE(r.amount,v.amount) document_amount,COALESCE(r.bill_fx_rate,1) bill_fx_rate,COALESCE(r.bill_fx_date,v.date) bill_fx_date,r.payment_fx_rate,r.payment_fx_date, $wfStatus workflow_status, CASE WHEN v.is_approve=0 THEN 'Pending approval' WHEN v.is_approve<>1 THEN 'Cancelled' WHEN v.voucher_type IN ('CV','BV') AND ROUND(a.paid_credit,2)=ROUND(v.amount,2) THEN 'Paid' ELSE 'Posted' END payment_status",[$currency,$currency]);
        $r=DB::table('kan_expense_receipts as r')->leftJoin('chart_accounts as a','a.id','=','r.account_id')
            ->where('r.showroom_id',$scope)->where('r.state','unpaid')->where('r.base_currency',$currency)->whereNotNull('r.base_amount')
            ->selectRaw("NULL expense_id,r.id receipt_id,NULL voucher_id,r.bill_date expense_date,NULL payment_date,COALESCE(a.name,'—') account_name,r.account_id,CAST(r.account_id AS CHAR) account_ids,r.reference,r.vendor,NULL paid_through,r.billable,r.due_date,r.filename,r.base_amount amount,r.base_currency currency,r.currency document_currency,r.amount document_amount,r.bill_fx_rate,r.bill_fx_date,NULL payment_fx_rate,NULL payment_fx_date,NULL workflow_status,CASE WHEN r.due_date<? THEN 'Overdue' ELSE 'Due' END payment_status",[now()->toDateString()]);
        return DB::query()->fromSub($v->unionAll($r),'rows');
    }
    public static function params($req):array {
        $today=now()->toDateString();$start=now()->startOfMonth()->toDateString();
        $v=$req->validate(['from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d','tab'=>'nullable|in:all,inbox,pending','status'=>'nullable|in:Paid,Due,Overdue,Pending approval,Posted,Cancelled','account'=>'nullable|integer|min:1','document_currency'=>'nullable|in:'.implode(',',Fx::currencies()),'q'=>'nullable|string|max:100','per_page'=>'nullable|in:10,25,50,100']);
        $v=array_merge(['from'=>$start,'to'=>$today,'tab'=>'all','status'=>'','account'=>'','document_currency'=>'','q'=>'','per_page'=>10],array_filter($v,function($x){return $x!==null;}));
        abort_unless($v['from']<=$v['to']&&$v['to']<=$today,422,'Use a valid date range ending today or earlier.');
        return $v;
    }
    public static function query(int $scope,array $p,string $currency){
        $q=self::base($scope,$currency)->whereBetween('expense_date',[$p['from'],$p['to']]);
        if($p['document_currency']!=='')$q->where('document_currency',$p['document_currency']);
        if($p['tab']==='pending')$q->where('payment_status','Pending approval');
        if($p['status']!=='')$q->where('payment_status',$p['status']);
        if($p['account']!=='')$q->whereRaw('FIND_IN_SET(?, account_ids)>0',[(int)$p['account']]);
        if($p['q']!==''){$term='%'.$p['q'].'%';$q->where(function($q)use($term){$q->where('vendor','like',$term)->orWhere('reference','like',$term)->orWhere('account_name','like',$term)->orWhere('paid_through','like',$term);});}
        return $q;
    }
    public static function kpis(int $scope,array $p,string $currency):array {
        $base=self::base($scope,$currency);
        if($p['document_currency']!=='')$base->where('document_currency',$p['document_currency']);
        return [
            'total'=>(clone $base)->whereBetween('expense_date',[$p['from'],$p['to']])->where('payment_status','<>','Cancelled')->sum('amount'),
            'paid'=>(clone $base)->whereBetween('payment_date',[$p['from'],$p['to']])->where('payment_status','Paid')->sum('amount'),
            'due'=>(clone $base)->whereIn('payment_status',['Due','Overdue'])->whereDate('expense_date','<=',now()->toDateString())->sum('amount'),
            'overdue'=>(clone $base)->where('payment_status','Overdue')->whereDate('expense_date','<=',now()->toDateString())->sum('amount'),
            'pending'=>(clone $base)->whereBetween('expense_date',[$p['from'],$p['to']])->where('payment_status','Pending approval')->count(),
        ];
    }
}
