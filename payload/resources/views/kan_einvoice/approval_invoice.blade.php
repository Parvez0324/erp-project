@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=4">
<div class="ke"><div class="breadcrumb-line">Integrations <span aria-hidden="true">/</span> <strong>e-Invoicing</strong></div><div class="top"><div><h1>{{ $sale->invoice_no }}</h1><p class="muted">Invoice review · {{ $sale->date }}</p></div><a class="bt" href="{{ route('invoice.index') }}">Back to invoices</a></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 @include('kan_einvoice.invoice_panel',['sale'=>$sale])
 <div class="panel"><h2>Invoice details</h2><div class="grid kv-grid"><div class="kv"><span>Customer</span><strong>{{ $snapshot['buyer']['business_name']?:$snapshot['buyer']['name'] }}</strong></div><div class="kv"><span>Tax number</span><strong>{{ $snapshot['buyer']['tax_number']?:'Not entered' }}</strong></div><div class="kv"><span>Payable amount (ERP)</span><strong>{{ $snapshot['seller']['currency']??'' }} {{ number_format($sale->payable_amount,2) }}</strong></div></div><div class="scroll" style="margin-top:12px"><table><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Tax %</th><th>Discount</th><th>Total</th></tr></thead><tbody>@foreach($snapshot['items'] as $item)<tr><td>{{ $item['description']?:'SKU '.$item['product_sku_id'] }}</td><td>{{ $item['quantity'] }}</td><td>{{ $item['price'] }}</td><td>{{ $item['tax'] }}</td><td>{{ $item['discount'] }}</td><td>{{ $item['sub_total'] }}</td></tr>@endforeach</tbody></table></div>
 @if(\App\Kan\EInvoice\Access::admin())<div class="actions"><a class="bt" href="{{ route('sale.show',$sale->id) }}">Open ERP invoice</a></div>@endif</div>
</div>
@endsection
