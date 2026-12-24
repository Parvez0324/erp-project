@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-workflow/workflow.css') }}">
<link rel="stylesheet" href="{{ asset('kan-workflow/settings-v2.css') }}?v=2">
@php
  $shared = $module === 'purchase_bills';
  $enabled = (bool)old('enabled', $p->enabled);
  $icons = ['purchase_orders'=>'bi-bag','expenses'=>'bi-receipt','purchase_bills'=>'bi-file-earmark-text','vendor_payments'=>'bi-credit-card','sales_orders'=>'bi-cart','sales_invoices'=>'bi-file-earmark-text','credit_notes'=>'bi-file-earmark-minus','journal_entries'=>'bi-journal-bookmark','stock_adjustments'=>'bi-box-seam'];
@endphp
<div class="kw kw-v2">
  <header class="kw-top">
    <div><nav aria-label="Breadcrumb"><span class="kw-crumb"><i class="bi bi-gear" aria-hidden="true"></i> Settings</span><span aria-hidden="true"> / </span> Approval Workflows</nav><h1>Approval Workflows</h1><p>Configure transaction approval policies across your organization.</p></div>
    <div class="kw-actions">
      <a class="kw-btn kw-queue-link" href="{{ route('kan.workflow.queue') }}"><i class="bi bi-inbox" aria-hidden="true"></i> My Approvals</a>
      @unless($shared)
      <a class="kw-btn" data-discard href="{{ route('kan.workflow.settings',['module'=>$module]) }}">Discard</a>
      <button class="kw-btn kw-primary" type="submit" form="kw-policy"><i class="bi bi-check2" aria-hidden="true"></i> Save Changes</button>
      @endunless
    </div>
  </header>
  @include('kan_workflow.alerts')
  <div class="kw-layout">
    <aside class="kw-card kw-modules" aria-label="Approval modules">
      <h2>Approval modules</h2>
      <div class="kw-search-wrap"><i class="bi bi-search" aria-hidden="true"></i><input type="search" id="kw-search" placeholder="Search modules…" aria-label="Search approval modules"></div>
      @foreach($groups as $group=>$items)
      <div data-module-group><h3>{{ $group }}</h3>
        @foreach($items as $key=>$label)
        @php
          $state = $key==='purchase_bills'?'Shared':(!$policies[$key]->connected?'Draft only':($policies[$key]->enabled?'Enabled':'Disabled'));
        @endphp
        <a data-module="{{ strtolower($label) }}" class="kw-module {{ $module===$key?'selected':'' }}" href="{{ route('kan.workflow.settings',['module'=>$key]) }}" @if($module===$key) aria-current="page" @endif>
          <span class="kw-module-name"><i class="bi {{ $icons[$key]??'bi-diagram-3' }}" aria-hidden="true"></i><span>{{ $label }}</span></span>
          <span class="kw-state {{ $state==='Enabled'?'on':($state==='Draft only'?'draft':'') }}"><i></i>{{ $state }}</span>
        </a>
        @endforeach
      </div>
      @endforeach
      <p id="kw-no-modules" hidden>No matching modules.</p>
    </aside>
    <main class="kw-card kw-config">
      <div class="kw-policy-head kw-flex">
        <div class="kw-policy-title"><span class="kw-module-icon"><i class="bi {{ $icons[$module]??'bi-diagram-3' }}" aria-hidden="true"></i></span><div><h2>{{ $names[$module] }} Approval</h2><p>Policy version {{ $p->version }}</p></div></div>
        @unless($shared)
        <label class="kw-toggle">
          <input type="checkbox" value="1" id="kw-enabled" {{ $enabled?'checked':'' }} {{ !$p->connected?'disabled':'' }}>
          <span class="kw-toggle-track" aria-hidden="true"></span><span id="kw-enabled-label">{{ !$p->connected?'Draft only':($enabled?'Enabled':'Disabled') }}</span>
        </label>
        @endunless
      </div>
      @if($shared)
        <div class="kw-note"><i class="bi bi-info-circle" aria-hidden="true"></i> Purchase Bills and Purchase Orders share a purchase record and approval policy in this ERP.</div>
        <a class="kw-btn kw-primary" href="{{ route('kan.workflow.settings',['module'=>'purchase_orders']) }}">Configure Purchase Orders <span aria-hidden="true">→</span></a>
      @else
      <form method="POST" action="{{ route('kan.workflow.save',$module) }}" id="kw-policy" novalidate>
        @csrf
        <input type="hidden" name="version" value="{{ $p->version }}">
        {{-- The visible checkbox is synchronized to this single canonical form value. --}}
        <input type="hidden" name="enabled" value="{{ $enabled?1:0 }}" id="kw-enabled-value">
        <div class="kw-meta"><div><span>Trigger</span><strong><i class="bi bi-send" aria-hidden="true"></i> On submission</strong></div><div><span>Approval mode (selected rule)</span><strong id="kw-mode">—</strong></div><div><span>Approver assignment</span><strong>Named users · sequential</strong></div></div>
        @if(!$p->connected)<div class="kw-note warning"><strong>Draft configuration.</strong> Transaction integration is required before approval can be enabled.</div>@endif
        @if(in_array($module,['purchase_orders','expenses']))<p class="kw-help">Final approval unlocks administrator posting. Conditional rules require a verified currency.</p>@endif
        @if($module==='purchase_orders')<p class="kw-help">Rule amounts use purchase exposure: the higher of saved payable or verified gross line value plus charges (before discounts).</p>@endif
        @if($module==='sales_invoices')<p class="kw-help">Existing e-Invoicing approvals, history and statutory submission checks are retained. Currency rules require a verified issuing profile.</p>@endif
        <section class="kw-section" aria-labelledby="kw-rules-heading">
          <div class="kw-section-heading kw-flex"><div><h2 id="kw-rules-heading">Approval rules</h2><p>First match wins. Keep one final Any currency fallback when enabled.</p></div><button class="kw-btn" type="button" id="kw-add-rule">＋ Add rule</button></div>
          <div class="kw-rule-table-wrap">
            <table class="kw-rule-table">
              <thead><tr><th scope="col">Rule</th><th scope="col">Currency / amount</th><th scope="col">Levels</th><th scope="col">Priority</th><th scope="col">Status</th><th scope="col"><span class="kw-sr">Edit</span></th></tr></thead>
              <tbody id="kw-rule-rows"></tbody>
            </table>
            <div class="kw-empty" id="kw-empty" hidden>No approval rules yet. Add a rule to configure approvers.</div>
          </div>
          <div id="kw-client-error" class="kw-note warning" role="alert" hidden></div>
          <div id="kw-rules">
            @foreach((array)old('rules',$rules) as $i=>$rule)
              @if(!is_array($rule)) @continue @endif
              @include('kan_workflow.rule',['rule'=>$rule,'i'=>$i])
            @endforeach
          </div>
          <template id="kw-rule-template">@include('kan_workflow.rule',['rule'=>['name'=>'','currency'=>'ANY','min'=>null,'max'=>null,'levels'=>[]],'i'=>'__RULE__'])</template>
          <template id="kw-level-template">@include('kan_workflow.level_v2',['uid'=>null,'i'=>'__RULE__','l'=>1])</template>
        </section>
        <section class="kw-section kw-controls">
          <h2>Workflow controls</h2>
          <div class="kw-control-grid">
            <label class="kw-check"><input type="hidden" name="allow_self" value="1"><input type="checkbox" name="allow_self" value="0" {{ !old('allow_self',$p->allow_self)?'checked':'' }}><span><strong>Prevent self-approval</strong><small>Require another user to approve.</small></span></label>
            <div class="kw-fixed-control"><span class="kw-fixed-check" aria-hidden="true">✓</span><span><strong>Rejection reason required</strong><small>Always enforced by the workflow engine.</small></span></div>
          </div>
          <div class="kw-note kw-policy-note"><i class="bi bi-info-circle" aria-hidden="true"></i><span>New submissions use the saved policy. Existing requests retain their original assignments. Disabling approval does not waive pending, rejected or stale requests.</span></div>
        </section>
      </form>
      <noscript><div class="kw-note warning">Enable JavaScript to edit and save rules safely.</div><style>.kw-v2 button[form="kw-policy"]{display:none}</style></noscript>
      @endif
    </main>
  </div>
</div>
<script src="{{ asset('kan-workflow/workflow.js') }}?v=2" defer></script>
@endsection
