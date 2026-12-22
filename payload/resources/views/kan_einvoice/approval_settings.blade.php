@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=4">
<div class="ke">
 <div class="breadcrumb-line">Integrations <span aria-hidden="true">/</span> <strong>e-Invoicing</strong></div>
 <div class="top"><div><h1>Approval policy</h1><p class="muted">Configure sequential review for submitted sales invoices.</p></div><span class="tag {{ $policy->enabled?'approved':'disabled' }}">{{ $policy->enabled?'Enabled':'Disabled' }}</span></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="metrics">
 <div class="panel metric"><span class="mini-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></span><div><span>Saved policy</span><strong style="font-size:19px">{{ $policy->enabled?'Enabled':'Disabled' }}</strong></div></div>
 <div class="panel metric"><span class="mini-icon purple"><i class="bi bi-diagram-3" aria-hidden="true"></i></span><div><span>Configured levels</span><strong>{{ count($levels ?? []) }}</strong></div></div>
 <div class="panel metric"><span class="mini-icon green"><i class="bi bi-person-check" aria-hidden="true"></i></span><div><span>Self-approval</span><strong style="font-size:19px">{{ $policy->allow_self?'Allowed':'Restricted' }}</strong></div></div>
 </div>
 <div class="layout"><div class="layout-main">
 <form method="POST" action="{{ route('kan.approvals.settings.save') }}" id="ke-policy-form">@csrf
 <section class="panel"><h2>Approval controls</h2>
 <div class="switch-row"><div><strong>Require invoice approval</strong><p class="note">Applies to new submissions; earlier requests retain their assigned reviewers.</p></div><label class="switch" aria-label="Require invoice approval"><input type="hidden" name="enabled" value="0"><input type="checkbox" aria-label="Require invoice approval" name="enabled" value="1" {{ old('enabled',$policy->enabled)?'checked':'' }}></label></div>
 <div class="switch-row"><div><strong>Allow self-approval</strong><p class="note">Leave off for maker-checker separation. Each level must use a different active user.</p></div><label class="switch" aria-label="Allow self-approval"><input type="hidden" name="allow_self" value="0"><input type="checkbox" aria-label="Allow self-approval" name="allow_self" value="1" {{ old('allow_self',$policy->allow_self)?'checked':'' }}></label></div>
 </section>
 <div class="panel"><div class="sethead"><h2>Approval levels</h2><button class="bt" type="button" id="ke-add-level">+ Add level</button></div>
 <p class="muted">Assign one to ten distinct active reviewers in sequence. Drag-free move controls let you change the order.</p>
 <div id="ke-levels" class="stack" style="margin-top:14px">
 @foreach(old('levels',$levels) as $i=>$uid)
 <div class="level" data-ke-level><span class="stepnum">Level {{ $loop->iteration }}</span>
 <select name="levels[]" aria-label="Approver at level {{ $loop->iteration }}" required><option value="">Select active approver</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ (string)$uid===(string)$u->id?'selected':'' }}>{{ $u->name }} · {{ $u->email }}</option>@endforeach</select>
 <div class="actions"><button type="button" class="bt" data-ke-move="up" aria-label="Move level up">↑</button><button type="button" class="bt" data-ke-move="down" aria-label="Move level down">↓</button><button type="button" class="bt danger" data-ke-remove>Remove</button></div></div>
 @endforeach
 </div>
 <template id="ke-level-template"><div class="level" data-ke-level><span class="stepnum"></span><select name="levels[]" required><option value="">Select active approver</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} · {{ $u->email }}</option>@endforeach</select><div class="actions"><button type="button" class="bt" data-ke-move="up" aria-label="Move level up">↑</button><button type="button" class="bt" data-ke-move="down" aria-label="Move level down">↓</button><button type="button" class="bt danger" data-ke-remove>Remove</button></div></div></template>
 </div><div class="form-footer"><p class="note">Changes apply to new submissions.</p><div class="actions"><button class="bt primary" type="submit"><i class="bi bi-floppy" aria-hidden="true"></i> Save approval policy</button><a class="bt" href="{{ route('kan.approvals.queue') }}">View approval queue</a></div></div>
 </form></div><aside>
 <section class="panel"><h2>Workflow preview</h2><div class="workflow"><div class="flow-step"><span class="mini-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span><div><h3>Invoice submitted</h3><p class="note">New invoice enters review.</p></div></div>
 <div id="ke-preview-levels"></div>
 <div class="flow-step"><span class="mini-icon green"><i class="bi bi-check2-circle" aria-hidden="true"></i></span><div><h3 id="ke-preview-final">Final approval</h3><p class="note">Complete ERP posting before e-Invoice registration.</p></div></div></div>
 <div class="bar warn" style="margin:17px 0 0">Any rejection stops the sequence. Correct and submit a new request.</div></section>
 <section class="panel"><h2>Approval rules</h2><div class="facts"><div class="fact"><span>Routing</span><strong>Sequential</strong></div><div class="fact"><span>Maximum levels</span><strong>10</strong></div><div class="fact"><span>Existing requests</span><strong>Policy preserved</strong></div></div><p class="note">Disabling the policy does not waive existing pending requests.</p></section>
 </aside></div>
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=4" defer></script>
@endsection
