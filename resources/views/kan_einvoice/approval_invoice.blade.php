@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=3">
<div class="ke">
 <div class="breadcrumb-line"><a href="{{ route('invoice.index') }}">Sales invoices</a><i class="bi bi-chevron-right"></i> Invoice review</div>
 <div class="top"><div><h1>{{ $sale->invoice_no }}</h1><p class="muted">Invoice review · {{ $sale->date }}</p></div><div class="header-actions"><a class="bt" href="{{ route('invoice.index') }}"><i class="bi bi-arrow-left"></i> Sales invoices</a>@if(\App\Kan\EInvoice\Access::admin())<a class="bt" href="{{ route('sale.show',$sale->id) }}"><i class="bi bi-box-arrow-up-right"></i> Open ERP invoice</a>@endif</div></div>
 @include('kan_einvoice.alerts')
 @include('kan_einvoice.invoice_panel',['sale'=>$sale])
 <div class="panel"><h2>Invoice summary</h2><div class="grid summary-grid"><div class="kv total"><span>Payable amount (ERP)</span><strong>{{ $snapshot['seller']['currency']??'' }} {{ number_format($sale->payable_amount,2) }}</strong></div><div class="kv"><span>Customer</span><strong>{{ $snapshot['buyer']['business_name']?:$snapshot['buyer']['name'] }}</strong></div><div class="kv"><span>Tax number</span><strong>{{ $snapshot['buyer']['tax_number']?:'Not entered' }}</strong></div></div></div>
 <section class="panel flush"><div class="panel-head"><h2>Invoice line items</h2><span class="muted">{{ count($snapshot['items']) }} items</span></div><div class="scroll"><table><thead><tr><th>Item</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Tax %</th><th class="num">Discount</th><th class="num">Total</th></tr></thead><tbody>@foreach($snapshot['items'] as $item)<tr><td><strong>{{ $item['description']?:'SKU '.$item['product_sku_id'] }}</strong></td><td class="num">{{ $item['quantity'] }}</td><td class="num">{{ $item['price'] }}</td><td class="num">{{ $item['tax'] }}</td><td class="num">{{ $item['discount'] }}</td><td class="num">{{ $item['sub_total'] }}</td></tr>@endforeach</tbody></table></div></section>
</div>
@endsection
