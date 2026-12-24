(function () {
 'use strict';

 var openPortal = null;
 var openTrigger = null;

 function closeAllDropdowns() {
  if (openPortal && openPortal.parentNode) openPortal.parentNode.removeChild(openPortal);
  if (openTrigger) {
   openTrigger.classList.remove('open');
   openTrigger.setAttribute('aria-expanded', 'false');
  }
  openPortal = null;
  openTrigger = null;
 }

 function positionPortal(btn, portal, preferDir) {
  var rect = btn.getBoundingClientRect();
  var vw = window.innerWidth || document.documentElement.clientWidth;
  var vh = window.innerHeight || document.documentElement.clientHeight;
  portal.style.visibility = 'hidden';
  portal.style.display = 'flex';
  var minW = Math.max(rect.width, btn.classList.contains('ke-dd-compact') ? 82 : 160);
  portal.style.minWidth = minW + 'px';
  portal.style.maxWidth = Math.min(420, vw - 16) + 'px';
  var ph = portal.offsetHeight || 180;
  var spaceBelow = vh - rect.bottom - 8;
  var spaceAbove = rect.top - 8;
  var openUp = (preferDir === 'up' && (spaceAbove >= 100 || spaceAbove > spaceBelow)) || (spaceBelow < Math.min(ph, 180) && spaceAbove > spaceBelow);
  var top = openUp ? Math.max(8, rect.top - ph - 5) : Math.min(vh - ph - 8, rect.bottom + 5);
  var left = rect.left;
  var pw = portal.offsetWidth || minW;
  if (left + pw > vw - 8) left = Math.max(8, vw - pw - 8);
  portal.style.top = top + 'px';
  portal.style.left = left + 'px';
  portal.setAttribute('data-dir', openUp ? 'up' : 'down');
  portal.style.visibility = 'visible';
 }

 function buildDropdown(selectEl) {
  if (!selectEl || selectEl.dataset.keDdReady === '1') return;
  if (selectEl.closest('template') || selectEl.multiple) return;
  if (selectEl.getAttribute('aria-hidden') === 'true') return;
  selectEl.dataset.keDdReady = '1';

  var isCompact = selectEl.hasAttribute('data-ke-pagesize');
  var preferDir = selectEl.getAttribute('data-ke-dd-dir') || 'down';
  var wrap = document.createElement('div');
  wrap.className = 'ke-dd' + (isCompact ? ' ke-dd-compact-wrap' : '');
  if (selectEl.closest('.table-toolbar')) wrap.classList.add('ke-dd-toolbar');

  var btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'ke-dd-btn' + (isCompact ? ' ke-dd-compact' : '');
  btn.setAttribute('aria-haspopup', 'listbox');
  btn.setAttribute('aria-expanded', 'false');
  if (selectEl.disabled) btn.disabled = true;

  var lbl = document.createElement('span');
  lbl.className = 'ke-dd-label';
  var chev = document.createElement('i');
  chev.className = 'bi bi-chevron-down ke-dd-chev';
  chev.setAttribute('aria-hidden', 'true');
  btn.appendChild(lbl);
  btn.appendChild(chev);

  function syncLabel() {
   var opt = selectEl.options[selectEl.selectedIndex];
   var text = opt ? opt.text : '';
   lbl.textContent = text;
   lbl.classList.toggle('is-placeholder', !!opt && opt.value === '' && !isCompact);
   btn.disabled = !!selectEl.disabled;
  }
  syncLabel();

  selectEl.classList.add('ke-dd-native');
  selectEl.parentNode.insertBefore(wrap, selectEl);
  wrap.appendChild(selectEl);
  wrap.appendChild(btn);

  selectEl.addEventListener('change', syncLabel);

  btn.addEventListener('click', function (e) {
   e.preventDefault();
   e.stopPropagation();
   if (btn.disabled) return;
   if (openTrigger === btn) {
    closeAllDropdowns();
    return;
   }
   closeAllDropdowns();

   var portal = document.createElement('div');
   portal.className = 'ke-dd-portal' + (isCompact ? ' ke-dd-portal-compact' : '');
   portal.setAttribute('role', 'listbox');
   portal.addEventListener('click', function (ev) { ev.stopPropagation(); });

   var opts = Array.prototype.slice.call(selectEl.options);
   var searchInput = null;
   if (opts.length > 8) {
    var sw = document.createElement('div');
    sw.className = 'ke-dd-search-wrap';
    sw.innerHTML = '<i class="bi bi-search" aria-hidden="true"></i>';
    searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'ke-dd-search';
    searchInput.placeholder = 'Search...';
    sw.appendChild(searchInput);
    portal.appendChild(sw);
   }

   var list = document.createElement('div');
   list.className = 'ke-dd-list';

   function renderItems(filter) {
    var q = (filter || '').toLowerCase().trim();
    list.innerHTML = '';
    var shown = 0;
    opts.forEach(function (opt, idx) {
     if (q && (opt.text || '').toLowerCase().indexOf(q) === -1) return;
     shown++;
     var item = document.createElement('button');
     item.type = 'button';
     item.className = 'ke-dd-item' + (idx === selectEl.selectedIndex ? ' selected' : '');
     item.setAttribute('role', 'option');
     item.setAttribute('aria-selected', idx === selectEl.selectedIndex ? 'true' : 'false');
     if (opt.disabled) item.disabled = true;

     var textSpan = document.createElement('span');
     textSpan.textContent = opt.text;
     item.appendChild(textSpan);

     if (idx === selectEl.selectedIndex) {
      var tick = document.createElement('i');
      tick.className = 'bi bi-check2 ke-dd-tick';
      tick.setAttribute('aria-hidden', 'true');
      item.appendChild(tick);
     }

     item.addEventListener('click', function () {
      if (opt.disabled) return;
      var changed = selectEl.selectedIndex !== idx;
      selectEl.selectedIndex = idx;
      syncLabel();
      closeAllDropdowns();
      if (changed) {
       selectEl.dispatchEvent(new Event('change', { bubbles: true }));
      }
     });
     list.appendChild(item);
    });
    if (!shown) {
     var empty = document.createElement('div');
     empty.className = 'ke-dd-empty';
     empty.textContent = 'No matches';
     list.appendChild(empty);
    }
   }

   renderItems('');
   portal.appendChild(list);
   document.body.appendChild(portal);
   positionPortal(btn, portal, preferDir);

   btn.classList.add('open');
   btn.setAttribute('aria-expanded', 'true');
   openPortal = portal;
   openTrigger = btn;

   if (searchInput) {
    searchInput.addEventListener('input', function () {
     renderItems(searchInput.value);
     positionPortal(btn, portal, preferDir);
    });
    setTimeout(function () { searchInput.focus(); }, 20);
   }
  });
 }

 function enhanceAllDropdowns(root) {
  (root || document).querySelectorAll('.ke select').forEach(function (sel) {
   buildDropdown(sel);
  });
 }

 function bindGlobalClose() {
  if (window.__keGlobalCloseBound) return;
  window.__keGlobalCloseBound = true;
  document.addEventListener('click', function (e) {
   if (!openPortal) return;
   if (openPortal.contains(e.target) || (openTrigger && openTrigger.contains(e.target))) return;
   closeAllDropdowns();
  });
  document.addEventListener('keydown', function (e) {
   if (e.key === 'Escape' && openPortal) closeAllDropdowns();
  });
  window.addEventListener('scroll', function (e) {
   if (!openPortal) return;
   if (e.target && openPortal.contains && openPortal.contains(e.target)) return;
   closeAllDropdowns();
  }, true);
  window.addEventListener('resize', closeAllDropdowns);
 }

 function initTableFilters(root) {
  (root || document).querySelectorAll('[data-ke-table]').forEach(function (box) {
   if (box.dataset.keTableBound === '1') return;
   box.dataset.keTableBound = '1';

   var search = box.querySelector('[data-ke-search]');
   var status = box.querySelector('[data-ke-status]');
   var noRes = box.querySelector('[data-ke-no-results]');
   var countEl = box.querySelector('[data-ke-count]');
   var origCountHtml = countEl ? countEl.innerHTML : '';
   var rows = Array.prototype.slice.call(box.querySelectorAll('tbody tr[data-ke-row]'));

   function applyFilter() {
    var q = search ? (search.value || '').toLowerCase().trim() : '';
    var st = status ? (status.value || '').toLowerCase().trim() : '';
    var visible = 0;
    rows.forEach(function (tr) {
     var rowSt = (tr.getAttribute('data-ke-row') || '').toLowerCase();
     var text = (tr.textContent || '').toLowerCase();
     var matchSt = !st || rowSt === st;
     var matchQ = !q || text.indexOf(q) !== -1;
     var show = matchSt && matchQ;
     tr.hidden = !show;
     if (show) visible++;
    });
    if (noRes) noRes.hidden = rows.length === 0 || visible > 0;
    if (countEl) {
     if (q || st) {
      countEl.innerHTML = 'Showing <strong>' + visible + '</strong> of <strong>' + rows.length + '</strong> matching on this page';
     } else {
      countEl.innerHTML = origCountHtml;
     }
    }
   }

   if (search) {
    search.addEventListener('input', applyFilter);
    search.addEventListener('search', applyFilter);
   }
   if (status) {
    status.addEventListener('change', applyFilter);
   }

   var pageSizeSel = box.querySelector('[data-ke-pagesize]');
   if (pageSizeSel) {
    pageSizeSel.addEventListener('change', function () {
     var url = new URL(window.location.href);
     url.searchParams.set('per_page', pageSizeSel.value);
     url.searchParams.set('page', '1');
     if (window.KanInstantRouter && typeof window.KanInstantRouter.navigate === 'function') {
      window.KanInstantRouter.navigate(url.toString());
     } else {
      window.location.href = url.toString();
     }
    });
   }
  });
 }

 function initApprovalLevels() {
  var levels = document.getElementById('ke-levels');
  var add = document.getElementById('ke-add-level');
  var template = document.getElementById('ke-level-template');
  var noLevels = document.getElementById('ke-no-levels');
  var enabledChk = document.getElementById('ke-enabled');
  var preview = document.getElementById('ke-preview-levels');
  var previewFinal = document.getElementById('ke-preview-final');
  if (!levels || !add || !template || levels.dataset.keBound === '1') return;
  levels.dataset.keBound = '1';

  function updatePreview() {
   if (!preview) return;
   var isOn = !enabledChk || enabledChk.checked;
   if (previewFinal) previewFinal.textContent = isOn ? 'Final approval' : 'Review invoice';
   if (!isOn) {
    preview.innerHTML = '<div class="flow-step"><span class="mini-icon neutral"><i class="bi bi-arrow-right-circle"></i></span><div><h3>Approval not required</h3><p class="note">New invoices only.</p></div></div>';
    return;
   }
   var items = Array.prototype.slice.call(levels.querySelectorAll('[data-ke-level]'));
   if (!items.length) {
    preview.innerHTML = '<div class="flow-step"><span class="mini-icon neutral"><i class="bi bi-person-plus"></i></span><div><h3>No levels configured</h3><p class="note">Add at least one approver.</p></div></div>';
    return;
   }
   preview.innerHTML = items.map(function (el, i) {
    var sel = el.querySelector('select');
    var name = (sel && sel.value && sel.options[sel.selectedIndex]) ? sel.options[sel.selectedIndex].text.split(' · ')[0] : 'Select approver';
    return '<div class="flow-step"><span class="mini-icon">' + (i + 1) + '</span><div><h3>' + name.replace(/&/g, '&amp;').replace(/</g, '&lt;') + '</h3><p class="note">Level ' + (i + 1) + ' approval</p></div></div>';
   }).join('');
  }

  function refresh() {
   var list = Array.prototype.slice.call(levels.querySelectorAll('[data-ke-level]'));
   list.forEach(function (el, i) {
    el.querySelector('.stepnum').textContent = 'Level ' + (i + 1);
    var sel = el.querySelector('select');
    if (sel) sel.setAttribute('aria-label', 'Approver at level ' + (i + 1));
    var up = el.querySelector('[data-ke-move="up"]');
    var down = el.querySelector('[data-ke-move="down"]');
    if (up) up.disabled = i === 0;
    if (down) down.disabled = i === list.length - 1;
   });
   add.disabled = list.length >= 10;
   if (noLevels) noLevels.hidden = list.length > 0;
   updatePreview();
  }

  add.addEventListener('click', function () {
   if (levels.children.length >= 10) return;
   var frag = template.content.cloneNode(true);
   levels.appendChild(frag);
   var added = levels.lastElementChild;
   var sel = added.querySelector('select');
   if (sel) {
    buildDropdown(sel);
    sel.addEventListener('change', updatePreview);
   }
   refresh();
  });

  levels.addEventListener('click', function (e) {
   var btn = e.target.closest('button');
   if (!btn || btn.classList.contains('ke-dd-btn') || btn.classList.contains('ke-dd-item')) return;
   var row = btn.closest('[data-ke-level]');
   if (!row) return;
   if (btn.hasAttribute('data-ke-remove')) { closeAllDropdowns(); row.remove(); }
   else if (btn.dataset.keMove === 'up' && row.previousElementSibling) levels.insertBefore(row, row.previousElementSibling);
   else if (btn.dataset.keMove === 'down' && row.nextElementSibling) levels.insertBefore(row.nextElementSibling, row);
   refresh();
  });

  levels.addEventListener('change', function (e) {
   if (e.target && e.target.tagName === 'SELECT') updatePreview();
  });
  if (enabledChk) enabledChk.addEventListener('change', updatePreview);
  refresh();
 }

 function initUaeHelpers() {
  var tin = document.getElementById('ke-tin'), participant = document.getElementById('ke-participant');
  if (tin && participant && !tin.dataset.keBound) {
   tin.dataset.keBound = '1';
   function display() { participant.textContent = '0235:' + (tin.value || '—'); }
   tin.addEventListener('input', display); display();
  }
  var vat = document.getElementById('ke-vat'), trn = document.getElementById('ke-taxid');
  if (vat && trn && !vat.dataset.keBound) {
   vat.dataset.keBound = '1';
   function toggleVat() { trn.required = vat.value === 'registered'; }
   vat.addEventListener('change', toggleVat); toggleVat();
  }
  var kind = document.getElementById('ke-reg-type'), authority = document.getElementById('ke-authority'), passport = document.getElementById('ke-passport');
  if (kind && authority && passport && !kind.dataset.keBound) {
   kind.dataset.keBound = '1';
   function legal() { authority.required = kind.value === 'TL'; passport.required = kind.value === 'PAS'; }
   kind.addEventListener('change', legal); legal();
  }
  var entity = document.getElementById('ke-entity'), revenue = document.getElementById('ke-revenue');
  if (entity && revenue && !entity.dataset.keBound) {
   entity.dataset.keBound = '1';
   function phase() {
    var a = 'Select entity and revenue band', b = a;
    if (entity.value === 'government' && revenue.value === 'na') { a = '2027-03-31'; b = '2027-10-01'; }
    else if (entity.value === 'business' && revenue.value === 'ge_50m') { a = '2026-10-30'; b = '2027-01-01'; }
    else if (entity.value === 'business' && revenue.value === 'lt_50m') { a = '2027-03-31'; b = '2027-07-01'; }
    var ap = document.getElementById('ke-appoint'), im = document.getElementById('ke-implement');
    if (ap) ap.textContent = a;
    if (im) im.textContent = b;
   }
   entity.addEventListener('change', phase); revenue.addEventListener('change', phase); phase();
  }
 }

 function prefetchSiblingTabs() {
  if (!window.KanInstantRouter || typeof window.KanInstantRouter.prefetch !== 'function') return;
  var nav = document.querySelector('[data-kan-einvoice-nav="v4"]');
  if (!nav) return;
  var links = Array.prototype.slice.call(nav.querySelectorAll('a[href]'));
  var delay = 120;
  links.forEach(function (a) {
   if (a.pathname === window.location.pathname && a.search === window.location.search) return;
   setTimeout(function () {
    window.KanInstantRouter.prefetch(a.href);
   }, delay);
   delay += 180;
  });
 }

 function init() {
  if (!document.querySelector('.ke')) return;
  closeAllDropdowns();
  bindGlobalClose();
  initApprovalLevels();
  initUaeHelpers();
  enhanceAllDropdowns(document);
  initTableFilters(document);
  prefetchSiblingTabs();
 }

 window.KanEInvoiceInit = init;
 if (!window.__keNavListenerBound) {
  window.__keNavListenerBound = true;
  document.addEventListener('kan:navigated', function () { init(); });
 }
 if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
 else init();
})();
