@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=enterprise-ui-9">
@php
    $sameCountry=$country===$savedCountry;
    $active=$sameCountry && $row && $row->enabled;
    $ae=$country==='AE';
    $legacy=$ae && $sameCountry && $row && !isset($profile['uae_profile_version']);
    $vat=old('vat_status',$profile['vat_status']??'registered');
    $tax=old('tax_id',($ae && $vat==='not_registered')?'':($profile['tax_id']??''));
    $tin=old('tin',$profile['tin']??(preg_match('/^\d{15}$/D',(string)($profile['tax_id']??''))?substr($profile['tax_id'],0,10):''));
    $entity=old('entity_type',$profile['entity_type']??'');
    $revenue=old('revenue_band',$profile['revenue_band']??'');
    $phase=\App\Kan\EInvoice\UaeProfile::phase($entity,$revenue);
@endphp
<div class="ke ke-settings">
 <div class="top">
  <div>
   <div class="breadcrumb-line">Integrations <span>/</span> <strong>e-Invoicing</strong></div>
   <div class="ke-head-title-row"><h1>e-Invoicing</h1><p class="muted">Manage issuing locations, taxpayer identities and regional integrations.</p></div>
  </div>
  <div class="header-actions"><span class="tag {{ $mode==='local'?'pending':'' }}">{{ ucfirst(strtolower($mode)) }} Environment</span></div>
 </div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 @if($mode==='local')<div class="bar warn"><i class="bi bi-info-circle-fill" aria-hidden="true"></i><div>Local simulation · No invoices are transmitted to an IRP, ASP or tax authority.</div></div>@endif

 {{-- Combined 3-column Overview + Issuing Location Strip --}}
 <div class="ke-top-strip">
  @foreach(['IN'=>'India','AE'=>'United Arab Emirates'] as $code=>$label)
  <div class="panel country-card {{ $country===$code?'ke-selected':'' }}">
   <div class="ke-country-head"><strong>{{ $label }}</strong><span class="ke-currency">{{ $code==='IN'?'INR':'AED' }}</span></div>
   <div class="ke-country-foot">
    <p class="muted">{{ $code==='IN'?'GST · Invoice Registration Portal':'VAT · ASP / Peppol' }}</p>
    <div class="ke-stat"><strong>{{ $rows->where('country',$code)->where('enabled',true)->count() }}</strong> enabled <span>· {{ $rows->where('country',$code)->count() }} configured</span></div>
   </div>
  </div>
  @endforeach
  <div class="panel ke-location">
   <form method="GET" action="{{ route('kan.einvoice.settings') }}" class="btnrow">
    <div class="ke-grow"><label for="ke-loc">Issuing location</label><select name="location" id="ke-loc">@forelse($locations as $k=>$label)<option value="{{ $k }}" {{ $key===$k?'selected':'' }}>{{ $label }}</option>@empty<option value="">No locations found</option>@endforelse</select></div>
    <button class="bt primary" type="submit">Load</button>
   </form>
  </div>
 </div>

 @if($key)
 {{-- Compact Horizontal Jump Bar (replaces bulky left sidebar to unlock 3-col grids) --}}
 <nav class="ke-jump-nav" aria-label="Configuration sections">
  <div class="ke-jump-links">
   <span class="ke-jump-title">Configuration</span>
   <span class="ke-jump-loc">· {{ $locations[$key] }}</span>
   <a href="#ke-section-region">Jurisdiction</a>
   <a href="#ke-section-enable">Activation</a>
   <a href="#ke-section-tax">Taxpayer</a>
   @if($ae)<a href="#ke-section-mandate">Mandate</a><a href="#ke-section-onboard">Onboarding</a>@endif
   <a href="#ke-section-bridge">Bridge</a>
   <a href="#ke-section-save">Save</a>
  </div>
  <span class="tag {{ $active?'approved':'pending' }}">{{ $active?'Enabled':'Disabled' }}</span>
 </nav>

 <div class="ke-config">
  <form method="POST" action="{{ route('kan.einvoice.settings.save') }}" id="ke-provider-form" autocomplete="off">
   @csrf
   <input type="hidden" name="location" value="{{ $key }}"><input type="hidden" name="revision" value="{{ $row->revision??0 }}"><input type="hidden" name="country" value="{{ $country }}">

   {{-- Row 1: Jurisdiction + Activation side by side --}}
   <div class="ke-split-2">
    <div class="ke-section ke-region" id="ke-section-region">
     <div class="ke-heading"><div><h3>Jurisdiction</h3><p class="note">Select tax regime for this location.</p></div></div>
     <div class="ke-jurisdiction" aria-label="Jurisdiction">
      <a class="{{ !$ae?'chosen':'' }}" href="{{ route('kan.einvoice.settings',['location'=>$key,'country'=>'IN']) }}" @if(!$ae) aria-current="page" @endif><strong>India</strong><small>INR · GST / IRP</small></a>
      <a class="{{ $ae?'chosen':'' }}" href="{{ route('kan.einvoice.settings',['location'=>$key,'country'=>'AE']) }}" @if($ae) aria-current="page" @endif><strong>United Arab Emirates</strong><small>AED · VAT / ASP</small></a>
     </div>
     @if(!$sameCountry && $row)<p class="note" style="margin-top:6px">Viewing a different jurisdiction. Saving replaces this location's regional profile if no conflicting external records exist. Existing credentials are not reused.</p>@endif
     @if($legacy)<div class="bar warn" style="margin-top:6px;margin-bottom:0">Existing UAE profile needs review. Confirm TIN, VAT status, legal registration, rollout phase and ASP onboarding before new submissions.</div>@endif
    </div>

    <div class="ke-section" id="ke-section-enable">
     <div class="ke-heading">
      <div><h3>Enable e-Invoicing</h3><p class="note">Allow new eligible invoices on or after the start date.</p></div>
      <label class="ke-toggle"><input type="hidden" name="enabled" value="0"><input type="checkbox" name="enabled" value="1" {{ old('enabled',$legacy?false:$active)?'checked':'' }}><span class="ke-knob"></span><span class="sr-only">Enable e-Invoicing</span></label>
     </div>
     <div class="ke-fields">
      <div><label for="ke-start">ERP generation start date</label><input id="ke-start" type="date" name="start_date" value="{{ old('start_date',$sameCountry?($row->start_date??''):'') }}"><small>Operational date; does not change statutory deadlines.</small></div>
      <div><label>Currency</label><div class="ke-readonly">{{ $ae?'AED · UAE dirham':'INR · Indian rupee' }}</div></div>
     </div>
    </div>
   </div>

   {{-- Row 2: Taxpayer registration (3-column compact matrix!) --}}
   @if($ae)
   <div class="ke-section" id="ke-section-tax">
    <div class="ke-heading"><div><h3>UAE taxpayer registration</h3><p class="note">Use the issuing entity's registered details in EmaraTax.</p></div><span class="tag">Federal Tax Authority</span></div>
    <div class="ke-fields ke-cols-3">
     <div class="ke-wide"><label for="ke-name">Registered legal name <em>*</em></label><input id="ke-name" name="name" maxlength="100" required value="{{ old('name',$profile['name']??'') }}"></div>
     <div><label for="ke-vat">VAT registration status <em>*</em></label><select name="vat_status" id="ke-vat" required><option value="registered" {{ $vat==='registered'?'selected':'' }}>VAT registered</option><option value="not_registered" {{ $vat==='not_registered'?'selected':'' }}>Not VAT registered</option></select><small>Non-VAT setup saves but cannot send invoices.</small></div>
     <div><label for="ke-tin">Tax Identification Number (TIN) <em>*</em></label><input id="ke-tin" name="tin" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required value="{{ $tin }}" placeholder="10-digit FTA identifier"><small>Verify with EmaraTax.</small></div>
     <div><label for="ke-taxid">VAT Tax Registration Number (TRN)</label><input id="ke-taxid" name="tax_id" inputmode="numeric" maxlength="15" pattern="[0-9]{15}" value="{{ $tax }}" placeholder="15-digit VAT TRN"><small>Required if VAT registered.</small></div>
     <div><label for="ke-emirate">Emirate <em>*</em></label><select id="ke-emirate" name="emirate" required><option value="">Select emirate</option>@foreach(\App\Kan\EInvoice\UaeProfile::EMIRATES as $em)<option value="{{ $em }}" {{ old('emirate',$profile['emirate']??'')===$em?'selected':'' }}>{{ $em }}</option>@endforeach</select></div>
     <div class="ke-wide"><label for="ke-address">Registered address <em>*</em></label><input id="ke-address" name="address" required maxlength="100" value="{{ old('address',$profile['address']??'') }}"></div>
     <div><label for="ke-city">City / locality <em>*</em></label><input id="ke-city" name="city" required maxlength="100" value="{{ old('city',$profile['city']??'') }}"></div>
     <div><label>Country code</label><div class="ke-readonly">AE · United Arab Emirates</div></div>
     <div><label for="ke-reg-type">Legal registration type <em>*</em></label><select name="legal_registration_type" id="ke-reg-type" required><option value="">Select identification type</option>@foreach(\App\Kan\EInvoice\UaeProfile::REGISTRATION_TYPES as $v=>$label)<option value="{{ $v }}" {{ old('legal_registration_type',$profile['legal_registration_type']??'')===$v?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
     <div><label for="ke-reg-id">Legal registration number <em>*</em></label><input id="ke-reg-id" name="legal_registration_id" maxlength="100" required value="{{ old('legal_registration_id',$profile['legal_registration_id']??'') }}"></div>
     <div><label for="ke-authority">Licence issuing authority</label><input id="ke-authority" name="registration_authority" maxlength="100" value="{{ old('registration_authority',$profile['registration_authority']??'') }}"><small>Required for trade/commercial licence.</small></div>
     <div><label for="ke-passport">Passport issuing country</label><input id="ke-passport" name="passport_country" maxlength="2" pattern="[A-Z]{2}" value="{{ old('passport_country',$profile['passport_country']??'') }}" placeholder="ISO 2-letter code"><small>Required only for passport registration.</small></div>
    </div>
   </div>

   {{-- Row 2b (UAE): Mandate & Rollout + Peppol & ASP Onboarding side-by-side --}}
   <div class="ke-split-2">
    <div class="ke-section" id="ke-section-mandate">
     <div class="ke-heading"><div><h3>Mandate &amp; rollout</h3><p class="note">Finance's scope and implementation phase assessment.</p></div></div>
     <div class="ke-fields">
      <div><label for="ke-entity">Entity type <em>*</em></label><select name="entity_type" id="ke-entity" required><option value="">Select type</option><option value="business" {{ $entity==='business'?'selected':'' }}>Business / person</option><option value="government" {{ $entity==='government'?'selected':'' }}>Government entity</option></select></div>
      <div><label for="ke-revenue">Annual revenue band <em>*</em></label><select name="revenue_band" id="ke-revenue" required><option value="">Select band</option>@foreach(['ge_50m'=>'AED 50 million or more','lt_50m'=>'Below AED 50 million','na'=>'Not applicable (government)','review'=>'Pending finance review'] as $v=>$label)<option value="{{ $v }}" {{ $revenue===$v?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
      <div class="ke-wide"><label for="ke-scope">Transaction scope <em>*</em></label><select id="ke-scope" name="scope_status" required><option value="">Select scope assessment</option>@foreach(['in_scope'=>'In scope — business / government transactions','b2c_only'=>'Exclusively B2C','review'=>'Review required / specific exclusions'] as $v=>$label)<option value="{{ $v }}" {{ old('scope_status',$profile['scope_status']??'')===$v?'selected':'' }}>{{ $label }}</option>@endforeach</select><small>Exclusions (incl. same-tax-group) must be assessed per transaction.</small></div>
     </div>
     <div class="ke-deadlines" id="ke-deadlines"><div><small>ASP appointment deadline</small><strong id="ke-appoint">{{ $phase?$phase['appoint']:'Select entity and revenue band' }}</strong></div><div><small>Mandatory implementation</small><strong id="ke-implement">{{ $phase?$phase['implement']:'Select entity and revenue band' }}</strong></div></div>
     <details><summary>View implementation phases</summary><div class="scroll"><table><thead><tr><th>In-scope entity</th><th>Appoint ASP</th><th>Implement</th></tr></thead><tbody><tr><td>Business ≥ AED 50m</td><td>30 Oct 2026</td><td>1 Jan 2027</td></tr><tr><td>Business below AED 50m</td><td>31 Mar 2027</td><td>1 Jul 2027</td></tr><tr><td>Government</td><td>31 Mar 2027</td><td>1 Oct 2027</td></tr></tbody></table></div><p class="note" style="margin-top:6px">MD 244/2025 as amended by MD 66/2026. The pilot began 1 July 2026. Newly established in-scope entities and specific exceptions require separate review.</p></details>
    </div>

    <div class="ke-section" id="ke-section-onboard">
     <div class="ke-heading"><div><h3>Peppol &amp; ASP onboarding</h3><p class="note">MoF-accredited provider via EmaraTax.</p></div><a href="https://mof.gov.ae/en/about-us/initiatives/einvoicing/" target="_blank" rel="noopener noreferrer" class="ke-link">Official guidance ↗</a></div>
     <div class="ke-fields">
      <div><label>Electronic address scheme</label><div class="ke-readonly">0235 · UAE TIN</div></div>
      <div><label>Peppol participant ID</label><div class="ke-readonly" id="ke-participant">0235:{{ $tin?:'—' }}</div><small>Derived from verified TIN.</small></div>
      <div><label for="ke-provider">Accredited Service Provider</label><input id="ke-provider" name="provider_name" maxlength="100" value="{{ old('provider_name',$profile['provider_name']??'') }}" placeholder="Contracted ASP legal name"></div>
      <div><label for="ke-onboard">EmaraTax / ASP onboarding <em>*</em></label><select name="onboarding_status" id="ke-onboard" required><option value="">Select status</option>@foreach(['not_started'=>'Not started','in_progress'=>'Onboarding in progress','onboarded'=>'Onboarding completed'] as $v=>$label)<option value="{{ $v }}" {{ old('onboarding_status',$profile['onboarding_status']??'')===$v?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
      <div><label for="ke-account">ASP account ref / username</label><input id="ke-account" name="provider_username" maxlength="100" value="{{ old('provider_username',$profile['provider_username']??'') }}"></div>
      <div><label>Document specification</label><div class="ke-readonly">PINT-AE · Peppol billing</div></div>
     </div>
    </div>
   </div>
   @else
   <div class="ke-section" id="ke-section-tax">
    <div class="ke-heading"><div><h3>India taxpayer registration</h3><p class="note">Registered GST entity, issuing location and IRP / GSP provider details.</p></div><span class="tag">GST / IRP</span></div>
    <div class="ke-fields ke-cols-3">
     @foreach(['name'=>'Registered legal name','tax_id'=>'GSTIN','address'=>'Registered address','city'=>'City','state_code'=>'GST state code','postal_code'=>'PIN code'] as $k=>$label)
     <div><label for="ke-{{ $k }}">{{ $label }} <em>*</em></label><input id="ke-{{ $k }}" name="{{ $k }}" maxlength="{{ ['tax_id'=>15,'state_code'=>2,'postal_code'=>6][$k]??100 }}" required value="{{ old($k,$profile[$k]??'') }}"></div>
     @endforeach
     <div><label for="ke-aato">AATO ≥ ₹10 crore threshold <em>*</em></label><select name="aato_10crore_or_more" id="ke-aato" required><option value="">Confirm applicability</option>@foreach(['1'=>'Yes','0'=>'No'] as $v=>$label)<option value="{{ $v }}" {{ (string)old('aato_10crore_or_more',isset($profile['aato_10crore_or_more'])?(int)$profile['aato_10crore_or_more']:'')===(string)$v?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
     <div><label for="ke-provider">IRP / GSP provider <em>*</em></label><input id="ke-provider" name="provider_name" required maxlength="100" value="{{ old('provider_name',$profile['provider_name']??'') }}"></div>
     <div><label for="ke-account">Provider account ref / username</label><input id="ke-account" name="provider_username" maxlength="100" value="{{ old('provider_username',$profile['provider_username']??'') }}"></div>
    </div>
   </div>
   @endif

   {{-- Row 3: Bridge Credentials + Confirmation + Inline Save Bar --}}
   <div class="ke-section" id="ke-section-bridge">
    <div class="ke-heading">
     <div><h3>{{ $ae?'ASP bridge credentials':'IRP / GSP bridge credentials' }}</h3><p class="note">Use KAN bridge tokens, not your {{ $ae?'EmaraTax':'GST portal' }} password. Changing identity or provider resets verification and requires re-entering tokens.</p></div>
     @if($sameCountry && $row)<span class="tag {{ $row->connection_status }}">{{ str_replace('_',' ',$row->connection_status) }}</span>@endif
    </div>
    <div class="ke-fields ke-cols-bridge">
     @foreach(['sandbox'=>'Sandbox','production'=>'Production'] as $v=>$label)
     <div><label for="ke-{{ $v }}-token">{{ $label }} bridge token</label><input id="ke-{{ $v }}-token" name="{{ $v==='sandbox'?'password':'password_confirmation' }}" type="password" autocomplete="new-password" placeholder="{{ ($v==='sandbox'?$hasSandbox:$hasProduction)?'Saved — leave blank to retain':'Enter bridge token' }}"><small>Endpoint: {{ !empty($urls[$country][$v])?'Configured':'Not configured' }}</small></div>
     @endforeach
     <div class="ke-confirm-wrap">
      <label class="switch ke-confirm"><input type="hidden" name="mandatory_confirmed" value="0"><input type="checkbox" name="mandatory_confirmed" value="1" {{ old('mandatory_confirmed',$profile['mandatory_confirmed']??false)?'checked':'' }}><span>Finance has verified registration, scope and provider onboarding.</span></label>
     </div>
    </div>
    <div class="ke-footer ke-bridge-footer" id="ke-section-save">
     <p class="note">Save configuration before testing your connection.</p>
     <button class="bt primary" type="submit"><i class="bi bi-floppy"></i> Save configuration</button>
    </div>
   </div>
  </form>

  {{-- Row 4: Saved Actions + Flow Diagram side-by-side --}}
  <div class="ke-split-bottom">
   @if($sameCountry && $row)
   <div class="panel">
    <h3>Connection &amp; controls</h3>
    <div class="actions ke-saved-actions" style="margin-top:6px">
     <form method="POST" action="{{ route('kan.einvoice.settings.test') }}">@csrf<input type="hidden" name="location" value="{{ $key }}"><button class="bt" type="submit">Test saved connection</button></form>
     @if($active)<form method="POST" action="{{ route('kan.einvoice.settings.disable') }}">@csrf<input type="hidden" name="location" value="{{ $key }}"><button class="bt danger" type="submit">Disable new submissions</button></form>@endif
     <span class="note">{{ $row->tested_mode?'Last test: '.$row->tested_mode.' · '.$row->tested_at:'No verified connection' }}</span>
    </div>
    <p class="note" style="margin-top:5px">Disabling preserves credentials, history and evidence for reconciliation.</p>
   </div>
   @endif
   <div class="panel" @if(!($sameCountry && $row)) style="grid-column:1/-1" @endif>
    <h3>{{ $ae?'UAE electronic invoicing flow':'India electronic invoicing flow' }}</h3>
    @if($ae)
    <div class="flow" style="margin-top:5px"><span>Supplier · KAN ERP</span><b>→</b><span>Supplier ASP validates PINT-AE</span><b>→</b><span>Buyer ASP → Buyer</span><b>↘</b><span>FTA reporting</span></div>
    <p class="flow-caption">Five-corner model. Outbound standard-rated VAT B2B invoices only; credit notes, inbound and special transactions remain separate work.</p>
    @else
    <div class="flow" style="margin-top:5px"><span>Approved invoice</span><b>→</b><span>GST JSON</span><b>→</b><span>IRP / GSP</span><b>→</b><span>IRN + signed evidence</span></div>
    <p class="flow-caption">Cancellation requires an eligible active IRN and provider checks.</p>
    @endif
   </div>
  </div>
 </div>
 @endif
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=enterprise-ui-5" defer></script>
@endsection
