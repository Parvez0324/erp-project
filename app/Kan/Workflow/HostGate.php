<?php
namespace App\Kan\Workflow;
use App\Kan\EInvoice\Access;
use Illuminate\Support\Facades\{DB,Schema};
use Modules\Inventory\Entities\Expense;
use Modules\Purchase\Entities\PurchaseOrder;
use Modules\Purchase\Entities\ProductItemDetail;
final class HostGate
{
    // Fall through only before migration or when disabled with no historic request.
    public static function governed(string $module,?int $id=null): bool {
        if(!Schema::hasTable('kan_workflow_policies'))return false;
        $policy=Policy::get($module,DB::transactionLevel()>0);
        $history=$id===null?false:(Policy::ready()?Engine::latest($module,$id)!==null:true);
        if(!$policy->enabled&&!$history)return false;
        Policy::requireReady();return true;
    }
    public static function purchaseSubmit($order): ?int {
        return self::governed('purchase_orders',(int)$order->id)?Engine::submit('purchase_orders',(int)$order->id,(int)auth()->id()):null;
    }
    public static function purchaseChange(int $id): void {
        if(!self::governed('purchase_orders',$id))return;
        $d=(new PurchaseOrderAdapter)->load($id,true);
        if((int)$d->status===1)Policy::fail('Posted purchases cannot be materially edited through this workflow. Use an authorized correction.');
        if(!(new PurchaseOrderAdapter)->canSubmit($d,auth()->user()))abort(403);
        Engine::beforeChange('purchase_orders',$id);
    }
    public static function purchaseDelete(int $id): void {
        if(!self::governed('purchase_orders',$id))return;
        $d=(new PurchaseOrderAdapter)->load($id,true);if(!(new PurchaseOrderAdapter)->canSubmit($d,auth()->user()))abort(403);
        Engine::beforeDelete('purchase_orders',$id);
    }
    public static function purchasePost(int $id,bool $posting=false): void {
        if(!self::governed('purchase_orders',$id))return;
        if(DB::transactionLevel()<1)throw new \RuntimeException('Purchase processing requires a database transaction.');
        $d=(new PurchaseOrderAdapter)->load($id,true);
        // Existing posted records with no workflow are grandfathered, not silently reposted.
        if($posting&&(!Access::admin()||!request()->isMethod('post')))abort(403,'A system administrator must complete legacy purchase posting after workflow approval.');
        if($posting&&(int)$d->status===1)Policy::fail('This purchase has already been posted.');
        if($posting && (float)$d->total_vat>0 && (!$d->tax_id || (float)$d->total_vat>100))Policy::fail('Existing purchase tax data is inconsistent with the posting model (tax percentage and tax ID required). Correct the source tax mapping before posting.');
        if((int)$d->status===1&&!Engine::latest('purchase_orders',$id))return;
        // Maker/checker identity is established by approval itself; retain original host posting permissions.
        Engine::assertApproved('purchase_orders',$id);
    }
    public static function purchaseFulfill(int $id): void {
        if(!self::governed('purchase_orders',$id))return;
        $d=(new PurchaseOrderAdapter)->load($id,true);
        if((int)$d->status!==1)Policy::fail('Complete workflow approval and legacy purchase posting first.');
        self::purchasePost($id);
    }
    public static function purchaseNotify(int $id): bool {
        if(!self::governed('purchase_orders',$id))return true;
        try{DB::transaction(function()use($id){self::purchaseFulfill($id);});return true;}
        catch(\Illuminate\Validation\ValidationException $e){return false;}
    }
    public static function purchaseItemDelete(int $item): void {
        $line=ProductItemDetail::find($item);
        if($line&&$line->itemable_type===PurchaseOrder::class&&self::governed('purchase_orders',(int)$line->itemable_id))
            Policy::fail('Standalone line deletion is disabled for governed purchase records. Withdraw and use the controlled correction process.');
    }
    public static function expenseCreateData(array $data): array {
        if(self::governed('expenses'))$data['is_approve']=0;
        return $data;
    }
    public static function expenseSubmit($expense): ?int {
        return self::governed('expenses',(int)$expense->id)?Engine::submit('expenses',(int)$expense->id,(int)auth()->id()):null;
    }
    public static function expenseChange(int $id): bool {
        if(!self::governed('expenses',$id))return false;
        $a=new ExpenseAdapter;$d=$a->load($id,true);
        if((int)$d->voucher->is_approve===1)Policy::fail('Posted expenses are locked. Use an approved correcting voucher.');
        abort_unless($a->canSubmit($d,auth()->user()),403);Engine::beforeChange('expenses',$id);return true;
    }
    public static function expenseDelete(int $id): void {
        if(!self::governed('expenses',$id))return;
        $a=new ExpenseAdapter;$d=$a->load($id,true);abort_unless($a->canSubmit($d,auth()->user()),403);Engine::beforeDelete('expenses',$id);
    }
    public static function voucherMutation(int $voucherId): void {
        $e=Expense::where('voucher_id',$voucherId)->first();
        if($e&&self::governed('expenses',(int)$e->id))Policy::fail('Manage this governed voucher through Expenses, not direct accounting edits.');
    }
    public static function voucherApproval(int $voucherId,$status): void {
        $e=Expense::where('voucher_id',$voucherId)->first();
        if(!$e||!self::governed('expenses',(int)$e->id))return;
        abort_unless(Access::admin(),403,'Only a system administrator may post a governed expense voucher.');
        if((int)$status!==1)Policy::fail('Use audited expense correction rather than reversing governed approval.');
        Engine::assertApproved('expenses',(int)$e->id);
    }
    public static function excludeExpenseBulk($query){
        if(!Schema::hasTable('kan_workflow_policies'))return $query;
        // Exclude every governed expense, including completed historical workflow instances if policy disabled.
        $p=Policy::get('expenses',DB::transactionLevel()>0);
        if(!Policy::ready())Policy::fail('Workflow migration incomplete.');
        return $query->whereNotIn('id',function($sub)use($p){
            $sub->select('e.voucher_id')->from('expenses as e')->whereNotNull('e.voucher_id');
            if(!$p->enabled)$sub->whereExists(function($w){$w->select(DB::raw(1))->from('kan_workflow_requests as w')->where('w.module','expenses')->whereColumn('w.document_id','e.id');});
        });
    }
}
