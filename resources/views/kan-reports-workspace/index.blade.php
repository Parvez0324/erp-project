@extends('backEnd.master')

@push('css')
<link rel="stylesheet" href="{{ asset($kanReportsAssets . 'reports.css') }}?v=1.0.0">
@endpush

@section('mainContent')
<div id="kan-reports-workspace"
     data-mode="laravel"
     data-family="{{ $family }}"
     data-view="{{ $view }}"
     data-base="{{ url('reports/workspace') }}">
    <p>Loading report view…</p>
    <noscript>Enable JavaScript to view the interactive sample reports.</noscript>
</div>
<script defer src="{{ asset($kanReportsAssets . 'report-data.js') }}?v=1.0.0"></script>
<script defer src="{{ asset($kanReportsAssets . 'icons.js') }}?v=1.0.0"></script>
<script defer src="{{ asset($kanReportsAssets . 'reports.js') }}?v=1.0.1"></script>
@endsection
