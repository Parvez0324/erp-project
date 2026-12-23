<?php
namespace App\Kan\Workflow;
use App\Kan\EInvoice\{Access,Profiles};
use Modules\Purchase\Entities\PurchaseOrder;
use Modules\Inventory\Entities\{ShowRoom,WareHouse};
final class PurchaseOrderAdapter implements DocumentAdapter
{
    public function load(int $id,bool $lock){$q=PurchaseOrder::whereKey($id);if($lock)$q->lockForUpdate();return $q->firstOrFail();}
    public function canSubmit($d,$u): bool {return Access::active($u)&&(int)$d->status===0&&(Access::admin($u)||((int)$d->created_by===(int)$u->id&&$d->purchasable_type===ShowRoom::class&&(int)$d->purchasable_id===(int)session('showroom_id')));}
    public function makerId($d): int{return (int)$d->created_by;}
    public function reference($d): string{return (string)$d->invoice_no;}
    public function currency($d): ?string {
        $type=$d->purchasable_type===ShowRoom::class?'showroom':($d->purchasable_type===WareHouse::class?'warehouse':null);
        $p=$type?Profiles::get($type.':'.$d->purchasable_id):null;
        return $p['currency']??config('kan_workflow.native_currency');
    }
    public function amount($d): ?string{
        try {
            $payable=RuleSet::minor((string)$d->payable_amount);
            $gross=0;$count=0;
            foreach($d->items()->orderBy('id')->get() as $item){
                $qty=(int)$item->quantity;$price=RuleSet::minor((string)$item->price);
                if($qty<1||($price>0&&$qty>intdiv(99999999999999,$price)))Policy::fail('Invalid purchase quantity or line value.');
                $line=$qty*$price;
                if(abs($line-RuleSet::minor((string)$item->sub_total))>1)Policy::fail('Purchase line values do not match quantity and rate.');
                $gross+=$line;$count++;
                if($gross>99999999999999)Policy::fail('Purchase exceeds supported approval amount.');
            }
            if(!$count||abs($gross-RuleSet::minor((string)$d->amount))>1)Policy::fail('Purchase subtotal does not match saved line items. Correct the source document.');
            // Conservative approval exposure, never lower than stored gross before discount.
            $gross+=RuleSet::minor((string)$d->shipping_charge)+RuleSet::minor((string)$d->other_charge);
            $value=max($payable,$gross);
            if($value>99999999999999)Policy::fail('Purchase exceeds supported approval amount.');
            return RuleSet::decimal($value);
        } catch(\InvalidArgumentException $e){Policy::fail($e->getMessage());}
    }
    public function snapshot($d): array{
        $header=[];foreach(['id','created_by','invoice_no','supplier_id','purchasable_type','purchasable_id','date','ref_no','lc_no','cnf_id','amount','total_quantity','total_discount','discount_amount','discount_type','total_vat','tax_id','shipping_charge','other_charge','payable_amount','shipping_address','notes'] as $k)$header[$k]=(string)$d->$k;
        $header['documents']=$d->documents;$header['payment_method']=$d->payment_method;
        $party=[];foreach(['id','name','business_name','tax_number','country_id','state','city','address','email'] as $k)$party[$k]=(string)optional($d->supplier)->$k;
        $items=[];foreach($d->items()->orderBy('id')->get() as $item){$row=[];foreach(['id','product_sku_id','productable_id','productable_type','quantity','price','selling_price','tax','discount','sub_total'] as $k)$row[$k]=(string)$item->$k;$items[]=$row;}
        return ['order'=>$header,'supplier'=>$party,'items'=>$items];
    }
}
