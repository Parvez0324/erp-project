@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=4">
<div class="ke">
 <div class="breadcrumb-line">Integrations <span aria-hidden="true">/</span> <strong>e-Invoicing</strong></div>
 <div class="top"><div><h1>E-invoice register</h1><p class="muted">Review approved sales invoices and monitor regional submission status.</p></div><a class="bt" href="{{ route('invoice.index') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to invoices</a></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="bar {{ $mode==='local'?'warn':'' }}"><strong>{{ strtoupper($mode) }} mode</strong> — {{ $mode==='local'?'Simulation only. No invoice is registered or reported.':'Use only your approved regional service provider; confirm every status.' }}</div>
 <div class="metrics">
  <div class="panel metric"><span class="mini-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span><div><span>Approved sales invoices · total</span><strong>{{ $sales->total() }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon amber"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span><div><span>Not prepared · this page</span><strong>{{ $sales->count() - $rows->count() }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon green"><i class="bi bi-patch-check" aria-hidden="true"></i></span><div><span>Registered / delivered · this page</span><strong>{{ $rows->whereIn('status',['registered','delivered'])->count() }}</strong></div></div>
 </div>
 <section class="panel flush" data-ke-table>
 <div class="panel-head"><div><h2>Approved sales invoices</h2><p class="muted">Search or filter invoices on the current page.</p></div>
 <div class="table-toolbar"><input type="search" data-ke-search placeholder="Search invoices" aria-label="Search invoices on this page"><select data-ke-status aria-label="Filter e-invoice status"><option value="">All statuses</option></select><button type="button" class="bt small" data-ke-reset>Clear</button></div></div>
 <div class="scroll"><table><thead><tr><th scope="col">Invoice / date</th><th scope="col">Customer</th><th scope="col">Issuing location</th><th scope="col">Region</th><th scope="col" class="numeric">ERP total</th><th scope="col">E-invoice status</th><th scope="col">Action</th></tr></thead><tbody>
 @forelse($sales as $sale)
 @php
 $p=\App\Kan\EInvoice\SaleSource::profile($sale);
 $row=$rows->get($sale->id);
 @endphp
 <tr data-ke-row="{{ $row->status??'not_prepared' }}"><td><a class="record-link" href="{{ route('kan.einvoice.review',$sale->id) }}">{{ $sale->invoice_no }}</a><span class="subtext">{{ $sale->date }}</span></td><td>{{ $sale->customer->business_name ?: $sale->customer->name }}</td><td>{{ \App\Kan\EInvoice\SaleSource::location($sale) ?: 'Unmapped' }}</td><td>{{ $p['country']??'Not configured' }}</td><td class="numeric">{{ $p['currency']??'' }} {{ number_format($sale->payable_amount,2) }}</td><td><span class="tag {{ $row->status??'not_prepared' }}">{{ str_replace('_',' ',$row->status??'Not prepared') }}</span></td><td><a class="bt small" href="{{ route('kan.einvoice.review',$sale->id) }}">Review <i class="bi bi-arrow-right" aria-hidden="true"></i></a></td></tr>
 @empty<tr><td colspan="7" class="empty">No approved regular sales invoices found.</td></tr>@endforelse
 <tr data-ke-no-results hidden><td colspan="7" class="empty">No matching records on this page. Clear the filters or navigate to another page.</td></tr>
 </tbody></table></div>
 <div class="table-bottom"><span class="note" data-ke-count role="status" aria-live="polite"></span>{{ $sales->links() }}</div>
 </section>
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=4" defer></script>
@endsection
