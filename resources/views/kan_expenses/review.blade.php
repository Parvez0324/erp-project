@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-expenses/expenses.css') }}?v=2">
@php
 $locked=!$canWrite||in_array($receipt->state,['recorded','discarded'],true);
 $prefill=function($key,$default='')use($fields){return old($key,$fields[$key]??$default);};
@endphp
<div class="ke">
  <div class="ke-head"><div><div class="ke-crumb"><a href="{{ route('kan.expenses.index') }}">Purchases / Expenses</a> <span>/</span> Review</div><h1>{{ $receipt->filename?'Review bill':'New expense' }}</h1><p>Verify extracted information and select the correct accounting treatment.</p></div><a class="ke-btn" href="{{ route('kan.expenses.index',['tab'=>'inbox']) }}">← Receipts Inbox</a></div>
  @if(session('notice'))<div class="ke-banner success" role="status">{{ session('notice') }}</div>@endif
  @if($errors->any())<div class="ke-banner error" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <div class="ke-banner">Base currency: <strong>{{ $currency }}</strong>. Enter the original bill amount and currency. For a foreign bill, verify the bill rate; if already paid, separately verify the settlement rate and actual base-currency payment.</div>
  <div class="ke-review-layout">
    <aside class="ke-panel ke-source-card"><h2>Original document</h2>
      <div class="ke-document"><span class="ke-doc-icon"><i class="bi bi-file-earmark-text"></i> ▤</span><strong>{{ $receipt->filename??'Manual entry' }}</strong><span>{{ $receipt->source }} · {{ ucfirst($receipt->state) }}</span>@if($receipt->filename)<a class="ke-btn" href="{{ route('kan.expenses.file',$receipt->id) }}">↓ Download original</a>@endif</div>
      @if($warnings)<div class="ke-warnings"><h3>Review recommended</h3><ul>@foreach($warnings as $warning)<li>{{ $warning }}</li>@endforeach</ul></div>@endif
      @if($receipt->state==='recorded')<div class="ke-banner">Linked expense #{{ $receipt->expense_id }}. @if($nativeExpense&&$nativeExpense->voucher) Voucher {{ $nativeExpense->voucher->tx_id }} · {{ (int)$nativeExpense->voucher->is_approve===1?'Posted':((int)$nativeExpense->voucher->is_approve===0?'Pending approval/posting':'Cancelled') }}. @else Linked voucher is missing; contact your administrator. @endif</div>@endif
      @if(!$locked&&in_array($receipt->state,['review','processing'],true))<form action="{{ route('kan.expenses.discard',$receipt->id) }}" method="POST" data-discard-form>@csrf<button class="ke-btn danger" type="submit">Discard draft</button></form>@endif
    </aside>
    <section class="ke-panel ke-review-card"><div class="ke-flex"><h2>Expense details</h2><span class="ke-tag {{ $locked?'neutral':'amber' }}">{{ $locked?ucfirst($receipt->state):'Verify before saving' }}</span></div>
      <form method="POST" action="{{ route('kan.expenses.save',$receipt->id) }}" id="ke-review-form" data-base="{{ $currency }}" data-quote-url="{{ route('kan.expenses.rate.quote') }}">@csrf
      <fieldset {{ $locked?'disabled':'' }}>
      <div class="ke-fields">
        <label>Vendor name *<input name="vendor" value="{{ $prefill('vendor') }}" maxlength="180" required placeholder="Supplier or merchant"></label>
        <label>Bill / reference # *<input name="reference" value="{{ $prefill('reference') }}" maxlength="100" required placeholder="Invoice or receipt number"></label>
        <label>Bill date *<input type="date" name="bill_date" value="{{ $prefill('bill_date') }}" required max="{{ now()->toDateString() }}"></label>
        <label>Due date<input type="date" name="due_date" value="{{ $prefill('due_date') }}"></label>
        <label>GSTIN / TRN (supplier)<input name="tax_id" value="{{ $prefill('tax_id') }}" maxlength="30" placeholder="If printed on bill"></label>
        <label>Currency *<select name="currency" required><option value="">Verify currency</option>@foreach($currencies as $c)<option value="{{ $c }}" {{ $prefill('currency')===$c?'selected':'' }}>{{ $c }} {{ $currency===$c?'(base)':'' }}</option>@endforeach</select></label>
        <label>Expense account *<select name="account_id" required><option value="">Choose expense account</option>@foreach($accounts as $a)<option value="{{ $a->id }}" {{ (string)old('account_id',$receipt->account_id??$suggested)===(string)$a->id?'selected':'' }}>{{ $a->name }}</option>@endforeach</select>@if($suggested&&!$receipt->account_id)<small>Suggested from category or reviewed vendor history.</small>@elseif($fields['category'])<small>Suggested category: {{ $fields['category'] }}</small>@endif</label>
        <label>Billability<select name="billable"><option value="0" {{ !old('billable',$receipt->billable)?'selected':'' }}>Non-billable</option><option value="1" {{ old('billable',$receipt->billable)?'selected':'' }}>Billable (metadata only)</option></select></label>
        <label class="ke-wide">Description<input name="description" maxlength="160" value="{{ $prefill('description') }}" placeholder="Purpose of expense"></label>
      </div>
      <div class="ke-section"><h2>Amount breakdown</h2><div class="ke-fields ke-amounts">
        <label>Subtotal<input inputmode="decimal" name="net" value="{{ $prefill('net') }}" placeholder="Optional"></label>
        <label>Tax (GST / VAT)<input inputmode="decimal" name="tax" value="{{ $prefill('tax') }}" placeholder="Optional"></label>
        <label>Total amount *<input inputmode="decimal" name="amount" value="{{ $prefill('amount') }}" placeholder="0.00" required></label>
      </div><p class="ke-muted">Tax and billability are receipt metadata; this upgrade creates a gross expense voucher, not a GST input-credit posting or customer recharge.</p><div id="ke-reconcile" class="ke-banner" hidden></div></div>
      @if($locked)
        @if($receipt->base_currency)
        <div class="ke-fx-summary"><h3>Saved currency snapshot</h3><span>Original: <strong>{{ $receipt->currency }} {{ $receipt->amount }}</strong></span><span>Bill rate: {{ $receipt->bill_fx_rate }} on {{ $receipt->bill_fx_date }} · {{ $receipt->bill_fx_source }}</span><span>Bill base equivalent: <strong>{{ $receipt->base_currency }} {{ $receipt->base_amount }}</strong></span>
        @if($receipt->payment_base_amount)<span>Settlement rate: {{ $receipt->payment_fx_rate }} on {{ $receipt->payment_fx_date }} · {{ $receipt->payment_fx_source }}</span><span>Recorded payment equivalent: <strong>{{ $receipt->base_currency }} {{ $receipt->payment_base_amount }}</strong></span>@endif</div>
        @endif
      @else
      <div class="ke-section"><div class="ke-flex"><h2>Currency conversion</h2><a class="ke-link" href="{{ route('kan.expenses.rates') }}" target="_blank" rel="noopener">Rate master ↗</a></div>
        <div class="ke-fx-box" id="ke-bill-fx">
          <h3>Bill-date conversion</h3><p class="ke-muted">Rate convention: 1 <span data-doc-code>document currency</span> = rate × {{ $currency }}.</p>
          <div class="ke-fields">
            <label>Verified rate to {{ $currency }}<input name="bill_fx_rate" inputmode="decimal" maxlength="17" value="{{ old('bill_fx_rate',$receipt->bill_fx_rate) }}" placeholder="0.00000000"></label>
            <label>Rate date<input type="date" name="bill_fx_date" value="{{ old('bill_fx_date',$receipt->bill_fx_date) }}" max="{{ now()->toDateString() }}"></label>
            <label class="ke-wide">Rate source / reference<input name="bill_fx_source" maxlength="160" value="{{ old('bill_fx_source',$receipt->bill_fx_source) }}" placeholder="Verified treasury or bank reference"></label>
          </div><button type="button" class="ke-btn ke-small" data-load-rate="bill">Load exact-date master rate</button><div class="ke-fx-status" id="ke-bill-rate-status" role="status"></div>
        </div>
        <div class="ke-fx-total"><span>Bill equivalent ({{ $currency }})</span><output id="ke-bill-base">—</output></div>
      </div>
      <div class="ke-section"><h2>Payment and approval</h2>
      <div class="ke-options"><label><input type="radio" name="intent" value="track" {{ old('intent','track')==='track'?'checked':'' }}><span><strong>Track unpaid bill</strong><small>Include in outstanding dues; no ledger posting.</small></span></label><label><input type="radio" name="intent" value="paid" {{ old('intent')==='paid'?'checked':'' }}><span><strong>Record payment already made</strong><small>Create a pending expense voucher for approval.</small></span></label></div>
      <div id="ke-payment-fields" class="ke-fields" hidden>
        <label>Cash / bank account *<select name="payment_account_id"><option value="">Choose payment account</option>@foreach($payments as $a)<option value="{{ $a->id }}" {{ (string)old('payment_account_id')===(string)$a->id?'selected':'' }}>{{ $a->name }}</option>@endforeach</select></label>
        <label>Actual payment date *<input type="date" name="payment_date" max="{{ now()->toDateString() }}" value="{{ old('payment_date') }}"></label>
        <label class="ke-wide">Payment reference<input name="payment_reference" maxlength="100" value="{{ old('payment_reference') }}" placeholder="Optional transaction / cheque reference"></label>
      <div class="ke-wide ke-fx-box" id="ke-payment-fx">
          <h3>Actual settlement conversion</h3><p class="ke-muted">Use the rate from the actual base-currency payment, not a current market rate.</p>
          <div class="ke-fields">
            <label>Settlement rate to {{ $currency }}<input name="payment_fx_rate" inputmode="decimal" maxlength="17" value="{{ old('payment_fx_rate') }}" placeholder="0.00000000"></label>
            <label>Rate date<input type="date" name="payment_fx_date" value="{{ old('payment_fx_date') }}" max="{{ now()->toDateString() }}"></label>
            <label class="ke-wide">Payment rate source<input name="payment_fx_source" maxlength="160" value="{{ old('payment_fx_source') }}" placeholder="Bank payment confirmation or verified reference"></label>
          </div><button type="button" class="ke-btn ke-small" data-load-rate="payment">Load exact-date master rate</button><div class="ke-fx-status" id="ke-payment-rate-status" role="status"></div>
        </div><div class="ke-wide ke-fx-total"><span>Actual base-currency payment ({{ $currency }})</span><output id="ke-payment-base">—</output></div>
        <label class="ke-check"><input type="checkbox" name="base_account_confirm" value="1" {{ old('base_account_confirm')?'checked':'' }}> I confirm the selected account is a {{ $currency }} ledger account, payment has been made in full, and the converted amount matches the actual base-currency payment (excluding separate fees).</label>
      </div>
      <label class="ke-check"><input type="checkbox" name="confirm" value="1" required> I verified the original, checked existing Bills / Expenses for duplicates, and confirm the selected payment status is accurate.</label>
      <div class="ke-actions ke-review-actions"><a class="ke-btn" href="{{ route('kan.expenses.index',['tab'=>'inbox']) }}">Back</a><button class="ke-btn ke-primary" type="submit">Confirm &amp; save</button></div>
      </div>
      @endif
      </fieldset>
      </form>
    </section>
  </div>
</div>
<script src="{{ asset('kan-expenses/expenses.js') }}?v=2" defer></script>
@endsection
