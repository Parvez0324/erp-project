<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;

class KanReportsWorkspaceController extends Controller
{
    private const FAMILIES = ['balance-sheet', 'cash-flow', 'operational'];
    private const VIEWS = ['overview', 'department', 'cost-center', 'project', 'trend'];

    public function show(string $family, string $view = 'overview')
    {
        abort_unless(in_array($family, self::FAMILIES, true) && in_array($view, self::VIEWS, true), 404);

        // These reports display static, clearly marked sample data only. No ledger
        // or tenant data is queried, and there are no write endpoints.
        $documentRoot = request()->server('DOCUMENT_ROOT');
        $publicRoot = $documentRoot && realpath($documentRoot) === realpath(public_path());

        return view('kan-reports-workspace.index', [
            'family' => $family,
            'view' => $view,
            'kanReportsAssets' => $publicRoot ? 'kan-reports-workspace/' : 'public/kan-reports-workspace/',
        ]);
    }
}
