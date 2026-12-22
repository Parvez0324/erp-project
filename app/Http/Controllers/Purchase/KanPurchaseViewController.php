<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;

class KanPurchaseViewController extends Controller
{
    private const PAGES = ['purchase-orders', 'purchase-receipts', 'payments'];

    public function show(string $page = 'purchase-orders')
    {
        abort_unless(in_array($page, self::PAGES, true), 404);
        $docRoot = request()->server('DOCUMENT_ROOT');
        $publicRoot = $docRoot && realpath($docRoot) === realpath(public_path());
        return view('kan-purchase.pages.' . $page, [
            'page' => $page,
            'kanPurAssetPrefix' => $publicRoot ? 'kan-purchase/' : 'public/kan-purchase/',
        ]);
    }
}
