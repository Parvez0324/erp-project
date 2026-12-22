<header class="kfd-heading">
 <div class="kfd-heading-title">
  <a href="{{ route('home') }}" class="kfd-back" aria-label="Back to ERP dashboard"><i class="bi bi-arrow-left" aria-hidden="true"></i></a>
  <div><h1>Finance Dashboard</h1><p>Financial performance, cash flow, receivables, payables and profitability</p></div>
 </div>
 <div class="kfd-heading-tools">
  <label class="kf-visually-hidden" for="kfd-company">Finance company</label>
  <select id="kfd-company" data-kf-company class="kfd-company-select">
   @foreach($members as $key=>$role)
    @if(isset(config('kan_finance.companies',[])[$key]) && in_array($role,['viewer','maker','approver','admin'],true))
     <option value="{{ route('kan.finance.screen',[$key,'dashboard','from'=>$f['from'],'to'=>$f['to']]) }}" {{ (string)$ctx->company===(string)$key?'selected':'' }}>{{ config('kan_finance.companies.'.$key.'.name',$key) }}</option>
    @endif
   @endforeach
  </select>
  <details class="kfd-period">
   <summary><i class="bi bi-calendar3" aria-hidden="true"></i><span>{{ \Carbon\Carbon::parse($f['from'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($f['to'])->format('d M Y') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
   <form class="kfd-period-form" method="GET" action="{{ route('kan.finance.screen',[$ctx->company,'dashboard']) }}">
    <div><label for="kfd-from">Period from</label><input id="kfd-from" type="date" name="from" value="{{ $f['from'] }}" required></div>
    <div><label for="kfd-to">Period end</label><input id="kfd-to" type="date" name="to" value="{{ $f['to'] }}" required></div>
    <div><label for="kfd-branch">Branch</label><select id="kfd-branch" name="branch"><option value="">All branches</option>@foreach($ctx->branches() as $key=>$label)<option value="{{ $key }}" {{ $f['branch']===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
    <div><label for="kfd-center">Cost center</label><select id="kfd-center" name="center"><option value="">All cost centers</option>@foreach($ctx->centers() as $key=>$label)<option value="{{ $key }}" {{ $f['center']===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
    <div class="kfd-period-actions"><a href="{{ route('kan.finance.screen',[$ctx->company,'dashboard']) }}" class="kf-btn">Reset</a><button class="kf-btn primary" type="submit">Apply filters</button></div>
   </form>
  </details>
 </div>
</header>
@if($f['branch']!=='' || $f['center']!=='')
<div class="kfd-scope"><i class="bi bi-funnel" aria-hidden="true"></i> {{ $f['branch']!==''?($ctx->branches()[$f['branch']]??$f['branch']):'All branches' }} · {{ $f['center']!==''?($ctx->centers()[$f['center']]??$f['center']):'All cost centers' }}</div>
@endif
