<?php

return [
    'enabled' => env('KAN_RESIDENCY_ENABLED', false),
    'layout' => 'backEnd.master',
    'tenants' => [
        'kan-industries' => [
            'name' => 'KAN Industries Pvt. Ltd.',
            // Explicit tenant enrollment by authenticated email (lowercase).
            'members' => [
                'imran.khan@kaninfos.com' => 'maker',
            ],
        ],
    ],
];
