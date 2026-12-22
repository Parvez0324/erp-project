@extends('backEnd.master')

@section('mainContent')
<link rel="stylesheet" href="{{ asset($studioAssets . 'v4-1/studio.css') }}?v=4.0.1">
<div id="kan-invoice-studio"
     data-mode="laravel"
     data-page="{{ $studioPage }}"
     data-fresh="{{ $studioFresh ? '1' : '0' }}"
     data-create-url="{{ $studioCreateUrl }}"
     data-resume-url="{{ $studioResumeUrl }}"
     data-settings-url="{{ route('kan.invoice.settings.templates') }}"
     data-user="{{ $studioUser }}"
     data-profiles="{{ json_encode($studioProfiles) }}"
     data-integration-status="{{ $studioIntegrationStatus }}"
     data-integration-url="{{ $studioIntegrationUrl }}"
     data-invoice-url="{{ $studioInvoiceUrl }}">
    <p>Loading Sales Invoice Studio…</p>
    <noscript>JavaScript is required to review the invoice workspace.</noscript>
</div>
<script defer src="{{ asset($studioAssets . 'v4-1/engine.js') }}?v=4.0.1"></script>
<script defer src="{{ asset($studioAssets . 'v4-1/studio.js') }}?v=4.0.1"></script>
@endsection
