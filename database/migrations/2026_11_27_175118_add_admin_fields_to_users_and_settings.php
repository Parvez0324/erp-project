<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdminFieldsToUsersAndSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 50)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'designation')) {
                $table->string('designation', 100)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department', 100)->nullable()->after('designation');
            }
        });

        Schema::table('general_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('general_settings', 'invoice_logo')) {
                $table->string('invoice_logo', 255)->nullable()->after('logo');
            }
            if (!Schema::hasColumn('general_settings', 'signature_image')) {
                $table->string('signature_image', 255)->nullable()->after('invoice_logo');
            }
            if (!Schema::hasColumn('general_settings', 'stamp_image')) {
                $table->string('stamp_image', 255)->nullable()->after('signature_image');
            }
            if (!Schema::hasColumn('general_settings', 'gstin')) {
                $table->string('gstin', 50)->nullable()->after('vat_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('users', 'designation')) {
                $table->dropColumn('designation');
            }
            if (Schema::hasColumn('users', 'department')) {
                $table->dropColumn('department');
            }
        });

        Schema::table('general_settings', function (Blueprint $table) {
            if (Schema::hasColumn('general_settings', 'invoice_logo')) {
                $table->dropColumn('invoice_logo');
            }
            if (Schema::hasColumn('general_settings', 'signature_image')) {
                $table->dropColumn('signature_image');
            }
            if (Schema::hasColumn('general_settings', 'stamp_image')) {
                $table->dropColumn('stamp_image');
            }
            if (Schema::hasColumn('general_settings', 'gstin')) {
                $table->dropColumn('gstin');
            }
        });
    }
}
