@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-expenses/expenses.css') }}?v=2">
<div class="ke">
 <div class="ke-head"><div><div class="ke-crumb"><a href="{{ route('kan.expenses.index') }}">Purchases / Expenses</a> / Exchange rates</div><h1>Exchange rates</h1><p>Verified dated rates for expense documents · Base currency {{ $currency }} · Showroom {{ $scope }}</p></div><a href="{{ route('kan.expenses.index') }}" class="ke-btn">← Expenses</a></div>
 @if(session('notice'))<div class="ke-banner success">{{ session('notice') }}</div>@endif
 @if($errors->any())<div class="ke-banner error" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
 <div class="ke-banner">Rate convention: 1 unit of the document currency = entered units of {{ $currency }}. Only rates verified by your finance team should be saved. New entries never change existing receipt snapshots.</div>
 @if($admin)
 <section class="ke-panel ke-review-card">
  <h2>Add verified exchange rate</h2><form method="POST" action="{{ route('kan.expenses.rates.save') }}">@csrf
  <div class="ke-fields">
    <label>Document currency<select name="currency" required><option value="">Choose currency</option>@foreach($currencies as $c)@if($c!==$currency)<option value="{{ $c }}" {{ old('currency')===$c?'selected':'' }}>{{ $c }}</option>@endif @endforeach</select></label>
    <label>Rate date<input type="date" name="rate_date" max="{{ now()->toDateString() }}" value="{{ old('rate_date',now()->toDateString()) }}" required></label>
    <label>Exchange rate to {{ $currency }}<input name="rate" inputmode="decimal" maxlength="17" value="{{ old('rate') }}" placeholder="0.00000000" required></label>
    <label>Source / reference<input name="source" maxlength="160" value="{{ old('source') }}" placeholder="Verified bank statement or treasury reference" required></label>
  </div>
  <label class="ke-check"><input type="checkbox" name="verified" value="1" required> I have verified the exchange rate and its direction against the source.</label>
  <button type="submit" class="ke-btn ke-primary">Save rate</button>
  </form>
 </section>
 @endif
 <section class="ke-panel ke-rates-list"><div class="ke-inbox-head"><div><h2>Rate history</h2><p>Newest entry for a currency and exact date can be loaded into the bill review form.</p></div></div>
 <div class="ke-table-wrap"><table class="ke-table ke-rates-table"><thead><tr><th>Effective date</th><th>Document currency</th><th>Base currency</th><th class="ke-right">Rate</th><th>Source</th><th>Recorded by</th></tr></thead><tbody>
 @forelse($rates as $rate)<tr><td>{{ $rate->rate_date }}</td><td>{{ $rate->currency }}</td><td>{{ $rate->base_currency }}</td><td class="ke-right">{{ $rate->rate }}</td><td>{{ $rate->source }}</td><td>User #{{ $rate->created_by }}</td></tr>
 @empty<tr><td colspan="6" class="ke-empty">No verified exchange rates saved yet.</td></tr>@endforelse
 </tbody></table></div><div class="ke-footer">{{ $rates->links() }}</div></section>
</div>
@endsection
