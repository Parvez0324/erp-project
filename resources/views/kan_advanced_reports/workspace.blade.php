@extends(config('kan_finance.layout','backEnd.master'))
@section('mainContent')
<style>{!! file_get_contents(public_path('kan-finance/forecast-pl.css')) !!}</style>
<div class="kr-app" id="kan-advanced-report"><noscript>Enable JavaScript to display financial reports.</noscript></div>
<script type="application/json" id="kan-advanced-report-data">{!! json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
<script>{!! file_get_contents(public_path('kan-finance/forecast-pl.js')) !!}</script>
@endsection
