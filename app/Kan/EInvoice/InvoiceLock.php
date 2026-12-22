<?php
namespace App\Kan\EInvoice;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Sale\Entities\Sale;
use Modules\Purchase\Entities\ProductItemDetail;

class InvoiceLock
{
    // Existing ERP repository methods run in transactions (observed SaleController).
    // Known write paths lock the same sale row as Registry before modifying financial records.
    public static function sale($id,$financial=true)
    {
        if (!Schema::hasTable('kan_einvoice_documents')) return;
        if (DB::transactionLevel()<1) throw new \RuntimeException('Invoice mutation must run inside an ERP transaction.');
        Sale::query()->whereKey($id)->lockForUpdate()->firstOrFail();
        $locked=DB::table('kan_einvoice_documents')->where('sale_id',$id)->where('mode','production')
            ->whereNotIn('status',['prepared'])->exists();
        if ($locked) throw new \RuntimeException('E-invoice submission attempted: finance must reconcile and use a compliant correction workflow.');
        // KAN_EWAY_PRODUCTION_GUARD_V1: preserve financial source after an external production attempt.
        if (Schema::hasTable('kan_eway_documents') && DB::table('kan_eway_documents')->where('sale_id',$id)->where('mode','production')->where('status','!=','prepared')->exists())
            throw new \RuntimeException('e-Way Bill operation attempted: finance must reconcile and use a compliant correction workflow.');
        if ($financial) Approval::invalidateForChange($id,auth()->id());
    }
    public static function item($id)
    {
        $line=ProductItemDetail::find($id);
        if ($line && $line->itemable_type===Sale::class) self::sale($line->itemable_id);
    }
}
