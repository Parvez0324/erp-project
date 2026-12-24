<?php
return [
    // Existing e-Invoice policy and user roles are database-wide. Do not use on a shared tenant database.
    'single_company_database' => env('KAN_WORKFLOW_SINGLE_COMPANY_DATABASE', false),
    // Register reviewed server-side adapters ONLY after every write/post/send/payment path is wired.
    'native_currency' => env('KAN_WORKFLOW_NATIVE_CURRENCY'),
    'adapters' => [
        'purchase_orders' => \App\Kan\Workflow\PurchaseOrderAdapter::class, 'expenses' => \App\Kan\Workflow\ExpenseAdapter::class, 'purchase_bills' => null,
        'vendor_payments' => null, 'sales_orders' => null, 'credit_notes' => null,
        'debit_notes' => null, 'journal_entries' => null, 'budgets' => null,
        'stock_adjustments' => null, 'stock_transfers' => null,
    ],
];
