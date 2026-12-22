<?php
return [
    'mode'=>env('KAN_EWAY_MODE','local'),
    'production_enabled'=>env('KAN_EWAY_PRODUCTION_ENABLED',false),
    'production_reviewed'=>env('KAN_EWAY_PRODUCTION_REVIEWED',false),
    'urls'=>['sandbox'=>env('KAN_EWAY_SANDBOX_URL'),'production'=>env('KAN_EWAY_PRODUCTION_URL')],
];
