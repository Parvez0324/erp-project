@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-eway/eway.css') }}?v=enterprise-ui-2">
<div class="ke"><div class="breadcrumb-line">Integrations <span>/</span> <strong>e-Way Bills</strong></div>
 <div class="top"><div><h1>Generate / associate</h1><p class="muted">Select an approved ERP goods invoice to prepare or associate a bill.</p></div><a class="bt" href="{{ route('kan.eway.register') }}">View register</a></div>
 @include('kan_eway.nav')
 <div class="bar">Only eligible approved domestic goods invoices can proceed. Service invoices and other unsupported movements are rejected during preparation. The threshold is advisory.</div>
 <section class="panel flush" data-ke-table>
 <div class="panel-head"><div><h2>Approved sales invoices</h2><p class="muted">Search and filter the current page.</p></div><div class="table-toolbar"><input type="search" data-ke-search placeholder="Search invoices" aria-label="Search invoices"><select data-ke-status aria-label="Filter status"><option value="">All statuses</option></select><button class="bt small" type="button" data-ke-reset>Clear</button></div></div>
 <div class="scroll" tabindex="0" role="region" aria-label="Scrollable records table"><table><thead><tr><th>Invoice / date</th><th>Customer</th><th>Issuing location</th><th class="numeric">ERP total</th><th>Threshold alert</th><th>Bill status</th><th>Action</th></tr></thead><tbody>
 @forelse($sales as $sale)
 @php $doc=$docs->get($sale->id);$key=\App\Kan\EInvoice\SaleSource::location($sale);$profile=$profiles->get($key); @endphp
 <tr data-ke-row="{{ $doc->status??'not_prepared' }}"><td><strong>{{ $sale->invoice_no }}</strong><span class="subtext">{{ $sale->date }}</span></td><td>{{ optional($sale->customer)->business_name ?: optional($sale->customer)->name }}</td><td>{{ $key?:'Unmapped' }}</td><td class="numeric">{{ number_format($sale->payable_amount,2) }}</td>
 <td>@if(!$profile)<span class="tag disabled">Not configured</span>@elseif((float)$sale->payable_amount>(float)$profile->threshold)<span class="tag pending">Above threshold</span>@else<span class="tag disabled">Review scope</span>@endif</td>
 <td><span class="tag {{ $doc->status??'not_prepared' }}">{{ str_replace('_',' ',$doc->status??'Not prepared') }}</span></td>
 <td>@if($doc)<a class="bt small" href="{{ route('kan.eway.show',$doc->id) }}">Review</a>@else<a class="bt small" href="{{ route('kan.eway.create',$sale->id) }}">Create / associate</a>@endif</td></tr>
 @empty<tr><td colspan="7" class="empty">No approved sales invoices.</td></tr>@endforelse
 <tr data-ke-no-results hidden><td colspan="7" class="empty">No matching invoices on this page.</td></tr></tbody></table></div>
 <div class="table-bottom"><span class="note" data-ke-count role="status"></span>{{ $sales->links() }}</div></section>
</div><script src="{{ asset('kan-eway/eway.js') }}?v=enterprise-ui-2" defer></script>
@endsection
