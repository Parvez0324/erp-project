@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-expenses/expenses.css') }}?v=2">
<div class="ke" id="ke-workspace">
  <div class="ke-head">
    <div><div class="ke-crumb">Purchases <span>/</span> Expenses</div><h1>Expenses</h1><p>Manage expense vouchers and review incoming receipts.</p></div>
    <div class="ke-actions"><a class="ke-btn" href="{{ route('kan.expenses.rates') }}"><i class="bi bi-currency-exchange"></i> Exchange rates</a>@if($canWrite)<button class="ke-btn" type="button" data-open-upload><i class="bi bi-cloud-upload"></i> Upload Bill / Receipt</button><form method="POST" action="{{ route('kan.expenses.manual') }}">@csrf<button class="ke-btn ke-primary" type="submit"><i class="bi bi-plus-lg"></i> New Expense</button></form>@endif</div>
  </div>
  @if(session('notice'))<div class="ke-banner success" role="status">{{ session('notice') }}</div>@endif
  @if($errors->any())<div class="ke-banner error" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <form class="ke-period" action="{{ route('kan.expenses.index') }}" method="GET">
    <input type="hidden" name="document_currency" value="{{ $p['document_currency'] }}"><input type="hidden" name="tab" value="{{ $p['tab'] }}"><input type="hidden" name="q" value="{{ $p['q'] }}"><input type="hidden" name="status" value="{{ $p['status'] }}"><input type="hidden" name="account" value="{{ $p['account'] }}"><input type="hidden" name="per_page" value="{{ $p['per_page'] }}">
    <label>From <input type="date" name="from" required value="{{ $p['from'] }}"></label><label>To <input type="date" name="to" required max="{{ now()->toDateString() }}" value="{{ $p['to'] }}"></label>
    <button class="ke-btn ke-small" type="submit">Apply</button><span class="ke-currency">{{ $currency }} <span>Base currency · KPIs in {{ $currency }}</span></span>
    <span class="ke-scope"><i class="bi bi-building"></i> Showroom {{ $scope }}</span>
  </form>
  @php
    $money = function($n) use ($currency) {return ($currency==='INR'?'₹':$currency.' ').number_format((float)$n,2);};
    $periodLabel = date('d M Y',strtotime($p['from'])).' – '.date('d M Y',strtotime($p['to']));
  @endphp
  <section class="ke-kpis" aria-label="Expense summary">
    <article class="ke-kpi"><div><span>Total expenses</span><strong>{{ $money($k['total']) }}</strong><small>{{ $periodLabel }}</small></div><span class="ke-icon blue"><i class="bi bi-wallet2"></i>{{ $currency==='INR'?'₹':'▤' }}</span></article>
    <article class="ke-kpi"><div><span>Payments made</span><strong>{{ $money($k['paid']) }}</strong><small>Posted cash/bank vouchers · period</small></div><span class="ke-icon green">✓</span></article>
    <article class="ke-kpi"><div><span>Outstanding dues</span><strong>{{ $money($k['due']) }}</strong><small>Tracked unpaid bills · as of {{ now()->format('d M Y') }}</small></div><span class="ke-icon amber"><i class="bi bi-clock"></i>◷</span></article>
    <article class="ke-kpi"><div><span>Overdue amount</span><strong>{{ $money($k['overdue']) }}</strong><small>Included in tracked outstanding</small></div><span class="ke-icon red">!</span></article>
  </section>
  <section class="ke-panel">
    <nav class="ke-tabs" aria-label="Expense views">
      <a class="{{ $p['tab']==='all'?'active':'' }}" href="{{ route('kan.expenses.index',array_merge($p,['tab'=>'all','status'=>''])) }}">All Expenses</a>
      <a class="{{ $p['tab']==='inbox'?'active':'' }}" href="{{ route('kan.expenses.index',array_merge($p,['tab'=>'inbox','status'=>''])) }}">Receipts Inbox <span>{{ $inboxCount }}</span></a>
      <a class="{{ $p['tab']==='pending'?'active':'' }}" href="{{ route('kan.expenses.index',array_merge($p,['tab'=>'pending','status'=>''])) }}">Pending Approval <span>{{ $k['pending'] }}</span></a>
    </nav>
    @if($p['tab']!=='inbox')
    <form class="ke-filters" action="{{ route('kan.expenses.index') }}" method="GET">
      <input type="hidden" name="tab" value="{{ $p['tab'] }}"><input type="hidden" name="from" value="{{ $p['from'] }}"><input type="hidden" name="to" value="{{ $p['to'] }}"><input type="hidden" name="per_page" value="{{ $p['per_page'] }}">
      <label class="ke-search"><i class="bi bi-search"></i><input type="search" name="q" aria-label="Search expense, vendor or reference" value="{{ $p['q'] }}" placeholder="Search expense, vendor or reference"></label>
      <select name="account" aria-label="Expense account"><option value="">All categories</option>@foreach($accounts as $a)<option value="{{ $a->id }}" {{ (string)$p['account']===(string)$a->id?'selected':'' }}>{{ $a->name }}</option>@endforeach</select>
      <select name="document_currency" aria-label="Document currency"><option value="">All currencies</option>@foreach($currencies as $c)<option value="{{ $c }}" {{ $p['document_currency']===$c?'selected':'' }}>{{ $c }}</option>@endforeach</select>
      <select name="status" aria-label="Payment status"><option value="">Payment status</option>@foreach(['Paid','Due','Overdue','Pending approval','Posted','Cancelled'] as $s)<option {{ $p['status']===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select>
      <button class="ke-btn ke-small" type="submit">Filter</button>
      <a class="ke-btn ke-small" href="{{ route('kan.expenses.index',['from'=>$p['from'],'to'=>$p['to'],'tab'=>$p['tab']]) }}">Reset</a>
      <div class="ke-spacer"></div><a class="ke-btn ke-small" href="{{ route('kan.expenses.export',$p) }}"><i class="bi bi-download"></i> Export CSV</a>
    </form>
    <div class="ke-table-wrap">
      <table class="ke-table"><thead><tr><th>Date ↓</th><th>Expense account</th><th>Reference #</th><th>Vendor</th><th>Paid through</th><th>Billability</th><th>Payment status</th><th class="ke-right">Original amount</th><th class="ke-right">Base amount ({{ $currency }})</th><th>Bill</th><th>Action</th></tr></thead><tbody>
      @forelse($rows as $r)
      <tr><td class="ke-nowrap">{{ $r->expense_date?date('d/m/Y',strtotime($r->expense_date)):'—' }}</td>
      <td>@if($r->receipt_id)<a class="ke-link" href="{{ route('kan.expenses.review',$r->receipt_id) }}">{{ $r->account_name }}</a>@else<span>{{ $r->account_name }}</span>@endif</td>
      <td>{{ $r->reference??'—' }}</td><td>{{ $r->vendor??'—' }}</td><td>{{ $r->paid_through??'—' }}</td>
      <td>{{ $r->billable===null?'—':($r->billable?'Billable':'Non-billable') }}</td><td><span class="ke-tag {{ $r->payment_status==='Paid'?'green':($r->payment_status==='Overdue'||$r->payment_status==='Cancelled'?'red':($r->payment_status==='Posted'?'neutral':'amber')) }}">{{ $r->payment_status }}</span>@if($r->workflow_status&&$r->workflow_status!=='pending')<small class="ke-workflow-state">{{ ucfirst($r->workflow_status) }} workflow</small>@endif</td>
      <td class="ke-right ke-nowrap"><span class="ke-currency-label">{{ $r->document_currency }}</span> {{ number_format((float)$r->document_amount,2) }}@if($r->document_currency!==$currency)<small class="ke-workflow-state">Bill FX {{ $r->bill_fx_rate }}</small>@endif</td><td class="ke-right ke-nowrap">{{ number_format((float)$r->amount,2) }}</td><td>@if($r->filename&&$r->receipt_id)<a class="ke-link" href="{{ route('kan.expenses.file',$r->receipt_id) }}" title="Download original bill" aria-label="Download bill">↓</a>@else—@endif</td>
      <td>@if($r->receipt_id)<a class="ke-link" href="{{ route('kan.expenses.review',$r->receipt_id) }}">{{ $r->payment_status==='Due'||$r->payment_status==='Overdue'?'Review':'Details' }}</a>@elseif($r->expense_id)<a class="ke-link" href="{{ route('expenses.index') }}">Voucher list</a>@endif</td></tr>
      @empty<tr><td colspan="11" class="ke-empty"><strong>No expenses found</strong><span>Choose a different date range or add an expense.</span></td></tr>@endforelse
      </tbody></table>
    </div>
    @else
    <div class="ke-inbox-head"><div><h2>Receipt inbox</h2><p>Review extracted values against the original document before recording.</p></div>@if($canWrite)<button class="ke-btn ke-small" type="button" data-open-upload>＋ Upload bill</button>@endif</div>
    <div class="ke-table-wrap"><table class="ke-table"><thead><tr><th>Received</th><th>Document</th><th>Detected vendor</th><th>Detected total</th><th>Extraction</th><th>Action</th></tr></thead><tbody>
    @forelse($receipts as $r)
      @php $x=json_decode($r->extracted??'{}',true)?:[]; @endphp
      <tr><td>{{ date('d M Y',strtotime($r->created_at)) }}</td><td>{{ $r->filename??'Manual expense' }}</td><td>{{ $x['vendor']??'—' }}</td><td>{{ $x['currency']??'' }} {{ $x['amount']??'—' }}</td><td><span class="ke-tag amber">{{ $r->state==='processing'?'Processing / interrupted':$r->source.' · review' }}</span></td><td><a href="{{ route('kan.expenses.review',$r->id) }}" class="ke-link">Review →</a></td></tr>
    @empty<tr><td colspan="6" class="ke-empty"><strong>Inbox is clear</strong><span>Uploaded bills will appear here for review.</span></td></tr>@endforelse
    </tbody></table></div>
    @endif
    @php $page=$p['tab']==='inbox'?$receipts:$rows; @endphp
    <footer class="ke-footer"><span>Showing {{ $page->firstItem()??0 }}–{{ $page->lastItem()??0 }} of {{ $page->total() }}</span><div class="ke-actions"><form method="GET" action="{{ route('kan.expenses.index') }}">@foreach($p as $key=>$value)@if($key!=='per_page')<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif @endforeach <label>Rows <select name="per_page" aria-label="Rows per page" data-auto-submit>@foreach([10,25,50,100] as $n)<option value="{{ $n }}" {{ (int)$p['per_page']===$n?'selected':'' }}>{{ $n }}</option>@endforeach</select></label><button class="ke-btn ke-small" type="submit">Go</button></form>{{ $page->links() }}</div></footer>
  </section>
  <div class="ke-footnote">KPIs are in the base currency using stored FX values; the currency filter selects the original document currency. Outstanding and overdue include reviewed unpaid intake records, not the full accounts-payable ledger. Posted payment vouchers are not bank reconciliation. Total includes non-cancelled native vouchers and reviewed unpaid bills; receipt drafts are excluded.</div>
  @if(Route::has('kan.workflow.queue'))<a class="ke-link" href="{{ route('kan.workflow.queue') }}">Open My Approvals →</a>@endif
  @if($canWrite)
  <div class="ke-modal" id="ke-upload" hidden role="dialog" aria-modal="true" aria-labelledby="ke-upload-title">
    <div class="ke-dialog"><div class="ke-flex"><div><h2 id="ke-upload-title">Upload bill or receipt</h2><p>Intelligent extraction · private receipt inbox</p></div><button type="button" class="ke-close" data-close-upload aria-label="Close">×</button></div>
      <form method="POST" action="{{ route('kan.expenses.upload') }}" enctype="multipart/form-data" data-upload-form>@csrf
      <label class="ke-drop"><i class="bi bi-cloud-upload"></i><strong>Choose a bill</strong><span>PDF, JPG or PNG · up to 8 MB</span><input type="file" name="bill" id="ke-bill" accept=".pdf,.jpg,.jpeg,.png" required></label>
      <p class="ke-muted" id="ke-file-name">No file selected</p><div class="ke-banner">Local OCR is used first. The document is retained privately for review. Nothing is auto-posted.</div>
      @if($ai)<label class="ke-check"><input type="checkbox" value="1" name="cloud"> Allow sending extracted bill text to the configured OpenAI service for AI assistance.</label>@endif
      <div class="ke-actions ke-modal-footer"><button type="button" class="ke-btn" data-close-upload>Cancel</button><button class="ke-btn ke-primary" type="submit" data-extract>Extract &amp; review</button></div><p id="ke-progress" class="ke-muted" hidden role="status">Reading the bill… This can take up to a minute or more. Keep this page open.</p>
      </form>
    </div>
  </div>
  @endif
</div>
<script src="{{ asset('kan-expenses/expenses.js') }}?v=2" defer></script>
@endsection
