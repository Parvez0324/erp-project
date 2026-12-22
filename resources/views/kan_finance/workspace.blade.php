@extends(config('kan_finance.layout','backEnd.master'))
@section('mainContent')
@if($page==='dashboard')
{{-- Trusted local package CSS: avoids XAMPP public/ URL mismatches and stale asset caches. --}}
<style>{!! file_get_contents(public_path('kan-finance/finance.css')) !!}</style>
@else
<link rel="stylesheet" href="{{ asset('kan-finance/finance.css') }}?v=1">
@endif
@php
$pages=['dashboard'=>'Finance dashboard','payables'=>'Accounts payable','receivables'=>'Accounts receivable','ledger'=>'Ledger view','journals'=>'Journal entries','trial'=>'Trial balance','accounts'=>'Chart of accounts','opening'=>'Opening balances','reports'=>'Reports'];
$gl=['ledger','journals','trial','accounts','opening','reports'];
$currency=$ctx->currency();
$money=function($n)use($currency){return \App\Kan\Finance\Money::display($n,$currency);};
$url=function($target,$params=[])use($ctx,$f){return route('kan.finance.screen',array_merge([$ctx->company,$target],array_intersect_key($f,array_flip(['from','to','branch','center'])),$params));};
$act=function($action)use($ctx){return route('kan.finance.action',[$ctx->company,$action]);};
$exp=function($report,$params=[])use($ctx,$f){return route('kan.finance.export',array_merge([$ctx->company,$report],array_intersect_key($f,array_flip(['from','to','branch','center','account'])),$params));};
$descriptions=['dashboard'=>'Financial performance, working capital and cash position.','payables'=>'Manage vendor bills, aging and payment allocations.','receivables'=>'Monitor customer invoices, aging and collections.','ledger'=>'Analyze posted account movements and running balances.','journals'=>'Prepare, approve, post and reverse balanced journal entries.','trial'=>'Reconcile opening, movement and closing account balances.','accounts'=>'Maintain the account hierarchy and posting classifications.','opening'=>'Establish controlled opening balances at branch cutover.','reports'=>'Generate management reports from the posted ledger.'];
@endphp
@if($page==='dashboard')
<style>{!! file_get_contents(public_path('kan-finance/dashboard-v2.css')) !!}</style>
@endif
@if($page==='payables')
<style>{!! file_get_contents(public_path('kan-finance/finance.css')) !!}</style>
<style>{!! file_get_contents(public_path('kan-finance/payables-v2.css')) !!}</style>
@endif
@if($page==='receivables')
<style>{!! file_get_contents(public_path('kan-finance/finance.css')) !!}</style>
<style>{!! file_get_contents(public_path('kan-finance/receivables-v2.css')) !!}</style>
@endif
@if(in_array($page,$gl,true))
<style>{!! file_get_contents(public_path('kan-finance/finance.css')) !!}</style>
<style>{!! file_get_contents(public_path('kan-finance/gl-v2.css')) !!}</style>
@endif
<div class="kf-app {{ $page==='dashboard' ? 'kfd-shell' : ($page==='payables' ? 'kfa-shell' : ($page==='receivables' ? 'kfr-shell' : '')) }} {{ in_array($page,$gl,true) ? 'kfg-shell' : '' }}">
 @if(in_array($page,$gl,true))
 @include('kan_finance.gl_header')
 @elseif($page==='dashboard')
 @include('kan_finance.dashboard_header')
 @elseif($page==='payables')
 @include('kan_finance.payables_header')
 @elseif($page==='receivables')
 @include('kan_finance.receivables_header')
 @else
 <div class="kf-breadcrumb">Finance @if(in_array($page,$gl,true)) <span>/</span> General ledger @endif <span>/</span> {{ $pages[$page] }}</div>
 <header class="kf-header">
  <div><h1>{{ $pages[$page] }}</h1><p>{{ $descriptions[$page] }}</p></div>
  <div class="kf-company"><span>{{ $currency }}</span><label class="kf-visually-hidden" for="kf-company">Company</label><select id="kf-company" data-kf-company>
  @foreach($members as $key=>$role) @if(isset(config('kan_finance.companies',[])[$key]))<option value="{{ route('kan.finance.screen',[$key,'dashboard']) }}" {{ $ctx->company===$key?'selected':'' }}>{{ config('kan_finance.companies.'.$key.'.name',$key) }}</option>@endif @endforeach
  </select></div>
 </header>
 <nav class="kf-main-nav" aria-label="Finance modules">
  @foreach(['dashboard'=>'Finance overview','payables'=>'Accounts payable','receivables'=>'Accounts receivable','ledger'=>'General ledger'] as $key=>$label)
  <a href="{{ $url($key) }}" @if($page===$key||($key==='ledger'&&in_array($page,$gl,true))) aria-current="page" @endif><span class="kf-nav-icon" aria-hidden="true">{{ ['dashboard'=>'▥','payables'=>'↗','receivables'=>'↙','ledger'=>'▤'][$key] }}</span>{{ $label }}</a>
  @endforeach
 </nav>
 @if(in_array($page,$gl,true))
 <nav class="kf-tabs" aria-label="General ledger navigation">@foreach($gl as $key)<a href="{{ $url($key) }}" @if($page===$key) aria-current="page" @endif>{{ $pages[$key] }}</a>@endforeach</nav>
 @endif
 @endif
 @if(session('kf_notice'))<div class="kf-notice success" role="status">{{ session('kf_notice') }}</div>@endif
 @if($errors->any())<div class="kf-notice danger" role="alert"><strong>Review the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @if(!$book)
  <section class="kf-panel kf-empty"><h2>Initialize this company’s finance book</h2><p>Creates a standard chart of accounts in {{ $currency }}. No sample balances or transactions are inserted.</p>
   @if($ctx->can('admin'))<form method="POST" action="{{ $act('initialize') }}">@csrf<input type="hidden" name="_return" value="{{ $page }}"><button class="kf-btn primary">Initialize finance book</button></form>@else<p>Contact the finance administrator.</p>@endif
  </section>
 @else
  @if(!in_array($page,$gl,true)&&(!in_array($page,['accounts','dashboard','payables','receivables'],true)))
  @include('kan_finance.filters')
  @endif
  @include('kan_finance.'.$page)
 @endif
 @if(!in_array($page,['dashboard','payables','receivables'],true))
 <footer class="kf-foot">KAN ERP · Finance workspace <span>{{ ucfirst($ctx->role) }} access · {{ $currency }}</span></footer>
 @endif
</div>
@if($page==='dashboard')
<script>{!! file_get_contents(public_path('kan-finance/dashboard-v2.js')) !!}</script>
@elseif($page==='payables')
<script>{!! file_get_contents(public_path('kan-finance/payables-v2.js')) !!}</script>
@elseif($page==='receivables')
<script>{!! file_get_contents(public_path('kan-finance/receivables-v2.js')) !!}</script>
@else
@if(in_array($page,$gl,true))
<script>{!! file_get_contents(public_path('kan-finance/finance.js')) !!}</script>
<script>{!! file_get_contents(public_path('kan-finance/gl-v2.js')) !!}</script>
@else
<script src="{{ asset('kan-finance/finance.js') }}?v=1" defer></script>
@endif
@endif
@endsection
