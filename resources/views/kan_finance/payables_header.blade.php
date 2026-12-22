<header class="kfa-header">
 <div class="kfa-heading">
  <a class="kfa-back" href="{{ $url('dashboard') }}" aria-label="Back to Finance Dashboard"><i class="bi bi-arrow-left" aria-hidden="true"></i></a>
  <div><h1><span>Finance</span><i class="bi bi-chevron-right" aria-hidden="true"></i>Accounts Payable</h1><p>Manage vendor bills, track payables, record payments and monitor outstanding liabilities</p></div>
 </div>
 @if($book)
 <div class="kfa-header-actions">
  <label class="kf-visually-hidden" for="kfa-company">Finance company</label><select id="kfa-company" class="kfa-company" data-kfa-company>@foreach($members as $key=>$role)@if(isset(config('kan_finance.companies',[])[$key])&&in_array($role,['viewer','maker','approver','admin'],true))<option value="{{ route('kan.finance.screen',[$key,'payables','from'=>$f['from'],'to'=>$f['to']]) }}" {{ (string)$ctx->company===(string)$key?'selected':'' }}>{{ config('kan_finance.companies.'.$key.'.name',$key) }}</option>@endif @endforeach</select>
  @if($ctx->can('make'))<button type="button" class="kfa-button primary" data-kfa-create aria-controls="kfa-bill-editor" aria-expanded="{{ $errors->any()&&old('direction')==='ap'?'true':'false' }}"><i class="bi bi-plus-lg"></i> Create Bill</button>@endif
  <details class="kfa-popover"><summary class="kfa-button"><i class="bi bi-download"></i> Export <i class="bi bi-chevron-down"></i></summary><div class="kfa-popover-body"><a href="{{ $exp('ap-aging') }}">Payables aging CSV</a><button type="button" data-kfa-print>Print current view / PDF</button></div></details>
 </div>
 @endif
</header>
@if($book)
@php $tabs=['overview'=>['Overview','bar-chart-line'],'bills'=>['Vendor Bills','clipboard-data'],'payments'=>['Payments','wallet2'],'aging'=>['Aging','clock'],'vendors'=>['Vendors','people'],'reports'=>['Reports','journal-text']]; @endphp
<nav class="kfa-tabs" aria-label="Accounts Payable sections">
 @foreach($tabs as $key=>$tab)
  <a href="{{ $url('payables',['ap_tab'=>$key]) }}" @if($data['ap']['tab']===$key) aria-current="page" @endif><i class="bi bi-{{ $tab[1] }}" aria-hidden="true"></i>{{ $tab[0] }}</a>
 @endforeach
</nav>
@endif
