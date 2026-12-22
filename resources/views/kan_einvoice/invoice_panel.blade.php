@if(\App\Kan\EInvoice\Approval::ready() && \App\Kan\EInvoice\Approval::eligible($sale) && \App\Kan\EInvoice\Access::owner($sale) && Route::has('kan.approvals.queue'))
 @php
   $kanPolicy=\App\Kan\EInvoice\Approval::policy();
   $kanApproval=\App\Kan\EInvoice\Approval::latest($sale->id);
   $kanAllowed=\App\Kan\EInvoice\Approval::allowed($sale);
   $kanApprovalLabel=$kanApproval ? (($kanApproval->status==='approved'&&!$kanAllowed)?'Stale — resubmit':ucfirst($kanApproval->status)) : ($kanPolicy->enabled?'Not submitted':'Approval not required');
   $kanProfile=\App\Kan\EInvoice\Profiles::row(\App\Kan\EInvoice\SaleSource::location($sale));
   $kanSubmitter=$kanApproval?\App\User::find($kanApproval->submitted_by):null;
   $kanLast=$kanApproval?\App\Kan\EInvoice\Approval::steps($kanApproval->id)->last():null;
   $kanApprover=$kanLast && $kanLast->status==='approved'?\App\User::find($kanLast->approver_id):null;
 @endphp
 <section class="ke ke-inline">
  <div class="inline-head">
   <div><div class="title-row"><span class="mini-icon {{ $kanAllowed?'green':'amber' }}" style="width:34px;height:34px;font-size:16px"><i class="bi bi-shield-check"></i></span><h2>Invoice approval</h2><span class="tag {{ $kanAllowed?'approved':(($kanApproval && $kanApproval->status==='approved')?'stale':($kanApproval->status??'pending')) }}">{{ $kanApprovalLabel }}</span></div>
   @if($kanSubmitter || $kanApprover || ($kanApproval && $kanApproval->status==='pending'))
    <p class="muted">@if($kanSubmitter)Submitted by {{ $kanSubmitter->name }} @endif @if($kanApprover && $kanAllowed) · Final approver {{ $kanApprover->name }} @endif @if($kanApproval && $kanApproval->status==='pending') · Level {{ $kanApproval->current_level }} @endif</p>
   @endif</div>
   <div class="actions">
    @if($kanApproval)<a class="bt small" href="{{ route('kan.approvals.show',$kanApproval->id) }}">Approval history <i class="bi bi-chevron-right"></i></a>@endif
    @if(!$kanAllowed && (!$kanApproval || $kanApproval->status!=='pending'))
     <form method="POST" action="{{ route('kan.approvals.submit',$sale->id) }}">@csrf<input type="hidden" name="confirm" value="1"><button class="bt primary" type="submit"><i class="bi bi-send"></i> Submit for approval</button></form>
    @endif
   </div>
  </div>
  <div class="inline-next {{ $kanAllowed?'':'warn' }}">
   <div class="next-copy"><i class="bi bi-receipt"></i><strong>e-Invoice</strong>
    @if(!$kanAllowed)<span class="tag pending">Awaiting approval</span><span>Complete invoice approval before e-Invoicing.</span>
    @elseif(!(int)$sale->is_approved)<span class="tag pending">Awaiting ERP posting</span><span>Complete the existing Sales posting approval.</span>
    @elseif(!$kanProfile || !$kanProfile->enabled)<span class="tag">Not enabled</span><span>e-Invoicing is disabled for this location.</span>
    @else
     @php
      $kanMode=config('kan_einvoice.mode','local');
      $kanEDoc=\Illuminate\Support\Facades\Schema::hasTable('kan_einvoice_documents')?\App\Kan\EInvoice\Registry::get($sale->id,$kanMode):null;
     @endphp
     <span class="tag {{ $kanEDoc->status??'' }}">{{ $kanEDoc?ucfirst($kanEDoc->status):'Not yet submitted' }}</span>
    @endif
   </div>
   @if($kanAllowed && (int)$sale->is_approved && $kanProfile && $kanProfile->enabled && \App\Kan\EInvoice\Access::admin() && !request()->routeIs('kan.einvoice.review'))
    <a class="bt primary" href="{{ route('kan.einvoice.review',$sale->id) }}"><i class="bi bi-arrow-right-circle"></i> {{ $kanEDoc?'Review e-invoice':($kanMode==='local'?'Review / simulate':($kanProfile->country==='IN'?'Review & Push to IRP':'Review & Submit to ASP')) }}</a>
   @endif
  </div>
 </section>
@endif
