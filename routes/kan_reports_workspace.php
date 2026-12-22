<?php

use Illuminate\Support\Facades\Route;

// Separate, authenticated sample-view routes; existing financial reports stay untouched.
Route::middleware(['auth'])
    ->prefix('reports/workspace')
    ->name('kan.reports.workspace.')
    ->group(function () {
        Route::get('/{family}/{view?}', '\App\Http\Controllers\Reports\KanReportsWorkspaceController@show')
            ->where('family', 'balance-sheet|cash-flow|operational')
            ->where('view', 'overview|department|cost-center|project|trend')
            ->name('show');
    });
