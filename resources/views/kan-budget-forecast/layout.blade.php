{{-- Native KAN ERP layout: do not render a second sidebar or header. --}}
@extends('backEnd.master')

@php
    // XAMPP may expose the Laravel project directory; artisan serve exposes public/.
    $kanBfDocRoot = request()->server('DOCUMENT_ROOT');
    $kanBfDirectPublic = $kanBfDocRoot && realpath($kanBfDocRoot) === realpath(public_path());
    $kanBfAssetPrefix = $kanBfDirectPublic ? 'kan-budget-forecast/' : 'public/kan-budget-forecast/';
@endphp

@push('css')
<link rel="stylesheet" href="{{ asset($kanBfAssetPrefix . 'integrated.css') }}?v=2.0.1">
@endpush

@section('mainContent')
<div id="kan-bf-module" data-mode="laravel">
    @yield('content')
    @include('kan-budget-forecast.partials.dialog')
</div>
<script defer src="{{ asset($kanBfAssetPrefix . 'integrated.js') }}?v=2.0.1"></script>
@endsection
