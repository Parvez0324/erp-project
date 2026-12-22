<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;

class KanInventoryViewController extends Controller
{
    private const PAGES = ['dashboard', 'items', 'stock-management', 'stock-movements', 'stock-adjustments', 'warehouses', 'reports'];
    private const REPORTS = ['stock-summary', 'stock-aging', 'low-stock', 'warehouse-performance', 'movement-analysis'];

    public function show(string $page = 'dashboard')
    {
        abort_unless(in_array($page, self::PAGES, true), 404);
        return $this->renderInventory($page);
    }

    public function report(string $report)
    {
        abort_unless(in_array($report, self::REPORTS, true), 404);
        return $this->renderInventory($report);
    }

    private function renderInventory(string $page)
    {
        $docRoot = request()->server('DOCUMENT_ROOT');
        $publicRoot = $docRoot && realpath($docRoot) === realpath(public_path());
        return view('kan-inventory.pages.' . $page, [
            'page' => $page,
            'kanInvAssetPrefix' => $publicRoot ? 'kan-inventory/' : 'public/kan-inventory/',
        ]);
    }
}
