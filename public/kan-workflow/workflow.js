(function () {
  'use strict';
  function list(node, selector) { return Array.prototype.slice.call(node.querySelectorAll(selector)); }
  var search = document.getElementById('kw-search');
  if (search) search.addEventListener('input', function () {
    var term = search.value.toLowerCase().trim(), matches = 0;
    list(document, '[data-module-group]').forEach(function (group) {
      var count = 0;
      list(group, '[data-module]').forEach(function (link) {
        link.hidden = link.getAttribute('data-module').indexOf(term) === -1;
        if (!link.hidden) count++;
      });
      group.hidden = count === 0; matches += count;
    });
    document.getElementById('kw-no-modules').hidden = matches !== 0;
  });
  var root = document.getElementById('kw-rules'), form = document.getElementById('kw-policy');
  if (!root || !form) return; // shared purchase-bill policy
  var rows = document.getElementById('kw-rule-rows'), ruleTemplate = document.getElementById('kw-rule-template'),
      levelTemplate = document.getElementById('kw-level-template'), empty = document.getElementById('kw-empty'),
      add = document.getElementById('kw-add-rule'), toggle = document.getElementById('kw-enabled'),
      enabledValue = document.getElementById('kw-enabled-value'), error = document.getElementById('kw-client-error'),
      mode = document.getElementById('kw-mode'), current = root.firstElementChild, dirty = false;
  function field(rule, key) { return rule.querySelector('[data-field="' + key + '"]'); }
  function value(rule, key) { return field(rule, key).value; }
  function rules() { return list(root, '[data-rule]'); }
  function levels(rule) { return list(rule, '[data-level]'); }
  function swap(node, direction) {
    var sibling = direction === 'up' ? node.previousElementSibling : node.nextElementSibling;
    if (sibling) node.parentNode.insertBefore(direction === 'up' ? node : sibling, direction === 'up' ? sibling : node);
  }
  function levelAdd(rule) {
    if (levels(rule).length < 10) rule.querySelector('[data-levels]').appendChild(levelTemplate.content.cloneNode(true));
  }
  function node(tag, text, cls) {
    var n = document.createElement(tag); if (text !== undefined) n.textContent = text; if (cls) n.className = cls; return n;
  }
  function amountLabel(rule) {
    var currency = value(rule, 'currency'), min = value(rule, 'min'), max = value(rule, 'max');
    if (currency === 'ANY') return 'Any currency';
    return currency + (min && max ? ' ' + min + ' – ' + max : min ? ' ≥ ' + min : max ? ' ≤ ' + max : ' · any amount');
  }
  function select(rule, moveFocus) {
    current = rule; update();
    if (moveFocus && current) field(current, 'name').focus();
  }
  function update() {
    var all = rules();
    if (all.indexOf(current) === -1) current = all[0] || null;
    enabledValue.value = (!toggle.disabled && toggle.checked) ? '1' : '0';
    document.getElementById('kw-enabled-label').textContent = toggle.disabled ? 'Draft only' : toggle.checked ? 'Enabled' : 'Disabled';
    document.querySelector('.kw-toggle').classList.toggle('is-on', enabledValue.value === '1');
    empty.hidden = all.length !== 0;
    add.disabled = all.length >= 20;
    rows.textContent = '';
    all.forEach(function (rule, i) {
      rule.hidden = rule !== current;
      rule.querySelector('.kw-priority').textContent = 'Priority ' + (i + 1);
      ['name','currency','min','max'].forEach(function (key) { field(rule,key).name = 'rules['+i+']['+key+']'; });
      var any = value(rule,'currency') === 'ANY', name = value(rule,'name').trim() || 'Untitled rule';
      ['min','max'].forEach(function (key) { var el = field(rule,key); el.disabled = any; if (any) el.value = ''; });
      rule.querySelector('.kw-rule-label').textContent = name;
      var ls = levels(rule);
      ls.forEach(function (level,j) {
        level.querySelector('.kw-level-number').textContent = 'Level ' + (j + 1);
        var s = level.querySelector('select'); s.name = 'rules['+i+'][levels][]'; s.setAttribute('aria-label','Level '+(j+1)+' approver');
        level.querySelector('[data-level-up]').disabled = j === 0;
        level.querySelector('[data-level-down]').disabled = j === ls.length - 1;
      });
      var modeText = ls.length === 0 ? 'No approvers' : ls.length === 1 ? 'Single-level' : 'Multi-level';
      rule.querySelector('.kw-mode').textContent = modeText;
      if (rule === current) mode.textContent = modeText;
      rule.querySelector('[data-add-level]').disabled = ls.length >= 10;
      rule.querySelector('[data-rule-up]').disabled = i === 0;
      rule.querySelector('[data-rule-down]').disabled = i === all.length - 1;
      var tr = node('tr'); if (rule === current) tr.className = 'selected';
      var nameCell = node('td'), pick = node('button',name,'kw-rule-pick');
      pick.type = 'button'; pick.setAttribute('aria-pressed',String(rule === current)); pick.addEventListener('click',function(){select(rule,true);});
      nameCell.appendChild(pick); tr.appendChild(nameCell);
      tr.appendChild(node('td',amountLabel(rule))); tr.appendChild(node('td',ls.length + (ls.length===1?' level':' levels'))); tr.appendChild(node('td',String(i+1)));
      var status = node('td'); status.appendChild(node('span',toggle.checked&&!toggle.disabled?'Active':'Draft','kw-rule-status '+(toggle.checked&&!toggle.disabled?'active':''))); tr.appendChild(status);
      var editCell=node('td'), edit=node('button',undefined,'kw-icon kw-edit-rule'); edit.type='button'; edit.setAttribute('aria-label','Edit '+name); edit.title='Edit rule';
      var icon=node('span','✎'); icon.setAttribute('aria-hidden','true'); edit.appendChild(icon); edit.addEventListener('click',function(){select(rule,true);}); editCell.appendChild(edit); tr.appendChild(editCell);
      tr.addEventListener('click',function(e){if(!e.target.closest('button'))select(rule,false);}); rows.appendChild(tr);
    });
    if (!current) mode.textContent = 'No rule selected';
  }
  function changed() { dirty=true; error.hidden=true; update(); }
  add.addEventListener('click',function(){
    if (rules().length>=20) return;
    var fallback=rules().find(function(rule){return value(rule,'currency')==='ANY';});
    var rule=ruleTemplate.content.cloneNode(true).firstElementChild;
    if(fallback){field(rule,'currency').value='INR';root.insertBefore(rule,fallback);}else root.appendChild(rule);
    levelAdd(rule);current=rule;changed();field(rule,'name').focus();
  });
  root.addEventListener('click',function(e){
    var button=e.target.closest('button');if(!button)return;
    var rule=button.closest('[data-rule]'),level=button.closest('[data-level]');if(!rule)return;
    if(button.hasAttribute('data-rule-remove')){
      if(!window.confirm('Remove this approval rule? Changes apply only after saving.'))return;
      current=rule.nextElementSibling||rule.previousElementSibling;rule.remove();
    }else if(button.hasAttribute('data-rule-up'))swap(rule,'up');
    else if(button.hasAttribute('data-rule-down'))swap(rule,'down');
    else if(button.hasAttribute('data-add-level'))levelAdd(rule);
    else if(button.hasAttribute('data-level-remove'))level.remove();
    else if(button.hasAttribute('data-level-up'))swap(level,'up');
    else if(button.hasAttribute('data-level-down'))swap(level,'down');
    else return;
    changed();
  });
  form.addEventListener('input',changed);form.addEventListener('change',changed);toggle.addEventListener('change',changed);
  function invalid(message,rule,control){
    if(rule)select(rule,false);error.textContent=message;error.hidden=false;
    if(control)control.focus();else error.scrollIntoView({block:'nearest'});
    return false;
  }
  function validate(){
    var all=rules(), fallback=0, usedNames=[];
    if(enabledValue.value==='1'&&!all.length)return invalid('Add at least one approval rule before enabling approval.',null,add);
    for(var i=0;i<all.length;i++){
      var rule=all[i],name=value(rule,'name').trim(),currency=value(rule,'currency'),min=value(rule,'min'),max=value(rule,'max');
      if(!name||name.length>100||usedNames.indexOf(name.toLowerCase())!==-1)return invalid('Enter a unique rule name (up to 100 characters).',rule,field(rule,'name'));
      usedNames.push(name.toLowerCase());
      if(currency==='ANY'){fallback++;if(i!==all.length-1)return invalid('The Any currency fallback must be the final rule.',rule,field(rule,'currency'));}
      var amount=/^[0-9]{1,12}(\.[0-9]{1,2})?$/;
      if(min&&!amount.test(min))return invalid('Minimum must be a nonnegative amount with up to two decimal places.',rule,field(rule,'min'));
      if(max&&!amount.test(max))return invalid('Maximum must be a nonnegative amount with up to two decimal places.',rule,field(rule,'max'));
      if(min&&max&&Number(min)>Number(max))return invalid('Minimum cannot exceed maximum.',rule,field(rule,'max'));
      var ls=levels(rule),ids=[];
      if(!ls.length)return invalid('Choose at least one approver per rule.',rule,rule.querySelector('[data-add-level]'));
      for(var j=0;j<ls.length;j++){
        var s=field(ls[j],'level');
        if(!s.value||s.options[s.selectedIndex].hasAttribute('data-inactive')||ids.indexOf(s.value)!==-1)return invalid('Choose a distinct active ERP user for every approval level.',rule,s);
        ids.push(s.value);
      }
    }
    if(enabledValue.value==='1'&&fallback!==1)return invalid('Enabled approval needs a final Any currency fallback rule.',null,add);
    return true;
  }
  form.addEventListener('submit',function(e){update();if(!validate()){e.preventDefault();return;}dirty=false;});
  var discard=document.querySelector('[data-discard]');
  if(discard)discard.addEventListener('click',function(e){if(dirty&&!window.confirm('Discard your unsaved changes?'))e.preventDefault();else dirty=false;});
  window.addEventListener('beforeunload',function(e){if(dirty){e.preventDefault();e.returnValue='';}});
  update();
})();
