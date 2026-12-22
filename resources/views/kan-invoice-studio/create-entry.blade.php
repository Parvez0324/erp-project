{{-- Admin-only enhanced draft editor entry; original control stays in place. --}}
@if(\Illuminate\Support\Facades\Route::has('kan.invoice.studio.new') && class_exists(\App\Http\Controllers\KanInvoiceStudioController::class) && \App\Http\Controllers\KanInvoiceStudioController::canReview())
    @if(empty($kanStudioFallback))
    <style>
        [data-kan-invoice-legacy="true"] { background:#fff !important;color:#344766 !important;border:1px solid #d9e2ef !important;box-shadow:none !important; }
        .kan-studio-create-entry:hover { color:#fff !important;background:#1850c6 !important; }
    </style>
    @endif
    <a href="{{ route('kan.invoice.studio.new') }}" data-kan-full-page="true" onclick="event.stopPropagation();" class="kan-studio-create-entry"
       style="display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;border-radius:7px;background:#215fe8;color:white;font-size:13px;font-weight:650;text-decoration:none;box-shadow:0 2px 5px #1c5be024;white-space:nowrap;margin:4px 6px;"
       title="Open the selected invoice template in the draft workspace">
       <i class="bi bi-plus-lg" aria-hidden="true"></i> {{ !empty($kanStudioFallback) ? 'Create Invoice (Template)' : 'Create Invoice' }} <i class="bi bi-chevron-right" aria-hidden="true"></i>
    </a>
@endif
