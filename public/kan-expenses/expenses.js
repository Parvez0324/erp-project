(function(){
'use strict';
var modal=document.getElementById('ke-upload'),last=null;
if(modal){
 var open=function(e){last=e.currentTarget;modal.hidden=false;var input=document.getElementById('ke-bill');if(input)input.focus();};
 var close=function(){modal.hidden=true;if(last)last.focus();};
 document.querySelectorAll('[data-open-upload]').forEach(function(b){b.addEventListener('click',open);});
 modal.querySelectorAll('[data-close-upload]').forEach(function(b){b.addEventListener('click',close);});
 modal.addEventListener('click',function(e){if(e.target===modal)close();});
 document.addEventListener('keydown',function(e){if(modal.hidden)return;if(e.key==='Escape')close();if(e.key==='Tab'){
   var nodes=Array.from(modal.querySelectorAll('button:not([disabled]),input:not([disabled]),a[href]')),first=nodes[0],end=nodes[nodes.length-1];if(e.shiftKey&&document.activeElement===first){e.preventDefault();end.focus();}else if(!e.shiftKey&&document.activeElement===end){e.preventDefault();first.focus();}
 }});
 var file=document.getElementById('ke-bill');file.addEventListener('change',function(){document.getElementById('ke-file-name').textContent=file.files.length?file.files[0].name:'No file selected';});
 var upload=modal.querySelector('[data-upload-form]');upload.addEventListener('submit',function(){upload.querySelector('[data-extract]').disabled=true;document.getElementById('ke-progress').hidden=false;});
}
document.querySelectorAll('[data-auto-submit]').forEach(function(el){el.addEventListener('change',function(){el.form.submit();});});

var review=document.getElementById('ke-review-form');
if(review){
 var pay=document.getElementById('ke-payment-fields'),due=review.querySelector('[name=due_date]'),reconcile=document.getElementById('ke-reconcile'),base=review.dataset.base;
 var billBox=document.getElementById('ke-bill-fx'),paymentBox=document.getElementById('ke-payment-fx');
 var currency=review.querySelector('[name=currency]'),amount=review.querySelector('[name=amount]');
 function field(name){return review.querySelector('[name="'+name+'"]');}
 function cents(str){if(!/^\d{1,12}(\.\d{1,2})?$/.test(str))return null;var p=str.split('.');return BigInt(p[0])*100n+BigInt((p[1]||'').padEnd(2,'0'));}
 function rateUnits(str){if(!/^\d{1,8}(\.\d{1,8})?$/.test(str))return null;var p=str.split('.');var r=BigInt(p[0])*100000000n+BigInt((p[1]||'').padEnd(8,'0'));return r>0n?r:null;}
 function formatted(value){if(value===null||value<1n||value>99999999999999n)return '—';return base+' '+(value/100n).toString()+'.'+(value%100n).toString().padStart(2,'0');}
 function convert(rate){var a=cents(amount.value),r=rateUnits(rate);if(a===null||r===null)return null;return (a*r+50000000n)/100000000n;}
 function setBox(box,visible){if(!box)return;box.hidden=!visible;box.querySelectorAll('input,button').forEach(function(x){x.disabled=!visible;if(x.tagName==='INPUT')x.required=visible;});}
 function update(){
  var selected=review.querySelector('[name=intent]:checked');if(!selected||!pay)return;
  var paid=selected.value==='paid',foreign=!!currency.value&&currency.value!==base;
  pay.hidden=!paid;pay.querySelectorAll('input,select,button').forEach(function(x){x.disabled=!paid;x.required=paid&&['payment_account_id','payment_date','base_account_confirm'].indexOf(x.name)!==-1;});
  due.required=!paid;setBox(billBox,foreign);setBox(paymentBox,paid&&foreign);
  review.querySelectorAll('[data-doc-code]').forEach(function(x){x.textContent=currency.value||'document currency';});
  document.getElementById('ke-bill-base').textContent=currency.value?formatted(convert(foreign?field('bill_fx_rate').value:'1')):'—';
  document.getElementById('ke-payment-base').textContent=currency.value?formatted(convert(foreign?field('payment_fx_rate').value:'1')):'—';
 }
 function reconcileAmounts(){var net=cents(field('net').value),tax=cents(field('tax').value),total=cents(amount.value);if(net===null||tax===null||total===null){reconcile.hidden=true;return;}reconcile.hidden=false;var ok=net+tax===total;reconcile.textContent=ok?'Subtotal + tax matches total.':'Subtotal + tax does not match total. Verify the original bill.';reconcile.classList.toggle('error',!ok);}
 review.addEventListener('change',function(){update();reconcileAmounts();});review.addEventListener('input',function(){update();reconcileAmounts();});
 currency.addEventListener('change',function(){
  if(!billBox)return;
  ['bill','payment'].forEach(function(prefix){['rate','date','source'].forEach(function(v){var x=field(prefix+'_fx_'+v);if(x)x.value='';});var status=document.getElementById('ke-'+prefix+'-rate-status');if(status)status.textContent='Currency changed. Verify a new rate.';});
  update();
 });
 review.querySelectorAll('[data-load-rate]').forEach(function(button){button.addEventListener('click',async function(){
  var prefix=button.dataset.loadRate,date=field(prefix==='bill'?'bill_date':'payment_date').value,code=currency.value;
  var status=document.getElementById('ke-'+prefix+'-rate-status');
  if(!date||!code){status.textContent='Choose document currency and transaction date first.';return;}
  button.disabled=true;status.textContent='Looking up verified rate…';
  try{
   var url=new URL(review.dataset.quoteUrl,window.location.href);url.searchParams.set('currency',code);url.searchParams.set('date',date);
   var response=await fetch(url.toString(),{credentials:'same-origin',headers:{'Accept':'application/json'}});
   if(!response.ok)throw new Error('Request failed');
   var result=await response.json();
   if(currency.value!==code||field(prefix==='bill'?'bill_date':'payment_date').value!==date){status.textContent='Currency or date changed. Request a new rate.';return;}
   if(!result.rate){status.textContent='No master rate for the exact date. Enter a verified rate manually.';return;}
   field(prefix+'_fx_rate').value=result.rate;field(prefix+'_fx_date').value=result.date;field(prefix+'_fx_source').value=result.source;
   status.textContent='Verified master entry loaded. Confirm it applies to this transaction.';update();
  }catch(e){status.textContent='Rate lookup failed. Enter a verified rate manually.';}
  finally{if(button.closest('[hidden]')===null)button.disabled=false;}
 });});
 update();reconcileAmounts();
}
document.querySelectorAll('[data-discard-form]').forEach(function(f){f.addEventListener('submit',function(e){if(!window.confirm('Discard this unrecorded receipt?'))e.preventDefault();});});
})();
