<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateKanInvoiceApprovalsAndIntegrationSettings extends Migration
{
    public function up()
    {
        Schema::create('kan_invoice_policy',function(Blueprint $t){
            $t->unsignedInteger('id')->primary();
            $t->boolean('enabled')->default(false);
            $t->boolean('allow_self')->default(false);
            $t->unsignedInteger('version')->default(1);
            $t->text('levels');
            $t->unsignedBigInteger('updated_by')->nullable();
            $t->timestamps();
        });
        DB::table('kan_invoice_policy')->insert(['id'=>1,'enabled'=>false,'allow_self'=>false,'version'=>1,'levels'=>'[]','created_at'=>now(),'updated_at'=>now()]);
        Schema::create('kan_invoice_approvals',function(Blueprint $t){
            $t->bigIncrements('id');
            $t->unsignedBigInteger('sale_id')->index();
            $t->unsignedInteger('revision');
            $t->unsignedInteger('policy_version');
            $t->boolean('allow_self');
            $t->string('status',20);
            $t->unsignedInteger('current_level')->default(1);
            $t->unsignedBigInteger('submitted_by');
            $t->string('fingerprint',64);
            $t->longText('encrypted_snapshot');
            $t->timestamps();
            $t->unique(['sale_id','revision']);
        });
        Schema::create('kan_invoice_approval_steps',function(Blueprint $t){
            $t->bigIncrements('id');
            $t->unsignedBigInteger('approval_id')->index();
            $t->unsignedInteger('level');
            $t->unsignedBigInteger('approver_id')->index();
            $t->string('status',20);
            $t->string('remark',500)->nullable();
            $t->timestamp('decided_at')->nullable();
            $t->unique(['approval_id','level']);
        });
        Schema::create('kan_invoice_approval_events',function(Blueprint $t){
            $t->bigIncrements('id');
            $t->unsignedBigInteger('approval_id')->nullable()->index();
            $t->unsignedBigInteger('sale_id')->nullable()->index();
            $t->unsignedBigInteger('actor_id')->nullable();
            $t->string('action',32);
            $t->text('message');
            $t->timestamp('created_at');
        });
        Schema::create('kan_einvoice_profiles',function(Blueprint $t){
            $t->string('location_key',80)->primary();
            $t->string('country',2);
            $t->boolean('enabled')->default(false);
            $t->date('start_date')->nullable();
            $t->unsignedInteger('revision')->default(1);
            $t->longText('encrypted_profile');
            $t->string('connection_status',24)->default('not_verified');
            $t->string('tested_mode',16)->nullable();
            $t->string('connection_fingerprint',64)->nullable();
            $t->timestamp('tested_at')->nullable();
            $t->unsignedBigInteger('updated_by');
            $t->timestamps();
        });
        Schema::create('kan_einvoice_config_events',function(Blueprint $t){
            $t->bigIncrements('id');
            $t->string('location_key',80)->index();
            $t->unsignedBigInteger('actor_id');
            $t->string('action',32);
            $t->unsignedInteger('revision');
            $t->timestamp('created_at');
        });
    }
    public function down()
    {
        throw new \RuntimeException('Approval and integration history must be retained; export and review before approved removal.');
    }
}
