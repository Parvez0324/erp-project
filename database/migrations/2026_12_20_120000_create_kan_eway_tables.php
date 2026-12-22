<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKanEwayTables extends Migration
{
    public function up()
    {
        Schema::create('kan_eway_profiles',function(Blueprint $t){
            $t->string('location_key',80)->primary();$t->string('gstin',15);
            $t->boolean('enabled')->default(false);$t->unsignedInteger('threshold')->default(50000);
            $t->unsignedInteger('revision')->default(1);$t->longText('encrypted_profile');
            $t->string('connection_status',24)->default('not_verified');$t->string('tested_mode',16)->nullable();
            $t->string('connection_hash',64)->nullable();$t->timestamp('tested_at')->nullable();$t->unsignedBigInteger('updated_by');$t->timestamps();
        });
        Schema::create('kan_eway_documents',function(Blueprint $t){
            $t->bigIncrements('id');$t->unsignedBigInteger('sale_id');$t->string('mode',16);
            $t->string('location_key',80);$t->string('gstin',15);$t->string('document_key',64);
            $t->uuid('request_id')->unique();$t->uuid('operation_id')->nullable();$t->uuid('attempt_id')->nullable();
            $t->string('last_operation',16)->nullable();$t->string('status',24);
            $t->string('ewb_number',12)->nullable();$t->string('reference_number',12)->nullable();
            $t->string('invoice_no',32);$t->date('invoice_date');$t->decimal('invoice_total',13,2);
            $t->string('generated_at_iso',40)->nullable();$t->string('valid_until_iso',40)->nullable();
            $t->string('fingerprint',64);$t->string('provider',100);$t->string('endpoint_hash',64)->nullable();
            $t->longText('encrypted_payload');$t->longText('encrypted_result')->nullable();$t->timestamps();
            $t->unique(['sale_id','mode']);$t->unique(['document_key','mode']);$t->unique(['ewb_number','mode']);$t->index(['mode','status']);
        });
        Schema::create('kan_eway_events',function(Blueprint $t){
            $t->bigIncrements('id');$t->unsignedBigInteger('document_id')->nullable()->index();$t->string('location_key',80)->index();
            $t->unsignedBigInteger('actor_id');$t->string('action',32);$t->string('status',24);$t->string('message',250);
            $t->longText('encrypted_evidence')->nullable();$t->timestamp('created_at');
        });
    }
    public function down(){throw new \RuntimeException('Retain and export e-Way Bill history before any approved manual removal.');}
}
