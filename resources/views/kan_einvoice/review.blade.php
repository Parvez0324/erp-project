@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=enterprise-ui-9">
<div class="ke">
 <div class="breadcrumb-line">Integrations <span>/</span> <strong>e-Invoicing</strong></div>
 <div class="top"><div><h1>Review e-invoice</h1><p class="muted">{{ $sale->invoice_no }} · {{ $sale->date }} · {{ ucfirst(strtolower($mode)) }} Environment</p></div><a class="bt" href="{{ route('kan.einvoice.index') }}">Back to Electronic Invoicing</a></div>
 @if(session('notice'))<div role="status" class="bar">{{ session('notice') }}</div>@endif
 @if($errors->any())<div class="bar error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @if($mode==='local')<div class="bar warn">Simulation only. No statutory IRN, QR code or UAE reporting acknowledgement will be generated.</div>@endif
 <div class="panel"><h2>Invoice and tax registration</h2><div class="grid summary-grid">
 <div class="kv"><span>Invoice</span><strong>{{ $sale->invoice_no }}</strong></div>
 <div class="kv"><span>Customer</span><strong>{{ $sale->customer->business_name ?: $sale->customer->name }}</strong></div>
 <div class="kv"><span>ERP payable total</span><strong>{{ $profile['currency']??'' }} {{ number_format($sale->payable_amount,2) }}</strong></div>
 <div class="kv"><span>Location</span><strong>{{ \App\Kan\EInvoice\SaleSource::location($sale) }}</strong></div>
 <div class="kv"><span>Seller / {{ ($profile['country']??'IN')==='AE'?'VAT TRN':'GSTIN' }}</span><strong>{{ $profile['name']??'Not configured' }} · {{ $profile['tax_id']??'—' }}</strong></div>
 <div class="kv"><span>Buyer {{ ($profile['country']??'IN')==='AE'?'VAT TRN':'GSTIN' }}</span><strong>{{ $sale->customer->tax_number ?: 'Missing' }}</strong></div>
 </div></div>
 @include('kan_einvoice.invoice_panel',['sale'=>$sale])
 @if(!$profile || !$profileEnabled)<div class="bar warn">@if($uaeReadiness){{ $uaeReadiness }} @endif Configure and enable the invoice location, then verify its start date under <a href="{{ route('kan.einvoice.settings',['location'=>\App\Kan\EInvoice\SaleSource::location($sale)]) }}">Integrations → e-Invoicing</a>.</div>
 @elseif(!$approvalAllowed)<div class="bar warn">Complete the invoice approval before preparing or pushing an e-invoice.</div>
 @elseif(!$row || $row->status==='prepared' || ($mode==='local' && $row->status==='simulated'))
 @php
 $saved=$snapshot['input']??[];
 @endphp
 <form method="POST" action="{{ route('kan.einvoice.prepare',$sale->id) }}">@csrf
 <div class="panel"><h2>{{ $profile['country']==='IN'?'India GST details':'UAE VAT and Peppol details' }}</h2><div class="grid">
 @if($profile['country']==='IN')
 @foreach(['buyer_state_code'=>'Buyer GST state code','buyer_postal_code'=>'Buyer PIN code','place_of_supply'=>'Place of supply (state code)'] as $key=>$label)
 <div><label for="ke-{{ $key }}">{{ $label }}</label><input id="ke-{{ $key }}" name="{{ $key }}" value="{{ old($key,$saved[$key]??'') }}" required></div>@endforeach
 @else
 <div><label for="ke-buyer_emirate">Buyer emirate</label><select id="ke-buyer_emirate" name="buyer_emirate" required><option value="">Select emirate</option>@foreach(\App\Kan\EInvoice\UaeProfile::EMIRATES as $em)<option value="{{ $em }}" {{ old('buyer_emirate',$saved['buyer_emirate']??'')===$em?'selected':'' }}>{{ $em }}</option>@endforeach</select></div>
 <div><label for="ke-buyer_tin">Buyer 10-digit FTA TIN</label><input id="ke-buyer_tin" name="buyer_tin" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" value="{{ old('buyer_tin',$saved['buyer_tin']??'') }}" required><p class="note">Verify TIN with buyer/ASP. Peppol scheme 0235 is assigned automatically.</p></div>
 <div><label for="ke-due_date">Payment due date</label><input id="ke-due_date" type="date" name="due_date" value="{{ old('due_date',$saved['due_date']??'') }}" required></div>
 <div><label for="ke-payment_means">Payment means</label><select id="ke-payment_means" name="payment_means" required><option value="">Select means</option>@foreach(\App\Kan\EInvoice\UaeProfile::PAYMENT_MEANS as $v=>$label)<option value="{{ $v }}" {{ (string)old('payment_means',$saved['payment_means']??'')===(string)$v?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
 <div class="kv"><span>Invoice classification</span><strong>380 · Ordinary tax invoice</strong><p class="note">Transaction code 00000000 · UAE domestic standard VAT B2B</p></div>
 @endif
 </div></div>
 <div class="panel"><h2>Invoice lines · classification review</h2><div class="scroll"><table><thead><tr><th>Product / service</th><th>Qty</th><th>Price</th><th>Tax %</th><th>ERP line total</th>@if($profile['country']==='IN')<th>HSN/SAC</th>@endif<th>{{ $profile['country']==='IN'?'GST UQC':'UN/ECE unit code' }}</th></tr></thead><tbody>
 @foreach($sale->items as $item)
 <tr><td>{{ optional($item->productSku->product)->product_name ?: 'Review SKU' }}</td><td>{{ $item->quantity }}</td><td>{{ $item->price }}</td><td>{{ $item->tax }}</td><td>{{ $item->sub_total }}</td>
 @if($profile['country']==='IN')<td><input aria-label="HSN or SAC line {{ $loop->iteration }}" name="lines[{{ $item->id }}][hsn_sac]" value="{{ old('lines.'.$item->id.'.hsn_sac',$saved['lines'][$item->id]['hsn_sac']??'') }}" maxlength="8" required></td>@endif
 <td><input aria-label="Unit code line {{ $loop->iteration }}" name="lines[{{ $item->id }}][unit]" maxlength="3" value="{{ old('lines.'.$item->id.'.unit',$saved['lines'][$item->id]['unit']??'') }}" required></td></tr>
 @endforeach
 </tbody></table></div>
 <label><input type="checkbox" name="confirm" value="1" required> I verified domestic B2B eligibility, currency, taxpayer identities, classification and tax amounts; no reverse charge, export, discount, charge or adjustment applies. @if($profile['country']==='AE') No special UAE transaction type, same-tax-group exclusion or other scope exclusion applies. @endif</label>
 <div class="actions"><button class="bt primary" type="submit">Validate and prepare payload</button></div></div>
 </form>
 @endif
 @if($row)
 <div class="panel"><div class="sethead"><h2>Submission record</h2><span class="tag {{ $row->status }}">{{ str_replace('_',' ',$row->status) }}</span></div><p class="muted">Request ID: {{ $row->request_id }}</p>
 @if(!empty($row->provider_reference))<p>Tracking reference: {{ $row->provider_reference }}</p>@endif
 @if($row->status==='prepared' && $approvalAllowed && $profileEnabled)
 <form method="POST" action="{{ route('kan.einvoice.submit',$sale->id) }}">@csrf<label><input type="checkbox" name="confirm" value="1" required> I reviewed the exact payload and authorize {{ $mode==='local'?'local simulation':$mode.' submission' }}.</label><button type="submit" class="bt primary">{{ $mode==='local'?'Run local simulation':($row->country==='IN'?'Push to IRP':'Submit to UAE ASP') }}</button></form>
 @elseif(in_array($row->status,['pending','submitted','unknown','sending','cancelling','checking'],true))
 <form method="POST" action="{{ route('kan.einvoice.status',$sale->id) }}">@csrf<input type="hidden" name="confirm" value="1"><button class="bt primary" type="submit">Reconcile provider status</button></form>
 @elseif($row->country==='IN' && $row->status==='registered' && $mode!=='local')
 <form method="POST" action="{{ route('kan.einvoice.cancel',$sale->id) }}">@csrf<div class="grid"><div><label for="reason">Cancellation reason</label><select id="reason" name="reason"><option value="1">Duplicate</option><option value="2">Data entry mistake</option><option value="3">Order cancelled</option><option value="4">Other</option></select></div><div><label for="remarks">Remarks</label><input id="remarks" name="remarks" maxlength="100" required></div></div><label><input type="checkbox" name="confirm" value="1" required> I authorize provider cancellation (IRP time window and other rules apply).</label><button type="submit" class="bt danger">Request IRN cancellation</button></form>
 @endif
 <div class="actions"><a class="bt" href="{{ route('kan.einvoice.download',$sale->id) }}">Download payload and evidence</a></div>
 <details open><summary>Prepared payload</summary><pre>{{ json_encode($snapshot['payload'], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details>
 @if($result)<details><summary>Provider evidence (contains confidential data)</summary><pre>{{ json_encode($result, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details>@endif
 </div>
 <div class="panel"><h2>Audit history</h2><div class="scroll"><table><thead><tr><th>Time</th><th>Actor ID</th><th>Action</th><th>Status</th><th>Message</th></tr></thead><tbody>@foreach($events as $event)<tr><td>{{ $event->created_at }}</td><td>{{ $event->actor_id }}</td><td>{{ $event->action }}</td><td>{{ $event->status }}</td><td>{{ $event->message }}</td></tr>@endforeach</tbody></table></div></div>
 @endif
</div>
@endsection
