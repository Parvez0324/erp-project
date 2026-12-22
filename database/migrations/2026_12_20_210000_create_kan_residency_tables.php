<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateKanResidencyTables extends Migration {
 public function up(){
  Schema::create('kan_dr_profiles',function(Blueprint $t){$t->bigIncrements('id');$t->string('tenant',64);$t->string('name',100);$t->string('provider',32);$t->string('location',100);$t->string('reference',120);$t->unsignedBigInteger('created_by');$t->timestamps();$t->index(['tenant','id']);});
  Schema::create('kan_dr_policies',function(Blueprint $t){$t->bigIncrements('id');$t->string('tenant',64);$t->unsignedBigInteger('profile_id');$t->string('dataset',50);$t->string('mode',32);$t->string('frequency',24);$t->unsignedInteger('retention_days');$t->string('status',24);$t->unsignedBigInteger('created_by');$t->unsignedBigInteger('reviewed_by')->nullable();$t->timestamps();$t->index(['tenant','status']);});
  Schema::create('kan_dr_events',function(Blueprint $t){$t->bigIncrements('id');$t->string('tenant',64);$t->unsignedBigInteger('actor');$t->string('event',40);$t->unsignedBigInteger('subject');$t->string('detail',255);$t->timestamps();$t->index(['tenant','id']);});
  Schema::create('kan_dr_receipts',function(Blueprint $t){$t->bigIncrements('id');$t->string('tenant',64);$t->unsignedBigInteger('policy_id');$t->string('run_id',36);$t->string('sha256',64);$t->unsignedBigInteger('bytes');$t->string('status',24);$t->unsignedBigInteger('recorded_by');$t->timestamps();$t->unique(['tenant','run_id']);$t->index(['tenant','policy_id']);});
 }
 public function down(){foreach(['kan_dr_receipts','kan_dr_events','kan_dr_policies','kan_dr_profiles'] as $table)Schema::dropIfExists($table);}
}
