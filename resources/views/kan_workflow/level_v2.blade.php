<div class="kw-level" data-level>
  <div class="kw-level-top"><span class="kw-level-number">Level {{ $l }}</span><div class="kw-level-actions"><button class="kw-icon" type="button" data-level-up aria-label="Move approver up" title="Move approver earlier">↑</button><button class="kw-icon" type="button" data-level-down aria-label="Move approver down" title="Move approver later">↓</button><button class="kw-icon danger" type="button" data-level-remove aria-label="Remove approver" title="Remove approver">×</button></div></div>
  <label><span class="kw-sr">Approver</span><select data-field="level" name="rules[{{ $i }}][levels][]" required aria-label="Approver">
    <option value="">Choose active ERP user</option>
    @if($uid && !$users->contains('id',(int)$uid))<option selected value="{{ (int)$uid }}" data-inactive>Inactive user (#{{ (int)$uid }}) — replace</option>@endif
    @foreach($users as $u)<option value="{{ $u->id }}" {{ (int)$uid===(int)$u->id?'selected':'' }}>{{ $u->name }} (#{{ $u->id }})</option>@endforeach
  </select></label>
  <small>Named user · sequential</small>
</div>
