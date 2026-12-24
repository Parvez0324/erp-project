<?php
return [
    // Opt in only for an isolated single-company database, not a shared multi-tenant DB.
    'enabled' => (bool)env('KAN_EXPENSES_ENABLED',false),
    'currency' => strtoupper((string)env('KAN_EXPENSES_CURRENCY','INR')),
    // Map authorized non-admin ERP user IDs to allowed showroom IDs, e.g. {"12":[1,2],"19":[1]}.
    'memberships' => json_decode((string)env('KAN_EXPENSES_MEMBERSHIPS','{}'),true) ?: [],
    'tesseract' => env('KAN_EXPENSES_TESSERACT','tesseract'),
    'pdftotext' => env('KAN_EXPENSES_PDFTOTEXT','pdftotext'),
    'pdftoppm' => env('KAN_EXPENSES_PDFTOPPM','pdftoppm'),
    'language' => env('KAN_EXPENSES_OCR_LANG','eng'),
    // Cloud text processing requires administrator opt-in AND per-upload consent.
    'ai_enabled' => (bool)env('KAN_EXPENSES_AI_ENABLED',false),
    'ai_key' => env('KAN_EXPENSES_OPENAI_KEY'),
    'ai_model' => env('KAN_EXPENSES_AI_MODEL','gpt-4o-mini'),
];
