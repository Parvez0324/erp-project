(function(){
 'use strict';
 function init(){
  var levels=document.getElementById('ke-levels'),add=document.getElementById('ke-add-level'),template=document.getElementById('ke-level-template');
  if(levels&&add&&template){
   function refresh(){var list=Array.from(levels.querySelectorAll('[data-ke-level]'));list.forEach(function(el,i){el.querySelector('.stepnum').textContent='Level '+(i+1);el.querySelector('select').setAttribute('aria-label','Approver at level '+(i+1));el.querySelector('[data-ke-move="up"]').disabled=i===0;el.querySelector('[data-ke-move="down"]').disabled=i===list.length-1;});add.disabled=list.length>=10;}
   add.addEventListener('click',function(){if(levels.children.length>=10)return;levels.appendChild(template.content.cloneNode(true));refresh();levels.lastElementChild.querySelector('select').focus();});
   levels.addEventListener('click',function(e){var btn=e.target.closest('button');if(!btn)return;var row=btn.closest('[data-ke-level]');if(!row)return;if(btn.hasAttribute('data-ke-remove'))row.remove();else if(btn.dataset.keMove==='up'&&row.previousElementSibling)levels.insertBefore(row,row.previousElementSibling);else if(btn.dataset.keMove==='down'&&row.nextElementSibling)levels.insertBefore(row.nextElementSibling,row);refresh();});refresh();
  }
  // Region-specific form is rendered on the server. JS only improves UAE input feedback.
  var tin=document.getElementById('ke-tin'),participant=document.getElementById('ke-participant');
  var vat=document.getElementById('ke-vat'),trn=document.getElementById('ke-taxid');
  if(tin&&participant){function display(){participant.textContent='0235:'+(tin.value||'—');} tin.addEventListener('input',display);display();}
  if(vat&&trn){function toggleVat(){trn.required=vat.value==='registered';}vat.addEventListener('change',toggleVat);toggleVat();}
  var kind=document.getElementById('ke-reg-type'),authority=document.getElementById('ke-authority'),passport=document.getElementById('ke-passport');
  if(kind&&authority&&passport){function legal(){authority.required=kind.value==='TL';passport.required=kind.value==='PAS';}kind.addEventListener('change',legal);legal();}
  var entity=document.getElementById('ke-entity'),revenue=document.getElementById('ke-revenue');
  if(entity&&revenue){
   function phase(){var a='Select entity and revenue band',b=a;if(entity.value==='government'&&revenue.value==='na'){a='2027-03-31';b='2027-10-01';}else if(entity.value==='business'&&revenue.value==='ge_50m'){a='2026-10-30';b='2027-01-01';}else if(entity.value==='business'&&revenue.value==='lt_50m'){a='2027-03-31';b='2027-07-01';}document.getElementById('ke-appoint').textContent=a;document.getElementById('ke-implement').textContent=b;}
   entity.addEventListener('change',phase);revenue.addEventListener('change',phase);phase();
  }
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
