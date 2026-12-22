<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKanFinanceV1Tables extends Migration
{
    public function up()
    {
        Schema::create('kf_books', function (Blueprint $t) {
            $t->string('company',64)->primary(); $t->char('currency',3); $t->timestamps();
        });
        Schema::create('kf_accounts', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->string('company',64); $t->string('code',32); $t->string('name',120);
            $t->string('type',16); $t->string('classification',32); $t->unsignedBigInteger('parent_id')->nullable();
            $t->boolean('posting')->default(true); $t->boolean('active')->default(true);
            $t->string('role',24)->nullable(); $t->timestamps();
            $t->unique(['company','code']); $t->unique(['company','role']); $t->index(['company','type','active']);
            $t->foreign('company')->references('company')->on('kf_books');
            $t->foreign('parent_id')->references('id')->on('kf_accounts');
        });
        Schema::create('kf_periods', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->string('company',64); $t->string('period',7);
            $t->boolean('closed')->default(false); $t->timestamps(); $t->unique(['company','period']);
            $t->foreign('company')->references('company')->on('kf_books');
        });
        Schema::create('kf_journals', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->string('company',64); $t->string('branch',64); $t->string('cost_center',64)->nullable();
            $t->date('entry_date'); $t->string('kind',24); $t->string('status',16);
            $t->string('reference',100); $t->string('memo',255); $t->string('source_key',160)->nullable();
            $t->unsignedBigInteger('reversal_of')->nullable(); $t->unsignedBigInteger('created_by'); $t->unsignedBigInteger('posted_by')->nullable();
            $t->timestamp('posted_at')->nullable(); $t->timestamps();
            $t->unique(['company','source_key']); $t->unique(['company','reversal_of']);
            $t->index(['company','status','entry_date']); $t->index(['company','branch','entry_date']);
            $t->foreign('company')->references('company')->on('kf_books');
            $t->foreign('reversal_of')->references('id')->on('kf_journals');
        });
        Schema::create('kf_lines', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->unsignedBigInteger('journal_id'); $t->unsignedBigInteger('account_id');
            $t->bigInteger('debit')->default(0); $t->bigInteger('credit')->default(0); $t->string('memo',255)->nullable();
            $t->foreign('journal_id')->references('id')->on('kf_journals'); $t->foreign('account_id')->references('id')->on('kf_accounts');
            $t->index(['account_id','journal_id']);
        });
        Schema::create('kf_documents', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->string('company',64); $t->string('branch',64); $t->string('cost_center',64)->nullable();
            $t->string('direction',2); $t->string('number',80); $t->string('party',150); $t->string('external_ref',100)->nullable();
            $t->date('document_date'); $t->date('due_date'); $t->boolean('opening_item')->default(false); $t->bigInteger('amount'); $t->bigInteger('tax')->default(0);
            $t->unsignedBigInteger('journal_id'); $t->timestamps();
            $t->unique(['company','direction','branch','number']); $t->unique('journal_id'); $t->index(['company','direction','due_date']);
            $t->foreign('company')->references('company')->on('kf_books'); $t->foreign('journal_id')->references('id')->on('kf_journals');
        });
        Schema::create('kf_settlements', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->string('company',64); $t->unsignedBigInteger('document_id'); $t->unsignedBigInteger('journal_id');
            $t->date('payment_date'); $t->bigInteger('amount'); $t->string('reference',100); $t->timestamps();
            $t->unique('journal_id'); $t->unique(['company','document_id','reference']); $t->index(['document_id','payment_date']);
            $t->foreign('document_id')->references('id')->on('kf_documents'); $t->foreign('journal_id')->references('id')->on('kf_journals');
        });
        Schema::create('kf_audit', function (Blueprint $t) {
            $t->bigIncrements('id'); $t->string('company',64); $t->unsignedBigInteger('actor');
            $t->string('action',40); $t->string('entity',40); $t->unsignedBigInteger('entity_id')->nullable();
            $t->text('metadata')->nullable(); $t->timestamp('created_at'); $t->index(['company','created_at']);
        });
    }
    public function down()
    {
        foreach (['kf_audit','kf_settlements','kf_documents','kf_lines','kf_journals','kf_periods','kf_accounts','kf_books'] as $table) {
            Schema::dropIfExists($table);
        }
    }
}
