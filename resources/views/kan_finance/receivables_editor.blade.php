@if($ctx->can('make'))
<details class="kfr-card kfr-editor" id="kfr-invoice-editor" @if($errors->any()&&old('direction')==='ar') open @endif>
 <summary><span><i class="bi bi-receipt"></i> Create customer invoice</span><i class="bi bi-chevron-down"></i></summary>
 <form method="POST" action="{{ $act('document') }}">@csrf
  <input type="hidden" name="_return" value="receivables"><input type="hidden" name="direction" value="ar">
  <div class="kf-form-grid">
   @include('kan_finance.dimensions')
   <div><label for="kfr-vendor">Customer name *</label><input id="kfr-vendor" name="party" maxlength="150" required value="{{ old('party') }}"></div>
   <div><label for="kfr-number">Invoice number *</label><input id="kfr-number" name="number" maxlength="80" required value="{{ old('number') }}"></div>
   <div><label for="kfr-po">ERP / reference</label><input id="kfr-po" name="external_ref" maxlength="100" value="{{ old('external_ref') }}"></div>
   <div><label for="kfr-due">Due date *</label><input id="kfr-due" type="date" name="due_date" required value="{{ old('due_date') }}"></div>
   <div><label for="kfr-account">Income account (normal item)</label><select id="kfr-account" name="account_id"><option value="">Select account</option>@foreach($accounts->where('posting',true)->where('active',true)->where('type','income') as $a)<option value="{{ $a->id }}" {{ old('account_id')==$a->id?'selected':'' }}>{{ $a->code }} · {{ $a->name }}</option>@endforeach</select></div>
   <div><label for="kfr-net">Net amount *</label><input id="kfr-net" name="net" inputmode="decimal" placeholder="0.00" required value="{{ old('net') }}"></div>
   <div><label for="kfr-tax">Reviewed tax amount *</label><input id="kfr-tax" name="tax" inputmode="decimal" required value="{{ old('tax','0.00') }}"></div>
   @if($ctx->can('admin'))<div><label for="kfr-opening">Document scope</label><select id="kfr-opening" name="opening_item"><option value="0" {{ old('opening_item','0')=='0'?'selected':'' }}>Normal current-period item</option><option value="1" {{ old('opening_item')=='1'?'selected':'' }}>Opening outstanding item (cutover)</option></select></div><div><label for="kfr-original">Original date (opening item only)</label><input id="kfr-original" type="date" name="original_date" value="{{ old('original_date') }}"></div>@endif
  </div>
  <p class="kfr-note">Opening items use the opening clearing account; enter unpaid amount, zero tax and the original due date. This accounting record does not issue a statutory invoice or calculate GST/VAT.</p>
  <div class="kfr-form-actions"><button type="button" class="kfr-button" data-kfr-close-editor>Cancel</button><button type="submit" class="kfr-button primary">Save Draft</button></div>
 </form>
</details>
@endif
