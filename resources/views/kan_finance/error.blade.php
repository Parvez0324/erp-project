@extends(config('kan_finance.layout','backEnd.master'))
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-finance/finance.css') }}?v=1">
<div class="kf-app"><section class="kf-panel"><h1>Finance workspace</h1><div role="alert" class="kf-notice danger">{{ $message }}</div><a class="kf-btn" href="{{ route('kan.finance.screen',[$ctx->company,'dashboard']) }}">Return to finance dashboard</a></section></div>
@endsection
