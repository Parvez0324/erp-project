<?php

$kanResidencyConfig = [

    'enabled' => env('KAN_RESIDENCY_ENABLED', false),

    'layout' => 'backEnd.master',

    'tenants' => [
        'kan-industries' => [
            'name' => 'KAN Industries Pvt. Ltd.',

            'members' => [
                'imran.khan@kaninfos.com' => 'maker',
            ],
        ],
    ],

];

// KAN_DR_IMRAN_ENROLLMENT_V1 - authorized explicitly by the CLI operator.
$kanResidencyConfig['tenants']['kan-industries'] = $kanResidencyConfig['tenants']['kan-industries'] ?? ['name' => 'KAN Industries Pvt. Ltd.', 'members' => []];
$kanResidencyConfig['tenants']['kan-industries']['members'][1] = 'maker';
return $kanResidencyConfig;
