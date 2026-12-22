<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKanEinvoiceDocuments extends Migration
{
    public function up()
    {
        Schema::create('kan_einvoice_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('sale_id');
            $table->string('mode', 16);
            $table->string('country', 2);
            $table->string('location_key', 80);
            $table->string('document_key', 64);
            $table->string('fingerprint', 64);
            $table->uuid('request_id')->unique();
            $table->string('status', 24);
            $table->unsignedBigInteger('actor_id');
            $table->longText('encrypted_payload');
            $table->longText('encrypted_result')->nullable();
            $table->string('provider_reference', 190)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->unique(['sale_id','mode']);
            $table->unique(['document_key','mode']);
            $table->index(['country','status']);
        });
        Schema::create('kan_einvoice_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('document_id')->index();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action', 32);
            $table->string('status', 24);
            $table->string('message', 250);
            $table->longText('encrypted_evidence')->nullable();
            $table->timestamp('created_at');
        });
    }
    public function down()
    {
        // Deliberately refuse to erase compliance history via rollback.
        throw new \RuntimeException('Retain/export e-invoice records before an approved manual removal.');
    }
}
