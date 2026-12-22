@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=4">
<div class="ke"><div class="breadcrumb-line">Integrations <span aria-hidden="true">/</span> <strong>e-Invoicing</strong></div>
 <div class="top"><div><h1>Invoice approval details</h1><p class="muted">{{ $snapshot['invoice']['invoice_no'] }} · Revision {{ $row->revision }}</p></div><a class="bt" href="{{ route('kan.approvals.queue') }}">Back to approval queue</a></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="panel"><div class="sethead"><h2>Approval progress</h2><span class="tag {{ $row->status }}">{{ ucfirst($row->status) }}</span></div>
 <p class="muted">Submitted by {{ $names[$row->submitted_by]??'User #'.$row->submitted_by }} · {{ $row->created_at }} · Policy {{ $row->policy_version }}</p>
 <div class="rail">@foreach($steps as $step)<div class="stage {{ $step->status }}"><small>Level {{ $step->level }}</small><strong>{{ $names[$step->approver_id]??'User #'.$step->approver_id }}</strong><span class="tag {{ $step->status }}">{{ ucfirst($step->status) }}</span>@if($step->decided_at)<p class="note">{{ $step->decided_at }}</p>@endif @if($step->remark)<p class="note">{{ $step->remark }}</p>@endif</div>@endforeach</div>
 @if($canDecide)
 <form method="POST" action="{{ route('kan.approvals.decide',$row->id) }}">@csrf
 <label for="ke-remarks">Review comments (required for rejection)</label><textarea id="ke-remarks" name="remark" maxlength="500">{{ old('remark') }}</textarea>
 <div class="actions"><button type="submit" name="decision" value="approve" class="bt primary">Approve level {{ $row->current_level }}</button><button type="submit" name="decision" value="reject" class="bt danger">Reject invoice</button></div></form>
 @elseif($row->status==='pending')<p class="bar warn">Waiting for the assigned reviewer at level {{ $row->current_level }}.</p>@endif
 @if($canWithdraw)<details><summary>Withdraw pending request</summary><form method="POST" action="{{ route('kan.approvals.withdraw',$row->id) }}">@csrf<label for="ke-reason">Reason</label><textarea name="reason" id="ke-reason" required maxlength="500"></textarea><button class="bt danger" type="submit">Withdraw request</button></form></details>@endif
 @if($admin)<div class="actions"><a class="bt" href="{{ route('kan.approvals.invoice',$row->sale_id) }}">Open original invoice</a></div>@endif
 </div>
 <div class="panel"><h2>Submitted invoice snapshot</h2><div class="grid kv-grid snapshot">
 @foreach(['invoice_no'=>'Invoice number','date'=>'Invoice date','ref_no'=>'Reference','payable_amount'=>'Payable total','total_discount'=>'Discount','total_tax'=>'Header tax'] as $k=>$v)
 <div class="kv"><span>{{ $v }}</span><strong>{{ $snapshot['invoice'][$k] }}</strong></div>@endforeach
 <div class="kv"><span>Customer</span><strong>{{ $snapshot['buyer']['business_name']?:$snapshot['buyer']['name'] }}</strong></div>
 <div class="kv"><span>Buyer tax number</span><strong>{{ $snapshot['buyer']['tax_number']?:'Not entered' }}</strong></div>
 <div class="kv"><span>Seller registration</span><strong>{{ $snapshot['seller']['tax_id']??'Not configured' }}</strong></div>
 </div><div class="scroll" style="margin-top:15px"><table><thead><tr><th>Description</th><th>Quantity</th><th>Price</th><th>Tax %</th><th>Discount</th><th>Line amount</th></tr></thead><tbody>
 @foreach($snapshot['items'] as $line)<tr><td>{{ $line['description']?:'SKU '.$line['product_sku_id'] }}</td><td>{{ $line['quantity'] }}</td><td>{{ $line['price'] }}</td><td>{{ $line['tax'] }}</td><td>{{ $line['discount'] }}</td><td>{{ $line['sub_total'] }}</td></tr>@endforeach
 </tbody></table></div>
 <details><summary>Full submitted data</summary><pre>{{ json_encode($snapshot,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details></div>
 <div class="panel"><h2>Approval activity</h2><div class="scroll"><table><thead><tr><th>Time</th><th>User</th><th>Action</th><th>Details</th></tr></thead><tbody>@foreach($events as $e)<tr><td>{{ $e->created_at }}</td><td>{{ $names[$e->actor_id]??'User #'.$e->actor_id }}</td><td>{{ $e->action }}</td><td>{{ $e->message }}</td></tr>@endforeach</tbody></table></div></div>
</div>
@endsection
