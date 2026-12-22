<?php
return [
    // local = simulate without network; sandbox / production require a real custom bridge.
    'mode' => env('KAN_EINVOICE_MODE', 'local'),
    'production_enabled' => env('KAN_EINVOICE_PRODUCTION_ENABLED', false),
    'production_reviewed' => env('KAN_EINVOICE_PRODUCTION_REVIEWED', false),
    // Each location belongs to exactly one legal taxpayer and jurisdiction. Explicitly configure
    // location keys after reviewing the existing Sale.saleable_type + saleable_id.
    'profiles' => [
        // 'showroom:1' => [
        //   'country'=>'IN','currency'=>'INR','name'=>'Registered legal name',
        //   'tax_id'=>'YOUR_GSTIN','address'=>'Registered address','city'=>'Mumbai',
        //   'state_code'=>'27','postal_code'=>'400001',
        //   'mandatory_confirmed'=>false,'aato_10crore_or_more'=>null,
        //   'bridge_url'=>env('KAN_EINVOICE_IN_BRIDGE_URL'),
        //   'bridge_token'=>env('KAN_EINVOICE_IN_BRIDGE_TOKEN'),
        // ],
        // 'warehouse:2' => [
        //   'country'=>'AE','currency'=>'AED','name'=>'Registered legal name',
        //   'tax_id'=>'YOUR_15_DIGIT_TRN','address'=>'Registered address','city'=>'Dubai',
        //   'emirate'=>'Dubai','endpoint_id'=>'YOUR_PEPPOL_ENDPOINT','endpoint_scheme'=>'0235',
        //   'mandatory_confirmed'=>false,
        //   'bridge_url'=>env('KAN_EINVOICE_AE_BRIDGE_URL'),
        //   'bridge_token'=>env('KAN_EINVOICE_AE_BRIDGE_TOKEN'),
        // ],
    ],
];
