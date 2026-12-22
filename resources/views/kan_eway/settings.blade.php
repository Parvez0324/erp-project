@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-eway/eway.css') }}?v=enterprise-ui-2">
<div class="ke">
 <div class="breadcrumb-line">Integrations <span>/</span> <strong>e-Way Bills</strong></div>
 <div class="top"><div><h1>e-Way Bills</h1><p class="muted">Manage provider connections, dispatch policy and goods-movement documents.</p></div><span class="tag {{ $mode==='local'?'local_only':'' }}">{{ strtoupper($mode) }} environment</span></div>
 @include('kan_eway.nav')
 <div class="metrics">
 <div class="panel metric"><span class="mini-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><div><span>ERP locations configured</span><strong>{{ $configured }}</strong></div></div>
 <div class="panel metric"><span class="mini-icon green"><i class="bi bi-check2-circle" aria-hidden="true"></i></span><div><span>Enabled locations</span><strong>{{ $enabled }}</strong></div></div>
 <div class="panel metric"><span class="mini-icon purple"><i class="bi bi-truck" aria-hidden="true"></i></span><div><span>Supported jurisdiction</span><strong style="font-size:19px">India · GST</strong></div></div>
 </div>
 <section class="panel"><div class="section-head"><span class="mini-icon"><i class="bi bi-building" aria-hidden="true"></i></span><div><h2>Issuing location</h2><p class="muted">Configure each GST registration independently.</p></div></div>
 <form class="btnrow" method="GET" action="{{ route('kan.eway.settings') }}"><div><label for="ke-loc">Showroom / warehouse</label><select name="location" id="ke-loc">@forelse($locations as $k=>$label)<option value="{{ $k }}" {{ $key===$k?'selected':'' }}>{{ $label }}</option>@empty<option value="">No locations</option>@endforelse</select></div><button class="bt" type="submit">Load configuration</button></form></section>
 @if(!$key || empty($seller))
 <div class="bar warn">Save an India legal registration for this location in <a href="{{ route('kan.einvoice.settings',['location'=>$key]) }}">e-Invoicing settings</a> before configuring e-Way Bills.</div>
 @else
 <div class="layout"><div class="layout-main">
 <form method="POST" action="{{ route('kan.eway.save') }}" autocomplete="off">@csrf
 <input type="hidden" name="location" value="{{ $key }}"><input type="hidden" name="revision" value="{{ $row->revision??0 }}">
 <section class="panel" id="ke-connection"><div class="sethead"><h2>Connection details</h2><span class="tag {{ $row->connection_status??'not_verified' }}">{{ str_replace('_',' ',$row->connection_status??'Not verified') }}</span></div>
 <div class="grid kv-grid"><div class="kv"><span>Registered GSTIN</span><strong>{{ $seller['tax_id']??'Not configured' }}</strong></div><div class="kv"><span>Legal entity</span><strong>{{ $seller['name']??'Unknown' }}</strong></div><div class="kv"><span>Last connection test</span><strong>{{ $row->tested_at??'Not tested' }}</strong></div></div>
 <div class="switch-row" style="margin-top:14px"><div><strong>Enable e-Way Bills</strong><p class="note">Permit new bill preparation for this location.</p></div><label class="switch"><input type="hidden" name="enabled" value="0"><input type="checkbox" name="enabled" value="1" {{ old('enabled',$row->enabled??false)?'checked':'' }}> Enable</label></div>
 </section>
 <section class="panel" id="ke-credentials"><div class="section-head"><span class="mini-icon purple"><i class="bi bi-shield-lock" aria-hidden="true"></i></span><div><h2>Provider credentials</h2><p class="muted">Use the approved EWB adapter account, not your GST portal password.</p></div></div>
 <div class="grid"><div><label for="provider">Provider name</label><input id="provider" name="provider" value="{{ old('provider',$p['provider']??'') }}" maxlength="100" required></div>
 <div><label for="username">Configured username</label><input id="username" name="username" value="{{ old('username',$p['username']??'') }}" maxlength="100" required></div>
 <div><label for="sb">Sandbox bridge token</label><input type="password" id="sb" name="password" autocomplete="new-password" placeholder="{{ $hasSandbox?'Saved — leave blank to retain':'Enter token' }}"></div>
 <div><label for="prod">Production bridge token</label><input type="password" id="prod" name="password_confirmation" autocomplete="new-password" placeholder="{{ $hasProduction?'Saved — leave blank to retain':'Enter token' }}"></div></div>
 <div class="check-card" style="margin-top:14px"><label class="switch"><input type="hidden" name="confirmed" value="0"><input type="checkbox" name="confirmed" value="1" {{ old('confirmed',$p['confirmed']??false)?'checked':'' }}> Finance has confirmed authorised taxpayer/provider onboarding.</label></div></section>
 <section class="panel" id="ke-threshold"><div class="section-head"><span class="mini-icon amber"><i class="bi bi-speedometer2" aria-hidden="true"></i></span><div><h2>Configure threshold</h2><p class="muted">ERP advisory only, not a statutory exemption.</p></div></div><div class="grid"><div><label for="threshold">Consignment value alert (INR)</label><input type="number" min="0" max="100000000" step="1" name="threshold" id="threshold" value="{{ old('threshold',$row->threshold??50000) }}" required></div><div class="bar" style="margin:0">General reference: ₹50,000. State-specific rules, exemptions and special movements must be reviewed by finance.</div></div></section>
 <div class="form-footer"><p class="note">Save then test the current environment.</p><button class="bt primary" type="submit"><i class="bi bi-floppy" aria-hidden="true"></i> Save configuration</button></div></form>
 @if($row)<section class="panel" id="ke-management"><h2>Connection management</h2><div class="actions">
 <form method="POST" action="{{ route('kan.eway.test') }}">@csrf<input type="hidden" name="location" value="{{ $key }}"><button class="bt" type="submit">Test saved connection</button></form>
 @if($row->enabled)<form method="POST" action="{{ route('kan.eway.disable') }}">@csrf<input type="hidden" name="location" value="{{ $key }}"><button class="bt danger" type="submit">Disable new submissions</button></form>@endif
 </div><p class="note">Disabling does not cancel any existing bill or remove its history.</p></section>@endif
 </div><aside>
 <nav class="section-nav" aria-label="Configuration sections"><h2>Configuration sections</h2><a href="#ke-connection">Connection details</a><a href="#ke-credentials">Provider credentials</a><a href="#ke-threshold">Threshold settings</a>@if($row)<a href="#ke-management">Connection management</a>@endif</nav>
 <section class="panel"><h2>Generate a new bill</h2><div class="workflow">
 <div class="flow-step"><span class="mini-icon">1</span><div><h3>Select approved invoice</h3><p class="note">Goods invoice and issuing location.</p></div></div>
 <div class="flow-step"><span class="mini-icon">2</span><div><h3>Part A · invoice details</h3><p class="note">Confirm buyer, goods and value.</p></div></div>
 <div class="flow-step"><span class="mini-icon purple">3</span><div><h3>Part B · transport</h3><p class="note">Distance, vehicle and transporter.</p></div></div>
 <div class="flow-step"><span class="mini-icon green">4</span><div><h3>Submit and reconcile</h3><p class="note">Record actual provider evidence.</p></div></div></div>
 <a class="bt primary" style="margin-top:18px" href="{{ route('kan.eway.invoices') }}">Select invoice <i class="bi bi-arrow-right" aria-hidden="true"></i></a></section>
 <section class="panel"><h2>Associate an existing bill</h2><p class="muted">Use a 12-digit e-Way Bill number and verify its original invoice, taxpayer and status with the provider.</p><a class="bt" href="{{ route('kan.eway.invoices') }}">Associate from invoice</a></section>
 <section class="panel"><h2>Current scope</h2><div class="facts"><div class="fact"><span>Documents</span><strong>Approved goods invoices</strong></div><div class="fact"><span>Movement</span><strong>Domestic road</strong></div><div class="fact"><span>Mode</span><strong>{{ strtoupper($mode) }}</strong></div></div></section>
 </aside></div>
 @endif
</div>
@endsection
