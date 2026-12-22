<?php
namespace App\Kan\EInvoice;

use Modules\Sale\Entities\Sale;
use Modules\Product\Entities\ProductSku;
use Modules\Inventory\Entities\ShowRoom;
use Modules\Inventory\Entities\WareHouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleSource
{
    public static function query()
    {
        // Initial release intentionally restricted to system_user role, enforced by controller.
        return Sale::query()->where('type',1)->where('is_approved',1)->where('is_draft',0);
    }
    public static function location(Sale $sale)
    {
        $type = $sale->saleable_type === ShowRoom::class ? 'showroom' :
            ($sale->saleable_type === WareHouse::class ? 'warehouse' : '');
        return $type ? $type.':'.$sale->saleable_id : '';
    }
    public static function profile(Sale $sale,$lock=false)
    {
        $key = self::location($sale);
        return Profiles::get($key,$lock);
    }
    public static function read($id, $lock = false)
    {
        $q=self::query()->whereKey($id);
        if ($lock) $q->lockForUpdate();
        $sale=$q->firstOrFail();
        $sale->load('customer','items.productSku.product','items.productSku.product.unit_type');
        return $sale;
    }
    public static function fail($message)
    {
        throw ValidationException::withMessages(['einvoice'=>$message]);
    }
    public static function canonical(Sale $sale, array $p, array $input)
    {
        if (!$sale->customer_id || (int)$sale->customer_id === 1 || !$sale->customer || !$sale->customer->exists)
            self::fail('A registered business customer is required; walk-in or agent sales are not supported.');
        if (!in_array($p['country'] ?? '', ['IN','AE'], true) ||
            ($p['currency'] ?? '') !== ($p['country']==='IN'?'INR':'AED'))
            self::fail('Assign a valid regional tax profile to this exact invoice location.');
        if ((int)$sale->return_status !== 2 || $sale->items->contains(function($i){return (float)($i->return_amount ?? 0) != 0 || (float)($i->return_quantity ?? 0) != 0;}))
            self::fail('Returned/corrected invoices require a separate credit-note workflow.');
        // Do not assume how aggregate discounts, taxes, freight or other charges were allocated.
        foreach (['total_discount','discount_amount','total_tax','shipping_charge','other_charge'] as $f)
            if (abs((float)$sale->$f) > 0.00001) self::fail('Invoice-level adjustments are not supported in this release: '.$f.'.');
        if (!$sale->date || !$sale->invoice_no) self::fail('Invoice number and date are required.');
        $buyer=$sale->customer;
        $lines=[];
        foreach ($sale->items->sortBy('id') as $i) {
            if ($i->productable_type !== ProductSku::class || !$i->productSku->exists || !$i->productSku->product)
                self::fail('Only normal SKU/service lines are supported; review bundle lines manually.');
            $product=$i->productSku->product;
            $extra=$input['lines'][$i->id] ?? [];
            if (abs((float)$i->discount)>0.00001) self::fail('Discounted lines need the next tax-allocation release.');
            $lines[]=[
                'id'=>(string)$i->id,'name'=>$product->product_name,
                'service'=>strcasecmp((string)$product->product_type,'Service')===0,
                'qty'=>(string)$i->quantity,'price'=>(string)$i->price,'rate'=>(string)$i->tax,
                'stored_total'=>(string)$i->sub_total,
                'hsn_sac'=>$extra['hsn_sac'] ?? '', 'unit'=>$extra['unit'] ?? '',
            ];
        }
        $seller=array_intersect_key($p,array_flip(['country','currency','name','tax_id','address','city','state_code','postal_code','emirate','endpoint_id','endpoint_scheme','tin','vat_status','legal_registration_type','legal_registration_id','registration_authority','passport_country']));
        return [
            'country'=>$p['country'],'currency'=>$p['currency'],'number'=>(string)$sale->invoice_no,
            'date'=>(string)$sale->date,'sale_id'=>(int)$sale->id,
            'location'=>self::location($sale),'seller'=>$seller,
            'buyer'=>['name'=>$buyer->business_name ?: $buyer->name,'tax_id'=>(string)$buyer->tax_number,
              'address'=>(string)$buyer->address,'city'=>(string)$buyer->city,
              'state_code'=>$input['buyer_state_code']??'', 'postal_code'=>$input['buyer_postal_code']??'',
              'emirate'=>$input['buyer_emirate']??'', 'endpoint_id'=>$p['country']==='AE'?($input['buyer_tin']??''):($input['buyer_endpoint_id']??''),
              'endpoint_scheme'=>$p['country']==='AE'?UaeProfile::SCHEME:($input['buyer_endpoint_scheme']??'')]+($p['country']==='AE'?['tin'=>$input['buyer_tin']??'']:[]),
            'place_of_supply'=>$input['place_of_supply']??'',
            'due_date'=>$input['due_date']??'', 'lines'=>$lines,'erp_total'=>(string)$sale->payable_amount,
        ]+($p['country']==='AE'?['payment_means'=>$input['payment_means']??'']:[]);
    }
}
