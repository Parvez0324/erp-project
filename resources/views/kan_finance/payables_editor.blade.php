@if($ctx->can('make'))
<details class="kfa-card kfa-editor" id="kfa-bill-editor" @if($errors->any()&&old('direction')==='ap') open @endif>
 <summary><span><i class="bi bi-receipt"></i> Create vendor bill</span><i class="bi bi-chevron-down"></i></summary>
 <form method="POST" action="{{ $act('document') }}">@csrf
  <input type="hidden" name="_return" value="payables"><input type="hidden" name="direction" value="ap">
  <div class="kf-form-grid">
   @include('kan_finance.dimensions')
   <div><label for="kfa-vendor">Vendor name *</label><input id="kfa-vendor" name="party" maxlength="150" required value="{{ old('party') }}"></div>
   <div><label for="kfa-number">Bill number *</label><input id="kfa-number" name="number" maxlength="80" required value="{{ old('number') }}"></div>
   <div><label for="kfa-po">ERP / PO reference</label><input id="kfa-po" name="external_ref" maxlength="100" value="{{ old('external_ref') }}"></div>
   <div><label for="kfa-due">Due date *</label><input id="kfa-due" type="date" name="due_date" required value="{{ old('due_date') }}"></div>
   <div><label for="kfa-account">Expense account (normal item)</label><select id="kfa-account" name="account_id"><option value="">Select account</option>@foreach($accounts->where('posting',true)->where('active',true)->where('type','expense') as $a)<option value="{{ $a->id }}" {{ old('account_id')==$a->id?'selected':'' }}>{{ $a->code }} · {{ $a->name }}</option>@endforeach</select></div>
   <div><label for="kfa-net">Net amount *</label><input id="kfa-net" name="net" inputmode="decimal" placeholder="0.00" required value="{{ old('net') }}"></div>
   <div><label for="kfa-tax">Reviewed tax amount *</label><input id="kfa-tax" name="tax" inputmode="decimal" required value="{{ old('tax','0.00') }}"></div>
   @if($ctx->can('admin'))<div><label for="kfa-opening">Document scope</label><select id="kfa-opening" name="opening_item"><option value="0" {{ old('opening_item','0')=='0'?'selected':'' }}>Normal current-period item</option><option value="1" {{ old('opening_item')=='1'?'selected':'' }}>Opening outstanding item (cutover)</option></select></div><div><label for="kfa-original">Original date (opening item only)</label><input id="kfa-original" type="date" name="original_date" value="{{ old('original_date') }}"></div>@endif
  </div>
  <p class="kfa-note">Opening items use the opening clearing account; enter unpaid amount, zero tax and the original due date. This accounting record does not issue a statutory invoice or calculate GST/VAT.</p>
  <div class="kfa-form-actions"><button type="button" class="kfa-button" data-kfa-close-editor>Cancel</button><button type="submit" class="kfa-button primary">Save Draft</button></div>
 </form>
</details>
@endif
