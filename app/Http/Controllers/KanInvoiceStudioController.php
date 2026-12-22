<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;

class KanInvoiceStudioController extends Controller
{
    public static function canReview()
    {
        $user = auth()->user();
        return class_exists(\App\Kan\EInvoice\Access::class)
            ? \App\Kan\EInvoice\Access::admin($user)
            : ($user && (bool) $user->is_active && optional($user->role)->type === 'system_user');
    }

    public function show() { return $this->workspace('invoice', false); }
    public function create() { return $this->workspace('invoice', true); }
    public function templates() { return $this->workspace('templates', true); }
    public function integration() { return $this->workspace('integration', true); }

    private function workspace($page, $fresh)
    {
        abort_unless(self::canReview(), 403);
        $user = auth()->user();

        $profiles = [];
        $integrationStatus = 'unavailable';
        $fields = ['location_key', 'country', 'enabled', 'start_date', 'connection_status', 'tested_mode'];

        // SELECT only non-secret configuration metadata. Never access encrypted_profile,
        // tokens, connection fingerprints or provider credentials in this view.
        if (Schema::hasTable('kan_einvoice_profiles') && Schema::hasColumns('kan_einvoice_profiles', $fields)) {
            $rows = DB::table('kan_einvoice_profiles')->select($fields)
                ->whereIn('country', ['IN', 'AE'])->orderBy('location_key')->get();
            foreach ($rows as $row) {
                $profiles[] = [
                    'key' => (string) $row->location_key,
                    'label' => (string) $row->location_key . ' · ' . ($row->country === 'IN' ? 'India' : 'UAE'),
                    'country' => (string) $row->country,
                    'enabled' => (bool) $row->enabled,
                    'startDate' => $row->start_date ? substr((string) $row->start_date, 0, 10) : '',
                    'connection' => (string) $row->connection_status . ($row->tested_mode ? ' (' . $row->tested_mode . ')' : ''),
                ];
            }
            $integrationStatus = 'read_only';
        }

        $documentRoot = request()->server('DOCUMENT_ROOT');
        $publicRoot = $documentRoot && realpath($documentRoot) === realpath(public_path());

        return view('kan-invoice-studio.index', [
            'studioPage' => $page,
            'studioFresh' => $fresh,
            'studioCreateUrl' => route('kan.invoice.studio.new'),
            'studioResumeUrl' => route('kan.invoice.studio'),
            'studioProfiles' => $profiles,
            'studioIntegrationStatus' => $integrationStatus,
            'studioUser' => (string) $user->id,
            'studioIntegrationUrl' => Route::has('kan.einvoice.settings') ? route('kan.einvoice.settings') : '',
            'studioInvoiceUrl' => url('sale/invoices'),
            'studioAssets' => $publicRoot ? 'kan-invoice-studio/' : 'public/kan-invoice-studio/',
        ]);
    }
}
