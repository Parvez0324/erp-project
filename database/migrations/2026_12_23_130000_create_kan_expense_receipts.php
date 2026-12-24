<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateKanExpenseReceipts extends Migration {
    public function up(){
        Schema::create('kan_expense_receipts',function(Blueprint $t){
            $t->bigIncrements('id');$t->unsignedBigInteger('showroom_id');$t->unsignedBigInteger('created_by');$t->unsignedBigInteger('reviewed_by')->nullable();
            $t->string('filename',180)->nullable();$t->string('mime',40)->nullable();$t->string('path',255)->nullable();
            $t->char('file_hash',64)->nullable();$t->char('bill_key',64)->nullable();
            $t->string('state',25)->default('review');$t->string('source',32)->default('manual');$t->text('extracted')->nullable();$t->text('warnings')->nullable();
            $t->string('vendor',180)->nullable();$t->string('reference',100)->nullable();$t->date('bill_date')->nullable();$t->date('due_date')->nullable();
            $t->string('tax_id',30)->nullable();$t->string('currency',3)->nullable();$t->decimal('net',16,2)->nullable();$t->decimal('tax',16,2)->nullable();$t->decimal('amount',16,2)->nullable();
            $t->unsignedBigInteger('account_id')->nullable();$t->string('description',220)->nullable();$t->boolean('billable')->default(false);
            $t->unsignedBigInteger('expense_id')->nullable()->unique();$t->dateTime('reviewed_at')->nullable();$t->timestamps();
            $t->unique(['showroom_id','file_hash'],'ker_file_unique');$t->unique(['showroom_id','bill_key'],'ker_bill_unique');$t->index(['showroom_id','state','bill_date'],'ker_lookup');
        });
    }
    public function down(){Schema::dropIfExists('kan_expense_receipts');}
}
