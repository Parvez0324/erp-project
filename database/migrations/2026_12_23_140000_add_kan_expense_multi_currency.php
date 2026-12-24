<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
class AddKanExpenseMultiCurrency extends Migration {
    public function up(){
        $base=strtoupper((string)config('kan_expenses.currency'));
        if(!in_array($base,\App\Kan\Expenses\Fx::currencies(),true))throw new RuntimeException('Configure the correct KAN_EXPENSES_CURRENCY before migration.');
        // V1 allowed only base-currency reviewed bills. Never silently relabel existing records.
        $invalid=DB::table('kan_expense_receipts')->whereIn('state',['unpaid','recorded'])->where(function($q)use($base){$q->whereNull('currency')->orWhere('currency','<>',$base)->orWhereNull('amount')->orWhereNull('bill_date');})->exists();
        if($invalid)throw new RuntimeException('Existing reviewed receipts do not match the configured base currency. Stop and reconcile the original currency before upgrading.');
        if(!Schema::hasColumn('kan_expense_receipts','base_currency')){
            Schema::table('kan_expense_receipts',function(Blueprint $t){
                $t->string('base_currency',3)->nullable();
                $t->decimal('bill_fx_rate',16,8)->nullable();
                $t->date('bill_fx_date')->nullable();$t->string('bill_fx_source',180)->nullable();
                $t->decimal('base_amount',16,2)->nullable();
                $t->decimal('payment_fx_rate',16,8)->nullable();$t->date('payment_fx_date')->nullable();$t->string('payment_fx_source',180)->nullable();
                $t->decimal('payment_base_amount',16,2)->nullable();$t->date('payment_date')->nullable();
            });
        }
        if(!Schema::hasTable('kan_expense_fx_rates')){
            Schema::create('kan_expense_fx_rates',function(Blueprint $t){
                $t->bigIncrements('id');$t->unsignedBigInteger('showroom_id');$t->string('base_currency',3);$t->string('currency',3);$t->date('rate_date');$t->decimal('rate',16,8);$t->string('source',180);$t->unsignedBigInteger('created_by');$t->timestamps();
                $t->index(['showroom_id','base_currency','currency','rate_date'],'ker_fx_lookup');
            });
        }
        // Retain existing values. V1 historical payment snapshot uses the corresponding base voucher when available.
        DB::table('kan_expense_receipts')->whereIn('state',['unpaid','recorded'])->whereNull('base_currency')->update(['base_currency'=>$base,'bill_fx_rate'=>1,'bill_fx_date'=>DB::raw('bill_date'),'bill_fx_source'=>'Migrated V1 base-currency receipt','base_amount'=>DB::raw('amount')]);
        DB::table('kan_expense_receipts')->where('state','recorded')->whereNull('payment_base_amount')->orderBy('id')->chunkById(100,function($rows)use($base){
            foreach($rows as $r){
                $v=DB::table('expenses as e')->join('vouchers as v','v.id','=','e.voucher_id')->where('e.id',$r->expense_id)->where('e.showroom_id',$r->showroom_id)->select('v.amount','v.date')->first();
                if($v)DB::table('kan_expense_receipts')->where('id',$r->id)->update(['payment_fx_rate'=>1,'payment_fx_date'=>$v->date,'payment_fx_source'=>'Migrated V1 base-currency voucher','payment_base_amount'=>$v->amount,'payment_date'=>$v->date]);
            }
        });
    }
    public function down(){
        // This is intentionally non-destructive. A downgrade would discard booked foreign currency data.
        throw new RuntimeException('Multi-currency migration cannot be automatically rolled back. Restore a verified database backup or arrange a data-preserving downgrade.');
    }
}
