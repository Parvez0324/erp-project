<header class="kfr-header">
 <div class="kfr-heading"><a class="kfr-back" href="{{ $url('dashboard') }}" aria-label="Back to Finance Dashboard"><i class="bi bi-arrow-left"></i></a><div><h1><span>Finance</span><i class="bi bi-chevron-right" aria-hidden="true"></i>Accounts Receivable</h1><p>Track customer balances, aging, collections and outstanding receivables</p></div></div>
 @if($book)
 <div class="kfr-header-actions">
  @if(count($members)>1)<label class="kf-visually-hidden" for="kfr-company">Finance company</label><select id="kfr-company" class="kfr-company" data-kfr-company>@foreach($members as $key=>$role)@if(isset(config('kan_finance.companies',[])[$key])&&in_array($role,['viewer','maker','approver','admin'],true))<option value="{{ route('kan.finance.screen',[$key,'receivables','from'=>$f['from'],'to'=>$f['to']]) }}" {{ (string)$ctx->company===(string)$key?'selected':'' }}>{{ config('kan_finance.companies.'.$key.'.name',$key) }}</option>@endif @endforeach</select>@endif
  <button type="button" class="kfr-button kfr-header-date" data-kfr-period-trigger><i class="bi bi-calendar3"></i>{{ \Carbon\Carbon::parse($f['from'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($f['to'])->format('d M Y') }}<i class="bi bi-chevron-down"></i></button>
  <details class="kfr-popover"><summary class="kfr-button"><i class="bi bi-download"></i> Export <i class="bi bi-chevron-down"></i></summary><div class="kfr-popover-body"><a href="{{ $exp('ar-aging') }}">Receivables aging CSV</a><button type="button" data-kfr-print>Print current view / PDF</button></div></details>
  @if($ctx->can('make'))<button type="button" class="kfr-button primary" data-kfr-create aria-controls="kfr-invoice-editor" aria-expanded="{{ $errors->any()&&old('direction')==='ar'?'true':'false' }}"><i class="bi bi-plus-lg"></i> Create Invoice</button>@endif
 </div>
 @endif
</header>
