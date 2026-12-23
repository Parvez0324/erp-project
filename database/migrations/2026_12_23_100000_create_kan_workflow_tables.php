<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateKanWorkflowTables extends Migration
{
    public function up()
    {
        Schema::create('kan_workflow_policies', function(Blueprint $t) {
            $t->string('module',40)->primary(); $t->boolean('enabled')->default(false);
            $t->unsignedInteger('version')->default(1); $t->boolean('allow_self')->default(false);
            $t->longText('rules'); $t->unsignedBigInteger('updated_by')->nullable(); $t->timestamps();
        });
        Schema::create('kan_workflow_requests', function(Blueprint $t) {
            $t->bigIncrements('id'); $t->string('module',40); $t->unsignedBigInteger('document_id');
            $t->string('reference',160); $t->unsignedInteger('revision');
            $t->unsignedInteger('policy_version'); $t->string('rule_name',100); $t->boolean('allow_self');
            $t->unsignedBigInteger('maker_id'); $t->unsignedBigInteger('submitted_by');
            $t->string('status',20); $t->unsignedInteger('current_level');
            $t->string('fingerprint',64); $t->longText('encrypted_snapshot');
            $t->timestamps(); $t->unique(['module','document_id','revision'],'kan_wf_doc_revision');
            $t->index(['submitted_by','status']);
        });
        Schema::create('kan_workflow_steps', function(Blueprint $t) {
            $t->bigIncrements('id'); $t->unsignedBigInteger('request_id'); $t->unsignedInteger('level');
            $t->unsignedBigInteger('approver_id'); $t->string('status',20);
            $t->string('remark',500)->nullable(); $t->timestamp('decided_at')->nullable();
            $t->unique(['request_id','level']); $t->index(['approver_id','status']);
        });
        Schema::create('kan_workflow_events', function(Blueprint $t) {
            $t->bigIncrements('id'); $t->string('module',40);
            $t->unsignedBigInteger('request_id')->nullable()->index();
            $t->unsignedBigInteger('actor_id')->nullable(); $t->string('action',40);
            $t->text('message'); $t->timestamp('created_at');
        });
        Schema::create('kan_workflow_policy_versions', function(Blueprint $t) {
            $t->bigIncrements('id'); $t->string('module',40); $t->unsignedInteger('version');
            $t->boolean('enabled'); $t->boolean('allow_self'); $t->longText('rules');
            $t->unsignedBigInteger('actor_id'); $t->timestamp('created_at');
            $t->unique(['module','version']);
        });
        foreach (['sales_invoices','purchase_orders','expenses','purchase_bills','vendor_payments','sales_orders','credit_notes','debit_notes','journal_entries','budgets','stock_adjustments','stock_transfers'] as $key) {
            \Illuminate\Support\Facades\DB::table('kan_workflow_policies')->insert([
                'module'=>$key,'enabled'=>false,'version'=>1,'allow_self'=>false,'rules'=>'[]','created_at'=>now(),'updated_at'=>now()
            ]);
        }
    }
    public function down() { throw new \RuntimeException('Retain approval and policy audit history. Restore a reviewed backup if necessary.'); }
}
