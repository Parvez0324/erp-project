@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=4">
<div class="ke">
 <div class="breadcrumb-line">Integrations <span aria-hidden="true">/</span> <strong>e-Invoicing</strong></div>
 <div class="top"><div><h1>Regional configuration</h1><p class="muted">Configure legal registrations and authorised service providers by ERP location.</p></div><span class="tag {{ $mode==='local'?'local_only':'' }}">{{ strtoupper($mode) }} environment</span></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="country-row">
 @foreach(['IN'=>'India','AE'=>'United Arab Emirates'] as $code=>$label)
 <section class="panel country-card"><span class="mini-icon {{ $code==='AE'?'green':'' }}"><i class="bi {{ $code==='IN'?'bi-bank':'bi-globe2' }}" aria-hidden="true"></i></span><div class="country-main"><h2>{{ $label }}</h2>
 <p class="muted">{{ $code==='IN'?'GST · IRP / GSP · INR':'VAT · Accredited ASP · AED' }}</p>
 <div class="country-count"><strong>{{ $rows->where('country',$code)->where('enabled',true)->count() }}</strong> enabled locations <span>· {{ $rows->where('country',$code)->count() }} configured</span></div></div>
 </section>@endforeach
 </div>
 @if($mode==='local')<div class="bar warn"><strong>Local simulation</strong> — No IRP or ASP connectivity is claimed and no real IRN is generated.</div>@endif
 <div class="panel"><div class="section-head"><span class="mini-icon"><i class="bi bi-building" aria-hidden="true"></i></span><div><h2>Issuing location</h2><p class="muted">Select an ERP location to manage its tax registration.</p></div></div><form method="GET" action="{{ route('kan.einvoice.settings') }}" class="btnrow"><div ><label for="ke-loc">ERP showroom / warehouse</label><select name="location" id="ke-loc">@forelse($locations as $k=>$label)<option value="{{ $k }}" {{ $key===$k?'selected':'' }}>{{ $label }}</option>@empty<option value="">No locations found</option>@endforelse</select></div><button class="bt" type="submit" >Load configuration</button></form></div>

 @if($key)
 <div class="layout"><div class="layout-main">
 <form method="POST" action="{{ route('kan.einvoice.settings.save') }}" id="ke-provider-form" autocomplete="off">@csrf<input type="hidden" name="location" value="{{ $key }}"><input type="hidden" name="revision" value="{{ $row->revision??0 }}">

 <section class="panel"><div class="sethead"><h2>Configuration · {{ $locations[$key] }}</h2><span class="tag {{ $row && $row->enabled?'approved':'disabled' }}">{{ $row && $row->enabled?'Enabled':'Disabled' }}</span></div>
 <div class="switch-row"><div><strong>New e-Invoice submissions</strong><p class="note">Enable or disable submissions for this issuing location.</p></div><label class="switch"><input type="hidden" name="enabled" value="0"><input type="checkbox" name="enabled" value="1" {{ old('enabled',$row->enabled??false)?'checked':'' }}><span>Enable</span></label></div>
 <div class="grid" style="margin-top:16px"><div><label for="ke-country">Jurisdiction</label><select id="ke-country" name="country" required><option value="IN" {{ old('country',$profile['country']??'IN')==='IN'?'selected':'' }}>India — INR</option><option value="AE" {{ old('country',$profile['country']??'IN')==='AE'?'selected':'' }}>UAE — AED</option></select></div><div><label for="ke-start">E-invoice generation start date</label><input id="ke-start" type="date" name="start_date" value="{{ old('start_date',$row->start_date??'') }}"></div></div>
 </section>
 <section class="panel"><div class="section-head"><span class="mini-icon"><i class="bi bi-bank" aria-hidden="true"></i></span><div><h2>Legal registration</h2><p class="muted">Taxpayer identity and jurisdiction-specific details.</p></div></div><div class="grid">
 @foreach(['name'=>'Registered legal name','tax_id'=>'GSTIN / TRN','address'=>'Registered address','city'=>'City'] as $k=>$label)
 <div class="{{ $k==='address'?'span-all':'' }}"><label for="ke-{{ $k }}">{{ $label }}</label><input id="ke-{{ $k }}" name="{{ $k }}" value="{{ old($k,$profile[$k]??'') }}" {{ $k==='provider_username'?'':'required' }} maxlength="{{ $k==='tax_id'?'15':'100' }}"></div>@endforeach
 <div data-ke-country="IN"><label for="ke-state_code">GST state code</label><input id="ke-state_code" name="state_code" maxlength="2" value="{{ old('state_code',$profile['state_code']??'') }}" data-ke-required></div>
 <div data-ke-country="IN"><label for="ke-postal_code">PIN code</label><input id="ke-postal_code" name="postal_code" maxlength="6" value="{{ old('postal_code',$profile['postal_code']??'') }}" data-ke-required></div>
 <div data-ke-country="IN"><label for="ke-aato">India reporting threshold (AATO ≥ ₹10 crore)</label><select name="aato_10crore_or_more" id="ke-aato" data-ke-required><option value="">Confirm applicability</option><option value="1" {{ (string)old('aato_10crore_or_more',isset($profile['aato_10crore_or_more'])?(int)$profile['aato_10crore_or_more']:'')==='1'?'selected':'' }}>Yes</option><option value="0" {{ (string)old('aato_10crore_or_more',isset($profile['aato_10crore_or_more'])?(int)$profile['aato_10crore_or_more']:'')==='0'?'selected':'' }}>No</option></select></div>
 @foreach(['emirate'=>'Emirate','endpoint_id'=>'Peppol endpoint identifier','endpoint_scheme'=>'Endpoint scheme'] as $k=>$label)
 <div data-ke-country="AE"><label for="ke-{{ $k }}">{{ $label }}</label><input id="ke-{{ $k }}" name="{{ $k }}" value="{{ old($k,$profile[$k]??'') }}" data-ke-required maxlength="100"></div>@endforeach

 </div></section>
 <section class="panel"><div class="section-head"><span class="mini-icon purple"><i class="bi bi-shield-lock" aria-hidden="true"></i></span><div><h2>Provider bridge credentials</h2><p class="muted">Configure the authorised provider connection.</p></div></div>
 <div class="bar">Endpoints are controlled by the ERP deployment administrator. Enter the KAN bridge token, not your GST or EmaraTax login password. Only the selected provider adapter may hold statutory API credentials.</div>
 <div class="grid">
 @foreach(['provider_name'=>'Provider name','provider_username'=>'Configured account / username'] as $k=>$label)
 <div><label for="ke-{{ $k }}">{{ $label }}</label><input id="ke-{{ $k }}" name="{{ $k }}" value="{{ old($k,$profile[$k]??'') }}" {{ $k==='provider_username'?'':'required' }} maxlength="{{ $k==='tax_id'?'15':'100' }}"></div>@endforeach <div><label for="ke-sandbox-token">Sandbox bridge token</label><input id="ke-sandbox-token" name="password" type="password" autocomplete="new-password" placeholder="{{ $hasSandbox?'Saved securely — leave blank to keep':'Enter token' }}"></div>
 <div><label for="ke-production-token">Production bridge token</label><input id="ke-production-token" name="password_confirmation" type="password" autocomplete="new-password" placeholder="{{ $hasProduction?'Saved securely — leave blank to keep':'Enter token' }}"></div>
 
 </div></section>
 <section class="panel"><h2>Finance verification</h2><div class="check-card"><label class="switch"><input type="hidden" name="mandatory_confirmed" value="0"><input type="checkbox" name="mandatory_confirmed" value="1" {{ old('mandatory_confirmed',$profile['mandatory_confirmed']??false)?'checked':'' }}>Registration, scope and provider onboarding verified by finance</label>
