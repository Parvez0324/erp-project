<?php

ob_start();

define('LARAVEL_START', microtime(true));

// Strip PHP 8.1+ $_FILES['...']['full_path'] so Symfony 5.0 FileBag
// in Laravel 7 handles empty multipart file inputs without TypeError.
if (!empty($_FILES)) {
    $stripFullPath = function (&$arr) use (&$stripFullPath) {
        if (!is_array($arr)) return;
        unset($arr['full_path']);
        foreach ($arr as &$v) {
            if (is_array($v)) $stripFullPath($v);
        }
    };
    $stripFullPath($_FILES);
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
