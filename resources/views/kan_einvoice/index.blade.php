@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=enterprise-ui-4">
<div class="ke">
 <div class="top">
  <div>
   <div class="breadcrumb-line">Integrations <i class="bi bi-chevron-right"></i> <strong>e-Invoice register</strong></div>
   <div class="ke-head-title-row"><h1>e-Invoice register</h1><p class="muted">Review approved sales invoices and monitor regional submission status.</p></div>
  </div>
  <div class="header-actions"><span class="tag {{ $mode==='local'?'local_only':'' }}">{{ strtoupper($mode) }} environment</span><a class="bt" href="{{ route('invoice.index') }}"><i class="bi bi-arrow-left"></i> Sales invoices</a></div>
 </div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 @if($mode==='local')<div class="bar warn"><i class="bi bi-info-circle-fill"></i><div><strong>Local simulation</strong><p>No invoice is registered or reported to a tax authority.</p></div></div>@endif
 <div class="metrics">
  <div class="panel metric"><span class="mini-icon"><i class="bi bi-receipt"></i></span><div><span>Approved sales invoices</span><strong>{{ $sales->total() }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon amber"><i class="bi bi-hourglass-split"></i></span><div><span>Not prepared · this page</span><strong>{{ $sales->count()-$rows->count() }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon green"><i class="bi bi-patch-check"></i></span><div><span>Registered / delivered · this page</span><strong>{{ $rows->whereIn('status',['registered','delivered'])->count() }}</strong></div></div>
 </div>
 <div class="panel flush" data-ke-table>
  <div class="panel-head"><div><h2>Approved sales invoices</h2><p class="muted">Filter records on the current page.</p></div><div class="table-toolbar"><input type="search" data-ke-search placeholder="Search invoice or customer" aria-label="Filter invoices on this page"><select data-ke-status aria-label="Filter e-invoice status"><option value="">All statuses</option><option value="not_prepared">Not prepared</option><option value="prepared">Prepared</option><option value="registered">Registered</option><option value="delivered">Delivered</option><option value="simulated">Simulated</option><option value="pending">Pending</option><option value="submitted">Submitted</option><option value="unknown">Unknown</option><option value="rejected">Rejected</option><option value="cancelled">Cancelled</option></select></div></div>
  <div class="scroll"><table><thead><tr><th>Invoice / Date</th><th>Customer</th><th>Issuing location</th><th>Region</th><th class="num">ERP total</th><th>e-Invoice status</th><th>Action</th></tr></thead><tbody>
   @forelse($sales as $sale)
    @php
     $p=\App\Kan\EInvoice\SaleSource::profile($sale);
     $row=$rows->get($sale->id);
    @endphp
    <tr data-ke-row="{{ $row->status??'not_prepared' }}"><td><a class="record-link" href="{{ route('kan.einvoice.review',$sale->id) }}">{{ $sale->invoice_no }}</a><span class="subtext">{{ $sale->date }}</span></td><td><strong>{{ $sale->customer->business_name ?: $sale->customer->name }}</strong></td><td>{{ \App\Kan\EInvoice\SaleSource::location($sale) ?: 'Unmapped' }}</td><td>{{ ($p['country']??'')==='IN'?'India':(($p['country']??'')==='AE'?'UAE':'Not configured') }}</td><td class="num">{{ $p['currency']??'' }} {{ number_format($sale->payable_amount,2) }}</td><td><span class="tag {{ $row->status??'' }}">{{ ucfirst(str_replace('_',' ',$row->status??'Not prepared')) }}</span></td><td><a class="bt small" href="{{ route('kan.einvoice.review',$sale->id) }}">Review <i class="bi bi-chevron-right"></i></a></td></tr>
   @empty<tr><td colspan="7" class="empty"><i class="bi bi-receipt"></i>No approved regular sales invoices found.</td></tr>@endforelse
   <tr data-ke-no-results hidden><td colspan="7" class="empty">No records match your filter on this page.</td></tr>
  </tbody></table></div>
  <div class="table-bottom"><span class="note" data-ke-count>{{ $sales->count() }} records on this page</span>{{ $sales->links() }}</div>
 </div>
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=3" defer></script>
@endsection
