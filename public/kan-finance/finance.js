(function () {
 'use strict';
 function init() {
  document.querySelectorAll('.kf-app [data-kf-company]').forEach(function(el){el.addEventListener('change',function(){if(el.value)window.location.assign(el.value);});});
  document.querySelectorAll('.kf-app [data-kf-confirm]').forEach(function(btn){btn.addEventListener('click',function(e){if(!window.confirm(btn.dataset.kfConfirm))e.preventDefault();});});
  document.querySelectorAll('.kf-app [data-kf-toggle]').forEach(function(btn){btn.addEventListener('click',function(){var target=document.getElementById(btn.dataset.kfToggle);if(target){target.hidden=!target.hidden;btn.setAttribute('aria-expanded',String(!target.hidden));if(!target.hidden){var first=target.querySelector('input:not([type=hidden])');if(first)first.focus();}}});});
  document.querySelectorAll('.kf-app [data-kf-print]').forEach(function(btn){btn.addEventListener('click',function(){window.print();});});
  document.querySelectorAll('.kf-app [data-kf-journal]').forEach(function(form){
   var tbody=form.querySelector('[data-kf-lines]'), add=form.querySelector('[data-kf-add]');if(!tbody||!add||!tbody.firstElementChild)return;
   function minor(v){var m=String(v).trim().match(/^(0|[1-9][0-9]{0,11})(?:\.([0-9]{1,2}))?$/);if(!m)return null;return BigInt(m[1])*100n+BigInt((m[2]||'').padEnd(2,'0')||'0');}
   function fmt(n){var sign=n<0n?'-':'';n=n<0n?-n:n;return sign+(n/100n).toString()+'.'+(n%100n).toString().padStart(2,'0');}
   function update(){var rows=Array.from(tbody.querySelectorAll('[data-kf-line]'));var debit=0n,credit=0n,valid=true;
    rows.forEach(function(row,i){row.querySelectorAll('[data-name]').forEach(function(input){input.name='lines['+i+']['+input.dataset.name+']';});
     var d=minor(row.querySelector('[data-name=debit]').value),c=minor(row.querySelector('[data-name=credit]').value);
     if(d===null||c===null){valid=false;}else{debit+=d;credit+=c;if((d>0n)===(c>0n))valid=false;}
     row.querySelector('[data-kf-remove]').disabled=rows.length<=2;
    });
    form.querySelector('[data-kf-debit]').textContent=fmt(debit);form.querySelector('[data-kf-credit]').textContent=fmt(credit);
    form.querySelector('[data-kf-difference]').textContent=valid?'Difference: '+fmt(debit-credit):'Review line amounts';
    add.disabled=rows.length>=100;return valid&&debit===credit&&debit>0n;
   }
   add.addEventListener('click',function(){if(tbody.children.length>=100)return;var row=tbody.firstElementChild.cloneNode(true);row.querySelectorAll('input,select').forEach(function(x){x.value=x.dataset.name==='debit'||x.dataset.name==='credit'?'0':'';});tbody.appendChild(row);update();row.querySelector('select').focus();});
   tbody.addEventListener('click',function(e){var button=e.target.closest('[data-kf-remove]');if(button&&tbody.children.length>2){button.closest('tr').remove();update();}});
   form.addEventListener('input',update);form.addEventListener('change',update);form.addEventListener('submit',function(e){if(!update()){e.preventDefault();window.alert('Each line must contain a positive debit or credit, and the journal totals must balance.');}});update();
  });
  document.querySelectorAll('.kf-app [data-kf-type]').forEach(function(type){var form=type.closest('form'),cls=form.querySelector('[data-kf-class]');if(!cls)return;function change(){var first=null;Array.from(cls.options).forEach(function(o){var ok=o.dataset.type===type.value;o.hidden=!ok;o.disabled=!ok;if(ok&&!first)first=o;});if(cls.selectedOptions.length&&cls.selectedOptions[0].disabled&&first)cls.value=first.value;}type.addEventListener('change',change);change();});
  var app=document.querySelector('.kf-app');if(!app)return;
  var search=app.querySelector('[data-kf-account-search]'),rows=Array.from(app.querySelectorAll('[data-kf-account-row]'));var type='',code='';
  function accounts(){var count=0,term=search?search.value.toLowerCase():'';rows.forEach(function(row){var ok=(!type||row.dataset.type===type)&&(!code||row.dataset.code===code||row.dataset.parent===code)&&row.textContent.toLowerCase().includes(term);row.hidden=!ok;if(ok)count++;});var out=app.querySelector('[data-kf-account-count]');if(out)out.textContent=count+' matching accounts';}
  if(search)search.addEventListener('input',accounts);
  app.querySelectorAll('[data-kf-filter-type]').forEach(function(btn){btn.addEventListener('click',function(){type=btn.dataset.kfFilterType;code='';accounts();});});
  app.querySelectorAll('[data-kf-filter-account]').forEach(function(btn){btn.addEventListener('click',function(){type='';code=btn.dataset.kfFilterAccount;accounts();});});
  var reportSearch=app.querySelector('[data-kf-report-search]'),reportRows=Array.from(app.querySelectorAll('[data-kf-report-row]')),category='';
  function reports(){var term=reportSearch?reportSearch.value.toLowerCase():'';reportRows.forEach(function(row){row.hidden=(!(!category||row.dataset.category===category)||!row.textContent.toLowerCase().includes(term));});}
  if(reportSearch)reportSearch.addEventListener('input',reports);app.querySelectorAll('[data-kf-category]').forEach(function(btn){btn.addEventListener('click',function(){category=btn.dataset.kfCategory;app.querySelectorAll('[data-kf-category]').forEach(function(b){b.classList.toggle('selected',b===btn);});reports();});});
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
