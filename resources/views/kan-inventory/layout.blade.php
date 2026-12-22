{{-- Keep the genuine existing KAN ERP company header, sidebar and authenticated shell. --}}
@extends('backEnd.master')

@push('css')
<link rel="stylesheet" href="{{ asset($kanInvAssetPrefix . 'inventory.css') }}?v=1.0.0">
@endpush

@section('mainContent')
<div id="kan-inv-module" data-mode="laravel">
    @yield('content')
    @include('kan-inventory.partials.dialog')
</div>
<script defer src="{{ asset($kanInvAssetPrefix . 'inventory.js') }}?v=1.0.0"></script>
@endsection
