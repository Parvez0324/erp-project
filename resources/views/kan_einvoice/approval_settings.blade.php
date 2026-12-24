@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=enterprise-ui-7">
<div class="ke">
 <div class="top">
  <div>
   <div class="breadcrumb-line">Integrations <i class="bi bi-chevron-right"></i> <strong>Invoice approval settings</strong></div>
   <div class="ke-head-title-row"><h1>Invoice approval settings</h1><p class="muted">Control approval requirements and the order of reviewers for submitted sales invoices.</p></div>
  </div>
  <div class="header-actions"><span class="tag {{ $policy->enabled?'approved':'pending' }}">{{ $policy->enabled?'Enabled':'Disabled' }}</span><a class="bt" href="{{ route('kan.approvals.queue') }}"><i class="bi bi-check2-square"></i> Approval queue</a></div>
 </div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="metrics">
  <div class="panel metric"><span class="mini-icon"><i class="bi bi-shield-check"></i></span><div><span>Saved policy</span><strong>{{ $policy->enabled?'Enabled':'Disabled' }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon purple"><i class="bi bi-diagram-3"></i></span><div><span>Configured levels</span><strong>{{ count($levels) }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon green"><i class="bi bi-person-check"></i></span><div><span>Self-approval</span><strong>{{ $policy->allow_self?'Allowed':'Restricted' }}</strong></div></div>
 </div>
 <div class="layout">
  <main>
   <form method="POST" action="{{ route('kan.approvals.settings.save') }}" id="ke-policy-form">@csrf
    <section class="panel">
     <div class="section-title"><span class="mini-icon"><i class="bi bi-sliders"></i></span><div><h2>Approval controls</h2><p class="note">Applies to new invoice submissions.</p></div></div>
     <div class="ke-controls-grid">
      <div class="switch-row"><div><strong>Require invoice approval</strong><p class="note">Invoice must complete configured levels before e-Invoicing.</p></div><label class="toggle"><input type="hidden" name="enabled" value="0"><input aria-label="Require invoice approval" type="checkbox" name="enabled" id="ke-enabled" value="1" {{ old('enabled',$policy->enabled)?'checked':'' }}></label></div>
      <div class="switch-row"><div><strong>Allow self-approval</strong><p class="note">Allow assigned users to approve their own invoices.</p></div><label class="toggle"><input type="hidden" name="allow_self" value="0"><input aria-label="Allow self-approval" type="checkbox" name="allow_self" value="1" {{ old('allow_self',$policy->allow_self)?'checked':'' }}></label></div>
     </div>
    </section>
    <section class="panel">
     <div class="panel-head"><div><h2>Approval levels</h2><p class="muted">Assign active ERP users in the required approval order (1–10 distinct approvers).</p></div><button class="bt" type="button" id="ke-add-level"><i class="bi bi-plus-lg"></i> Add level</button></div>
     <div class="bar" id="ke-level-message"><i class="bi bi-info-circle"></i><div>Configure one to ten distinct approvers. Each level must complete before the next begins.</div></div>
     <div id="ke-levels" class="stack">
      @foreach(old('levels',$levels) as $i=>$uid)
       <div class="level" data-ke-level><span class="stepnum">Level {{ $loop->iteration }}</span>
        <select name="levels[]" aria-label="Approver at level {{ $loop->iteration }}" required><option value="">Select active approver</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ (string)$uid===(string)$u->id?'selected':'' }}>{{ $u->name }} · {{ $u->email }}</option>@endforeach</select>
        <div class="actions"><button type="button" class="bt icon-only" data-ke-move="up" aria-label="Move level up" title="Move up">↑</button><button type="button" class="bt icon-only" data-ke-move="down" aria-label="Move level down" title="Move down">↓</button><button type="button" class="bt danger icon-only" data-ke-remove aria-label="Remove level" title="Remove level">×</button></div>
       </div>
      @endforeach
     </div>
     <div id="ke-no-levels" class="empty" hidden><i class="bi bi-person-plus"></i>No approval levels configured. Select Add level to assign a reviewer.</div>
     <template id="ke-level-template"><div class="level" data-ke-level><span class="stepnum"></span><select name="levels[]" required><option value="">Select active approver</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} · {{ $u->email }}</option>@endforeach</select><div class="actions"><button type="button" class="bt icon-only" data-ke-move="up" aria-label="Move level up" title="Move up">↑</button><button type="button" class="bt icon-only" data-ke-move="down" aria-label="Move level down" title="Move down">↓</button><button type="button" class="bt danger icon-only" data-ke-remove aria-label="Remove level" title="Remove level">×</button></div></div></template>
     <div class="savebar"><p class="note">New submissions use the saved policy. Existing requests retain their assigned reviewers.</p><button class="bt primary" type="submit"><i class="bi bi-floppy"></i> Save approval policy</button></div>
    </section>
   </form>
  </main>
  <aside>
   <section class="panel">
    <div class="section-title"><span class="mini-icon purple"><i class="bi bi-diagram-3"></i></span><div><h2>Workflow preview</h2><p class="note">Updates as you configure levels.</p></div></div>
    <div class="workflow">
     <div class="flow-step"><span class="mini-icon"><i class="bi bi-file-earmark-text"></i></span><div><h3>Invoice submitted</h3><p class="note">Enters approval workflow.</p></div></div>
     <div id="ke-preview-levels">
      @if($policy->enabled)
       @foreach($levels as $i=>$uid)<div class="flow-step"><span class="mini-icon">{{ $loop->iteration }}</span><div><h3>{{ optional($users->firstWhere('id',$uid))->name??'Assigned approver' }}</h3><p class="note">Level {{ $loop->iteration }} approval</p></div></div>@endforeach
      @else
       <div class="flow-step"><span class="mini-icon neutral"><i class="bi bi-arrow-right-circle"></i></span><div><h3>Approval not required</h3><p class="note">New invoices only.</p></div></div>
      @endif
     </div>
     <div class="flow-step"><span class="mini-icon green"><i class="bi bi-check2-circle"></i></span><div><h3 id="ke-preview-final">{{ $policy->enabled?'Final approval':'Review invoice' }}</h3><p class="note">Post &amp; validate e-Invoicing.</p></div></div>
    </div>
    <div class="bar warn" style="margin:10px 0 0"><i class="bi bi-exclamation-circle"></i><div>Rejection stops the workflow. Correct and resubmit.</div></div>
   </section>
   <section class="panel">
    <h2>Approval rules</h2>
    <div class="facts"><div class="fact"><span>Routing</span><strong>Sequential</strong></div><div class="fact"><span>Policy version</span><strong>{{ $policy->version }}</strong></div><div class="fact"><span>Max levels</span><strong>10</strong></div><div class="fact"><span>Reapproval</span><strong>Required</strong></div></div>
    <p class="note" style="margin-top:8px">Disabling the policy does not waive pending or previously rejected requests.</p>
   </section>
  </aside>
 </div>
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=enterprise-ui-5" defer></script>
@endsection
