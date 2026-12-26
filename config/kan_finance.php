<?php
// Explicit UAT enrollment, authorized by command-line administrator.
return [
    'enabled' => env('KAN_FINANCE_ENABLED', true),
    'layout' => 'backEnd.master',
    'maker_checker' => true,
    'companies' => array (
  'kan-industries' => 
  array (
    'name' => 'KAN Industries Pvt. Ltd.',
    'currency' => 'INR',
    'branches' => 
    array (
      'mumbai' => 'Mumbai',
    ),
    'cost_centers' => 
    array (
      'finance' => 'Finance',
    ),
  ),
),
    'memberships' => array (
  1 => array (
    'kan-industries' => 'admin',
  ),
  2 => array (
    'kan-industries' => 'admin',
  ),
  4 => array (
    'kan-industries' => 'admin',
  ),
),
];
