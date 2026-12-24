<?php
namespace App\Kan\Workflow;
use App\Kan\EInvoice\{Access,Profiles};
use Modules\Inventory\Entities\Expense;
use Modules\Account\Entities\Voucher;
final class ExpenseAdapter implements DocumentAdapter
{
    public function load(int $id,bool $lock){$q=Expense::whereKey($id);if($lock)$q->lockForUpdate();$e=$q->firstOrFail();$v=Voucher::whereKey($e->voucher_id);if($lock)$v->lockForUpdate();$e->setRelation('voucher',$v->firstOrFail());return $e;}
    public function canSubmit($d,$u): bool {return Access::active($u)&&(int)$d->voucher->is_approve===0&&(Access::admin($u)||((int)$d->created_by===(int)$u->id&&(int)$d->showroom_id===(int)session('showroom_id')));}
    public function makerId($d): int{return (int)$d->created_by;}
    public function reference($d): string{return (string)($d->voucher->tx_id?:'Expense #'.$d->id);}
    public function currency($d): ?string {$p=Profiles::get('showroom:'.$d->showroom_id);return $p['currency']??config('kan_workflow.native_currency');}
    public function amount($d): ?string{
        try{
            $amount=RuleSet::minor((string)$d->voucher->amount);$debit=0;$credit=0;
            foreach($d->voucher->transactions()->get() as $line){
                $n=RuleSet::minor((string)$line->amount);
                if($line->type==='Dr')$debit+=$n;elseif($line->type==='Cr')$credit+=$n;else Policy::fail('Invalid voucher transaction type.');
                if($debit>99999999999999||$credit>99999999999999)Policy::fail('Voucher exceeds supported approval amount.');
            }
            if($amount<1||$amount!==$debit||$amount!==$credit)Policy::fail('Expense voucher is unbalanced or does not match the total.');
            return RuleSet::decimal($amount);
        }catch(\InvalidArgumentException $e){Policy::fail($e->getMessage());}
    }
    public function snapshot($d): array {
        $v=$d->voucher;$header=[];foreach(['id','tx_id','amount','date','narration','voucher_type','payment_type','referable_id','referable_type'] as $k)$header[$k]=(string)$v->$k;
        $lines=[];foreach($v->transactions()->orderBy('id')->get() as $t){$row=[];foreach(['id','account_id','type','amount','narration'] as $k)$row[$k]=(string)$t->$k;$row['offset_accounts']=$t->fromAccounts()->pluck('chart_accounts.id')->sort()->values()->all();$lines[]=$row;}
        // Do not include bank account numbers or credentials. The cheque detail affects document approval.
        $doc=$v->document;$bank=[];foreach(['bank_name','bank_branch','cheque_no','cheque_date'] as $k)$bank[$k]=(string)optional($doc)->$k;
        return ['expense_id'=>(int)$d->id,'showroom_id'=>(int)$d->showroom_id,'voucher'=>$header,'transactions'=>$lines,'payment_document'=>$bank];
    }
}
