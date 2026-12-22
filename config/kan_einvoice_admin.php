<?php
return [
    // Exact server-managed, trusted HTTPS bridge endpoints (not a raw government URL).
    // Keeping URLs out of user-input prevents posting secrets to arbitrary hosts.
    'bridge_urls'=>[
        'IN'=>['sandbox'=>env('KAN_EINVOICE_IN_SANDBOX_URL'),'production'=>env('KAN_EINVOICE_IN_PRODUCTION_URL')],
        'AE'=>['sandbox'=>env('KAN_EINVOICE_AE_SANDBOX_URL'),'production'=>env('KAN_EINVOICE_AE_PRODUCTION_URL')],
    ],
];