</div></section>
 <div class="form-footer"><p class="note">Save changes, then test the saved connection.</p><button class="bt primary" type="submit"><i class="bi bi-floppy" aria-hidden="true"></i> Save / Reconfigure</button></div>
 </form>
 @if($row)<section class="panel"><div class="sethead"><h2>Connection management</h2><span class="tag {{ $row->connection_status }}">{{ str_replace('_',' ',$row->connection_status) }}</span></div><p class="muted">{{ $row->tested_mode?'Last test '.$row->tested_mode.' · '.$row->tested_at:'No verified connection' }}</p><div class="actions"><form method="POST" action="{{ route('kan.einvoice.settings.test') }}">@csrf<input type="hidden" name="location" value="{{ $key }}"><button class="bt" type="submit">Test saved connection</button></form>
 @if($row->enabled)<form method="POST" action="{{ route('kan.einvoice.settings.disable') }}">@csrf<input type="hidden" name="location" value="{{ $key }}"><button class="bt danger" type="submit">Disable new submissions</button></form>@endif
 </div><p class="note">Disabling preserves all sent records and provider credentials for reconciliation; it does not cancel invoices or remove statutory obligations.</p></section>@endif

 </div><aside>
 <section class="panel"><h2>Approved endpoint availability</h2><p class="note">Deployment configuration only; availability does not indicate a verified connection.</p><div class="facts">
 @foreach(['IN'=>'India','AE'=>'UAE'] as $region=>$regionLabel)
 @foreach(['sandbox'=>'Sandbox','production'=>'Production'] as $environment=>$environmentLabel)
 <div class="fact"><span>{{ $regionLabel }} · {{ $environmentLabel }}</span><span class="tag {{ !empty($urls[$region][$environment])?'configured':'disabled' }}">{{ !empty($urls[$region][$environment])?'Configured':'Not configured' }}</span></div>
 @endforeach @endforeach
 </div></section>
 <section class="panel" data-ke-flow-panel>
 <h2>Submission workflow</h2>
 <div data-ke-flow="IN"><p class="note" style="margin-bottom:16px">India · IRP / GSP</p><div class="workflow">
 <div class="flow-step"><span class="mini-icon"><i class="bi bi-check2-square" aria-hidden="true"></i></span><div><h3>Approved invoice</h3><p class="note">Complete internal review and ERP posting.</p></div></div>
 <div class="flow-step"><span class="mini-icon"><i class="bi bi-file-earmark-code" aria-hidden="true"></i></span><div><h3>Validate GST JSON</h3><p class="note">Review taxpayer and classification data.</p></div></div>
 <div class="flow-step"><span class="mini-icon purple"><i class="bi bi-cloud-upload" aria-hidden="true"></i></span><div><h3>Push to IRP / GSP</h3><p class="note">Submit through the authorised provider.</p></div></div>
 <div class="flow-step"><span class="mini-icon green"><i class="bi bi-patch-check" aria-hidden="true"></i></span><div><h3>IRN + signed evidence</h3><p class="note">Reconcile registration status.</p></div></div>
 </div><p class="flow-caption">Cancellation requires an eligible active IRN inside the statutory time window and provider checks. The legal PDF/QR integration and credit/debit note workflow remain a follow-on release.</p></div>
 <div data-ke-flow="AE"><p class="note" style="margin-bottom:16px">UAE · Accredited ASP</p><div class="workflow">
 <div class="flow-step"><span class="mini-icon"><i class="bi bi-check2-square" aria-hidden="true"></i></span><div><h3>Approved invoice</h3><p class="note">Complete internal review and ERP posting.</p></div></div>
 <div class="flow-step"><span class="mini-icon"><i class="bi bi-file-earmark-code" aria-hidden="true"></i></span><div><h3>Prepare structured data</h3><p class="note">Review TRN and Peppol identifiers.</p></div></div>
 <div class="flow-step"><span class="mini-icon purple"><i class="bi bi-cloud-upload" aria-hidden="true"></i></span><div><h3>ASP / PINT-AE</h3><p class="note">Provider validates and exchanges data.</p></div></div>
 <div class="flow-step"><span class="mini-icon green"><i class="bi bi-patch-check" aria-hidden="true"></i></span><div><h3>Buyer delivery + FTA status</h3><p class="note">Track actual acknowledgements.</p></div></div>
 </div><p class="flow-caption">UAE does not use India's IRN. Corrections require the appropriate tax credit-note workflow. Purchase/inbound electronic invoice processing is not enabled in this release.</p></div>
 </section></aside></div>
 @endif
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=4" defer></script>
@endsection
