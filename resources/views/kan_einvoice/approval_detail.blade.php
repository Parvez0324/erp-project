@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=enterprise-ui-3">
<div class="ke">
 <div class="breadcrumb-line"><a href="{{ route('kan.approvals.queue') }}">Approval queue</a><i class="bi bi-chevron-right"></i> Invoice details</div>
 <div class="top"><div><h1>{{ $snapshot['invoice']['invoice_no'] }}</h1><p class="muted">Approval request · Revision {{ $row->revision }} · Policy {{ $row->policy_version }}</p></div><div class="header-actions"><span class="tag {{ $row->status }}">{{ ucfirst($row->status) }}</span><a class="bt" href="{{ route('kan.approvals.queue') }}"><i class="bi bi-arrow-left"></i> Approval queue</a>@if($admin)<a class="bt" href="{{ route('kan.approvals.invoice',$row->sale_id) }}"><i class="bi bi-box-arrow-up-right"></i> Original invoice</a>@endif</div></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="layout">
  <main>
   <section class="panel">
    <div class="panel-head"><div><h2>Submitted invoice</h2><p class="muted">Saved snapshot of the invoice revision under review.</p></div><span class="tag">Revision {{ $row->revision }}</span></div>
    <div class="grid summary-grid">
      <div class="kv total"><span>Payable total</span><strong>{{ $snapshot['seller']['currency']??'' }} {{ is_numeric($snapshot['invoice']['payable_amount'])?number_format((float)$snapshot['invoice']['payable_amount'],2):$snapshot['invoice']['payable_amount'] }}</strong></div>
      <div class="kv"><span>Invoice number</span><strong>{{ $snapshot['invoice']['invoice_no'] }}</strong></div>
      <div class="kv"><span>Invoice date</span><strong>{{ $snapshot['invoice']['date'] }}</strong></div>
      <div class="kv"><span>Customer</span><strong>{{ $snapshot['buyer']['business_name']?:$snapshot['buyer']['name'] }}</strong></div>
      <div class="kv"><span>Buyer tax number</span><strong>{{ $snapshot['buyer']['tax_number']?:'Not entered' }}</strong></div>
      <div class="kv"><span>Seller registration</span><strong>{{ $snapshot['seller']['tax_id']??'Not configured' }}</strong></div>
      @foreach(['ref_no'=>'Reference','total_discount'=>'Discount','total_tax'=>'Header tax'] as $k=>$v)
       <div class="kv"><span>{{ $v }}</span><strong>{{ $snapshot['invoice'][$k] }}</strong></div>
      @endforeach
    </div>
   </section>
   <section class="panel flush">
    <div class="panel-head"><h2>Invoice line items</h2><span class="muted">{{ count($snapshot['items']) }} items</span></div>
    <div class="scroll"><table><thead><tr><th>Description</th><th class="num">Quantity</th><th class="num">Price</th><th class="num">Tax %</th><th class="num">Discount</th><th class="num">Line amount</th></tr></thead><tbody>
     @foreach($snapshot['items'] as $line)<tr><td><strong>{{ $line['description']?:'SKU '.$line['product_sku_id'] }}</strong></td><td class="num">{{ $line['quantity'] }}</td><td class="num">{{ $line['price'] }}</td><td class="num">{{ $line['tax'] }}</td><td class="num">{{ $line['discount'] }}</td><td class="num">{{ $line['sub_total'] }}</td></tr>@endforeach
    </tbody></table></div>
    <div class="panel-body"><details style="margin:0"><summary>Full submitted data</summary><pre>{{ json_encode($snapshot,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details></div>
   </section>
   <section class="panel flush">
    <div class="panel-head"><div><h2>Approval activity</h2><p class="muted">Decisions and changes recorded against this request.</p></div></div>
    <div class="scroll"><table><thead><tr><th>Time</th><th>User</th><th>Action</th><th>Details</th></tr></thead><tbody>@forelse($events as $e)<tr><td>{{ $e->created_at }}</td><td>{{ $names[$e->actor_id]??'User #'.$e->actor_id }}</td><td><span class="tag">{{ ucfirst(str_replace('_',' ',$e->action)) }}</span></td><td>{{ $e->message }}</td></tr>@empty<tr><td colspan="4" class="empty">No activity recorded.</td></tr>@endforelse</tbody></table></div>
   </section>
  </main>
  <aside>
   <section class="panel">
    <div class="panel-head"><div><h2>Approval progress</h2><p class="note">Level {{ $row->current_level }} of {{ $steps->count() }}</p></div><span class="tag {{ $row->status }}">{{ ucfirst($row->status) }}</span></div>
    <div class="facts" style="margin-bottom:17px"><div class="fact"><span>Submitted by</span><strong>{{ $names[$row->submitted_by]??'User #'.$row->submitted_by }}</strong></div><div class="fact"><span>Submitted on</span><strong>{{ $row->created_at }}</strong></div></div>
    <div class="rail">
     @foreach($steps as $step)
      <div class="stage {{ $step->status }}"><span class="stage-num">@if($step->status==='approved')<i class="bi bi-check-lg"></i>@else{{ $step->level }}@endif</span><div><small>Level {{ $step->level }}</small><strong>{{ $names[$step->approver_id]??'User #'.$step->approver_id }}</strong><span class="tag {{ $step->status }}">{{ ucfirst($step->status) }}</span>@if($step->decided_at)<p class="note">{{ $step->decided_at }}</p>@endif @if($step->remark)<p class="note">{{ $step->remark }}</p>@endif</div></div>
     @endforeach
    </div>
   </section>
   <section class="panel">
    <div class="section-title"><span class="mini-icon"><i class="bi bi-person-check"></i></span><div><h2>Review decision</h2><p class="note">Only the assigned reviewer can approve this level.</p></div></div>
    @if($canDecide)
     <form method="POST" action="{{ route('kan.approvals.decide',$row->id) }}">@csrf
      <label for="ke-remarks">Comments (required for rejection)</label><textarea id="ke-remarks" name="remark" maxlength="500" placeholder="Enter review comments">{{ old('remark') }}</textarea>
      <div class="actions"><button type="submit" name="decision" value="approve" class="bt primary"><i class="bi bi-check-lg"></i> Approve level {{ $row->current_level }}</button><button type="submit" name="decision" value="reject" class="bt danger"><i class="bi bi-x-lg"></i> Reject invoice</button></div>
     </form>
    @elseif($row->status==='pending')
     <div class="bar warn" style="margin:0"><i class="bi bi-hourglass-split"></i><div>Waiting for the reviewer assigned to level {{ $row->current_level }}.</div></div>
    @else
     <div class="bar" style="margin:0"><i class="bi bi-info-circle"></i><div>This approval revision is {{ $row->status }}.</div></div>
    @endif
    @if($canWithdraw)
     <details><summary>Withdraw pending request</summary><form method="POST" action="{{ route('kan.approvals.withdraw',$row->id) }}" style="margin-top:12px">@csrf<label for="ke-reason">Reason</label><textarea name="reason" id="ke-reason" required maxlength="500"></textarea><div class="actions"><button class="bt danger" type="submit">Withdraw request</button></div></form></details>
    @endif
   </section>
  </aside>
 </div>
</div>
@endsection
