<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateExpenseAccountsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('expense_accounts')) {
            Schema::create('expense_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        $defaults = [
            'Office Supplies',
            'Advertising And Marketing',
            'Bank Fees and Charges',
            'Credit Card Charges',
            'Travel Expense',
            'Telephone Expense',
            'Automobile Expense',
            'IT and Internet Expenses',
            'Rent Expense',
            'Janitorial Expense',
            'Postage',
            'Bad Debt',
            'Printing and Stationery',
            'Salaries and Employee Wages',
            'Meals and Entertainment',
            'Depreciation Expense',
            'Consultant Expense',
            'Repairs and Maintenance',
            'Other Expenses',
            'Lodging',
            'Raw Materials And Consumables',
            'Merchandise',
            'Transportation Expense',
            'Depreciation And Amortisation',
            'Contract Assets',
            'Mobile Expenses',
            'Go Digit Insurance',
        ];

        $now = now();
        foreach ($defaults as $name) {
            DB::table('expense_accounts')->updateOrInsert(
                ['name' => $name],
                ['is_active' => 1, 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }

    public function down()
    {
        Schema::dropIfExists('expense_accounts');
    }
}
