<details class="kf-panel kf-editor" @if($errors->any()&&old('_return')===$page) open @endif>
 <summary><span>{{ $page==='opening'?'Add opening balance batch':'Create journal' }}</span><span class="kf-btn primary">+ New {{ $page==='opening'?'opening batch':'journal' }}</span></summary>
 <form method="POST" action="{{ $act($page==='opening'?'opening':'journal') }}" data-kf-journal>
  @csrf<input type="hidden" name="_return" value="{{ $page }}">
  <div class="kf-form-grid">@include('kan_finance.dimensions')
   <div><label>Reference *</label><input name="reference" maxlength="100" required value="{{ old('reference') }}" placeholder="Reference number"></div>
   <div class="kf-span"><label>Narration *</label><input name="memo" maxlength="255" required value="{{ old('memo') }}" placeholder="Transaction description"></div>
  </div>
  <div class="kf-scroll"><table class="kf-table kf-line-table"><thead><tr><th>Ledger account</th><th>Debit ({{ $currency }})</th><th>Credit ({{ $currency }})</th><th>Narration</th><th></th></tr></thead><tbody data-kf-lines>
  @foreach(old('lines',[[],[]]) as $i=>$line)
   <tr data-kf-line><td><select data-name="account_id" name="lines[{{ $i }}][account_id]" required><option value="">Select account</option>@foreach($accounts->where('active',true)->where('posting',true) as $a)@if(!in_array($a->role,['ar','ap'],true)&&($page!=='opening'||!in_array($a->type,['income','expense'],true)))<option value="{{ $a->id }}" {{ ($line['account_id']??null)==$a->id?'selected':'' }}>{{ $a->code }} · {{ $a->name }}</option>@endif @endforeach</select></td><td><input data-name="debit" name="lines[{{ $i }}][debit]" inputmode="decimal" value="{{ $line['debit']??'0' }}" required></td><td><input data-name="credit" name="lines[{{ $i }}][credit]" inputmode="decimal" value="{{ $line['credit']??'0' }}" required></td><td><input data-name="memo" name="lines[{{ $i }}][memo]" maxlength="255" value="{{ $line['memo']??'' }}"></td><td><button type="button" class="kf-btn danger small" data-kf-remove aria-label="Remove line">Remove</button></td></tr>
  @endforeach
  </tbody><tfoot><tr><th>Total</th><th data-kf-debit>0.00</th><th data-kf-credit>0.00</th><th data-kf-difference colspan="2">Difference: 0.00</th></tr></tfoot></table></div>
  <div class="kf-actions"><button type="button" class="kf-btn" data-kf-add>+ Add line</button><span class="kf-muted">Only a balanced draft may be saved. Posting requires approval.</span><button class="kf-btn primary" type="submit">Save draft</button></div>
 </form>
</details>
