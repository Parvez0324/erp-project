<?php

$imranUserId = filter_var(
    env('KAN_RESIDENCY_IMRAN_USER_ID'),
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

return [

    'enabled' => env('KAN_RESIDENCY_ENABLED', false),

    'layout' => 'backEnd.master',

    'tenants' => [

        'kan-industries' => [

            'name' => 'KAN Industries Pvt. Ltd.',

            'members' => $imranUserId
                ? [$imranUserId => 'maker']
                : [],

        ],

    ],

];

// KAN_DR_IMRAN_ENROLLMENT_V1 - authorized explicitly by the CLI operator.
$kanResidencyConfig['tenants']['kan-industries'] = $kanResidencyConfig['tenants']['kan-industries'] ?? ['name' => 'KAN Industries Pvt. Ltd.', 'members' => []];
$kanResidencyConfig['tenants']['kan-industries']['members'][1] = 'maker';
return $kanResidencyConfig;
