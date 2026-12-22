<header class="kfg-heading"><a class="kfg-back" href="{{ $url('dashboard') }}" aria-label="Finance dashboard">←</a><div class="kfg-title"><h1>Finance <span>›</span> General Ledger @if($page!=='ledger') <span>›</span> {{ ucwords($pages[$page]) }} @endif</h1><p>{{ $descriptions[$page] }}</p></div><div class="kfg-actions"><select aria-label="Finance company" data-kf-company>@foreach($members as $key=>$role) @if(isset(config('kan_finance.companies',[])[$key]))<option value="{{ route('kan.finance.screen',[$key,$page]) }}" {{ $ctx->company===$key?'selected':'' }}>{{ config('kan_finance.companies.'.$key.'.name',$key) }}</option>@endif @endforeach</select>
@if($book)
@if($page==='ledger'&&$ctx->can('make'))<a class="kf-btn primary" href="{{ $url('journals',['create'=>1]) }}">＋ Create Journal</a>@endif
@if($page==='journals'&&$ctx->can('make'))<button class="kf-btn primary" type="button" data-kfg-open>＋ Create Journal</button>@endif
@if($page==='accounts'&&$ctx->can('admin'))<button class="kf-btn primary" type="button" data-kfg-open>＋ Add Account</button>@endif
@if($page==='opening'&&$ctx->can('admin'))<button class="kf-btn primary" type="button" data-kfg-open>＋ Add Opening Balance</button>@endif
@if(in_array($page,['ledger','journals','trial','opening'],true))<a class="kf-btn" href="{{ $exp(['ledger'=>'ledger','journals'=>'journal-register','trial'=>'trial','opening'=>'opening'][$page],$page==='opening'?['center'=>'']:[]) }}">↓ {{ $page==='trial'?'Export all groups':($page==='journals'?'Export posted CSV':'Export CSV') }}</a>@endif
<button class="kf-btn" type="button" data-kf-print>Print / PDF</button>
@endif
</div></header>
<nav class="kfg-tabs" aria-label="General ledger navigation">@foreach($gl as $key)<a href="{{ $url($key) }}" @if($page===$key) aria-current="page" @endif><span aria-hidden="true">{{ ['ledger'=>'▤','journals'=>'▣','trial'=>'⚖','accounts'=>'▥','opening'=>'▧','reports'=>'▦'][$key] }}</span>{{ ucwords($pages[$key]) }}</a>@endforeach</nav>
