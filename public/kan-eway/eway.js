(function () {
 'use strict';
 function init() {
  var levels = document.getElementById('ke-levels'), add = document.getElementById('ke-add-level'), template = document.getElementById('ke-level-template');
  var policyForm = document.getElementById('ke-policy-form'), preview = document.getElementById('ke-preview-levels'), final = document.getElementById('ke-preview-final');
  if (levels && add && template) {
   function refresh() {
    var list = Array.from(levels.querySelectorAll('[data-ke-level]'));
    list.forEach(function (el, i) {
     el.querySelector('.stepnum').textContent = 'Level ' + (i + 1);
     el.querySelector('select').setAttribute('aria-label', 'Approver at level ' + (i + 1));
     el.querySelector('[data-ke-move="up"]').disabled = i === 0;
     el.querySelector('[data-ke-move="down"]').disabled = i === list.length - 1;
    });
    add.disabled = list.length >= 10;
    if (preview && final) {
     preview.textContent = '';
     var enabled = policyForm.querySelector('input[type=checkbox][name=enabled]').checked;
     final.textContent = enabled ? 'Final approval' : 'Approval not required for new submissions';
     if (!enabled) return;
     list.forEach(function (el, i) {
      var select = el.querySelector('select');
      var step = document.createElement('div'), badge = document.createElement('span'), content = document.createElement('div'), title = document.createElement('h3'), note = document.createElement('p');
      step.className = 'flow-step'; badge.className = 'mini-icon purple'; badge.textContent = String(i + 1);
      title.textContent = 'Level ' + (i + 1); note.className = 'note'; note.textContent = select.value ? select.options[select.selectedIndex].textContent : 'Select a reviewer';
      content.appendChild(title); content.appendChild(note); step.appendChild(badge); step.appendChild(content); preview.appendChild(step);
     });
    }
   }
   add.addEventListener('click', function () {
    if (levels.children.length >= 10) return;
    levels.appendChild(template.content.cloneNode(true)); refresh(); levels.lastElementChild.querySelector('select').focus();
   });
   levels.addEventListener('click', function (e) {
    var btn = e.target.closest('button'); if (!btn) return;
    var row = btn.closest('[data-ke-level]'); if (!row) return;
    if (btn.hasAttribute('data-ke-remove')) {row.remove(); add.focus();}
    else if (btn.dataset.keMove === 'up' && row.previousElementSibling) levels.insertBefore(row, row.previousElementSibling);
    else if (btn.dataset.keMove === 'down' && row.nextElementSibling) levels.insertBefore(row.nextElementSibling, row);
    refresh();
   });
   if (policyForm) policyForm.addEventListener('change', refresh);
   refresh();
  }
  var form = document.getElementById('ke-provider-form'), country = document.getElementById('ke-country');
  if (form && country) {
   function update() {
    form.querySelectorAll('[data-ke-country]').forEach(function (el) {
     var active = el.dataset.keCountry === country.value;
     el.hidden = !active;
     el.querySelectorAll('input,select').forEach(function (f) { f.disabled = !active; f.required = active && f.hasAttribute('data-ke-required'); });
    });
    document.querySelectorAll('.ke [data-ke-flow]').forEach(function (el) { el.hidden = el.dataset.keFlow !== country.value; });
   }
   country.addEventListener('change', update); update();
  }
  var ewayForm=document.getElementById('ke-eway-prepare'),kind=document.getElementById('kind');
  if(ewayForm&&kind){
   function updateKind(){
    ewayForm.querySelectorAll('[data-eway-kind]').forEach(function(section){
     var active=section.dataset.ewayKind===kind.value;section.hidden=!active;
     section.querySelectorAll('input,select').forEach(function(f){f.disabled=!active;f.required=active&&f.hasAttribute('data-eway-required');});
    });
   }
   kind.addEventListener('change',updateKind);updateKind();
  }
  document.querySelectorAll('.ke [data-ke-table]').forEach(function (panel) {
   var search = panel.querySelector('[data-ke-search]'), status = panel.querySelector('[data-ke-status]'), reset = panel.querySelector('[data-ke-reset]');
   var rows = Array.from(panel.querySelectorAll('[data-ke-row]')), empty = panel.querySelector('[data-ke-no-results]'), count = panel.querySelector('[data-ke-count]');
   if (!search || !status || !reset || !empty || !count) return;
   var keys = Array.from(new Set(rows.map(function (row) {return row.dataset.keRow;}))).sort();
   keys.forEach(function (key) {var opt = document.createElement('option'); opt.value = key; opt.textContent = key.replace(/_/g, ' ').replace(/^./, function (c) { return c.toUpperCase(); }); status.appendChild(opt);});
   function updateTable() {
    var term = search.value.trim().toLowerCase(), selected = status.value, visible = 0;
    rows.forEach(function (row) {
     var match = (!selected || row.dataset.keRow === selected) && row.textContent.toLowerCase().indexOf(term) !== -1;
     row.hidden = !match; if (match) visible++;
    });
    empty.hidden = visible !== 0 || rows.length === 0;
    count.textContent = visible + ' of ' + rows.length + ' records on this page';
   }
   search.addEventListener('input', updateTable); status.addEventListener('change', updateTable);
   reset.addEventListener('click', function () {search.value = ''; status.value = ''; updateTable(); search.focus();});
   updateTable();
  });
 }
 if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
