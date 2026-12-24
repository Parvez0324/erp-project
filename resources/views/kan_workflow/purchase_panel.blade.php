@if(isset($order) && \App\Kan\Workflow\Policy::active() && (int)$order->status===0 && (\App\Kan\EInvoice\Access::admin()||(int)$order->created_by===(int)auth()->id()))
@php
$kwLast = \App\Kan\Workflow\Engine::latest('purchase_orders',(int)$order->id);
@endphp
<link rel="stylesheet" href="{{ asset('kan-workflow/workflow.css') }}">
<div class="kw" style="min-height:0;padding:12px 0"><div class="kw-card kw-flex"><div><h2>Purchase approval</h2><p>@if($kwLast) <span class="kw-tag {{ $kwLast->status }}">{{ ucfirst($kwLast->status) }} · Level {{ $kwLast->current_level }}</span> @else Not submitted for workflow approval @endif</p></div><form method="POST" action="{{ route('kan.workflow.submit',['module'=>'purchase_orders','id'=>$order->id]) }}">@csrf<input type="hidden" name="confirm" value="1"><button class="kw-btn kw-primary" type="submit">Submit / view approval</button></form></div></div>
@endif
