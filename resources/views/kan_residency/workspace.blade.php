@extends(config('kan_residency.layout','backEnd.master'))
@section('mainContent')
<style>{!! file_get_contents(public_path('kan-residency/workspace.css')) !!}</style>
<div id="kan-residency" class="dr-app"><noscript>Enable JavaScript to display Data Residency.</noscript></div>
<script type="application/json" id="kan-residency-data">{!! json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
<script>{!! file_get_contents(public_path('kan-residency/workspace.js')) !!}</script>
@endsection
