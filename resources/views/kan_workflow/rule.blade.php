<article class="kw-rule" data-rule>
  <div class="kw-rule-editor-heading kw-flex">
    <div><h3><span class="kw-rule-label">{{ $rule['name']??'Untitled rule' }}</span> <span class="kw-priority">Rule</span></h3><p>Edit matching conditions and reviewer sequence.</p></div>
    <div class="kw-actions"><button type="button" class="kw-icon" data-rule-up aria-label="Increase rule priority" title="Move rule up">↑</button><button type="button" class="kw-icon" data-rule-down aria-label="Decrease rule priority" title="Move rule down">↓</button><button type="button" class="kw-btn danger" data-rule-remove>Remove rule</button></div>
  </div>
  <div class="kw-fields">
    <label>Rule name<input data-field="name" name="rules[{{ $i }}][name]" maxlength="100" required value="{{ $rule['name']??'' }}" placeholder="Standard purchase"></label>
    <label>Currency<select data-field="currency" name="rules[{{ $i }}][currency]">@foreach(['ANY'=>'Any currency','INR'=>'INR','AED'=>'AED','USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP'] as $c=>$label)<option value="{{ $c }}" {{ ($rule['currency']??'ANY')===$c?'selected':'' }}>{{ $label }}</option>@endforeach</select></label>
    <label>Minimum (inclusive)<input data-field="min" name="rules[{{ $i }}][min]" inputmode="decimal" maxlength="15" value="{{ $rule['min']??'' }}" placeholder="No minimum"></label>
    <label>Maximum (inclusive)<input data-field="max" name="rules[{{ $i }}][max]" inputmode="decimal" maxlength="15" value="{{ $rule['max']??'' }}" placeholder="No maximum"></label>
  </div>
  <div class="kw-sequence-heading kw-flex"><div><h3>Approval sequence <span class="kw-mode">Sequential</span></h3><p>Approvers act in order.</p></div><button class="kw-btn" type="button" data-add-level>＋ Add level</button></div>
  <div class="kw-sequence" aria-label="Approval sequence">
    <div class="kw-node kw-start"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><strong>Submitted</strong></div>
    <span class="kw-arrow" aria-hidden="true">→</span>
    <div class="kw-reviewers" data-levels>
      @foreach((array)($rule['levels']??[]) as $idx=>$uid)
        @include('kan_workflow.level_v2',['uid'=>$uid,'i'=>$i,'l'=>$loop->iteration])
      @endforeach
    </div>
    <span class="kw-arrow" aria-hidden="true">→</span>
    <div class="kw-node kw-end"><i class="bi bi-check-circle" aria-hidden="true"></i><strong>Approved</strong></div>
  </div>
</article>
