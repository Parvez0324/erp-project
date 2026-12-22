<?php
// No Laravel boot, database or network required. PHP >= 7.3.
require __DIR__.'/../app/Kan/EInvoice/Payload.php';
require __DIR__.'/../app/Kan/EInvoice/UaeProfile.php';
use App\Kan\EInvoice\Payload;
use App\Kan\EInvoice\UaeProfile;
function check($result,$label) {if (!$result) throw new RuntimeException('FAIL: '.$label);echo "PASS: ".$label.PHP_EOL;}
function rejects(callable $fn,$label) {try{$fn();}catch(InvalidArgumentException $e){echo "PASS: ".$label." rejected".PHP_EOL;return;}throw new RuntimeException('FAIL: '.$label);}
$in=['country'=>'IN','currency'=>'INR','number'=>'TEST-001','date'=>'2026-12-01','place_of_supply'=>'27',
 'seller'=>['name'=>'SYNTHETIC TEST SELLER','tax_id'=>'27ABCDE1234F1Z9','address'=>'Test street','city'=>'Mumbai','state_code'=>'27','postal_code'=>'400001'],
 'buyer'=>['name'=>'SYNTHETIC TEST BUYER','tax_id'=>'27ABCDE5678G1Z8','address'=>'Test street','city'=>'Mumbai','state_code'=>'27','postal_code'=>'400002'],
 'lines'=>[['id'=>'1','name'=>'Test consulting','service'=>true,'qty'=>'2','price'=>'1000.00','rate'=>'18','stored_total'=>'2360.00','hsn_sac'=>'998313','unit'=>'OTH']],'erp_total'=>'2360.00'];
$p=['aato_10crore_or_more'=>true];
$a=Payload::build($in,$p,'2026-12-16');
check($a['ValDtls']['TotInvVal']===2360 || $a['ValDtls']['TotInvVal']===2360.0,'India value');
check($a['ValDtls']['CgstVal']==180 && $a['ValDtls']['SgstVal']==180 && $a['ValDtls']['IgstVal']==0,'India same-state tax split');
$inter=$in;$inter['buyer']['tax_id']='29ABCDE5678G1Z8';$inter['buyer']['state_code']='29';$inter['place_of_supply']='29';
$a=Payload::build($inter,$p,'2026-12-16');check($a['ValDtls']['IgstVal']==360 && $a['ValDtls']['CgstVal']==0,'India inter-state IGST');
rejects(function()use($in,$p){Payload::build($in,$p,'2026-12-31');},'India 30-day cutoff');
$bad=$in;$bad['erp_total']='2359.00';rejects(function()use($bad,$p){Payload::build($bad,$p,'2026-12-16');},'unreconciled total');
$bad=$in;$bad['lines'][0]['hsn_sac']='';rejects(function()use($bad,$p){Payload::build($bad,$p,'2026-12-16');},'missing SAC');
$ae=['country'=>'AE','currency'=>'AED','number'=>'TEST-AE-001','date'=>'2026-12-01','due_date'=>'2026-12-31','payment_means'=>'30',
 'seller'=>['name'=>'SYNTHETIC UAE SELLER','tax_id'=>'100000000000001','address'=>'Test street','city'=>'Dubai','emirate'=>'Dubai','tin'=>'1000000000','endpoint_id'=>'1000000000','endpoint_scheme'=>'0235','legal_registration_type'=>'TL','legal_registration_id'=>'SYNTHETIC-123','registration_authority'=>'Test authority'],
 'buyer'=>['name'=>'SYNTHETIC UAE BUYER','tax_id'=>'200000000000002','address'=>'Test street','city'=>'Dubai','emirate'=>'Dubai','tin'=>'2000000000','endpoint_id'=>'2000000000','endpoint_scheme'=>'0235'],
 'lines'=>[['id'=>'1','name'=>'Test service','service'=>true,'qty'=>'2','price'=>'1000.00','rate'=>'5','stored_total'=>'2100.00','hsn_sac'=>'','unit'=>'C62']],'erp_total'=>'2100.00'];
$a=Payload::build($ae,[],'2026-12-16');
check($a['format']==='KAN-AE-ASP-INPUT-2' && $a['totals']['payableAmount']==2100 && $a['totals']['taxAmount']==100,'UAE canonical ASP input');
$bad=$ae;$bad['buyer']['endpoint_id']='';rejects(function()use($bad){Payload::build($bad,[],'2026-12-16');},'missing UAE endpoint');
$bad=$ae;$bad['lines'][0]['rate']='0';rejects(function()use($bad){Payload::build($bad,[],'2026-12-16');},'unsupported zero-rated transaction');
check(Payload::documentKey($in)!==Payload::documentKey($ae),'jurisdiction-specific document identity');
check($a['seller']['electronicAddressScheme']==='0235' && $a['invoiceTransactionTypeCode']==='00000000' && $a['paymentMeansCode']==='30','UAE mandatory metadata');
$bad=$ae;$bad['seller']['registration_authority']='';rejects(function()use($bad){Payload::build($bad,[],'2026-12-16');},'missing UAE licence authority');
$bad=$ae;$bad['buyer']['tin']='1234567890';rejects(function()use($bad){Payload::build($bad,[],'2026-12-16');},'TIN / VAT TRN mismatch');
$bad=$ae;$bad['buyer']['endpoint_scheme']='0000';rejects(function()use($bad){Payload::build($bad,[],'2026-12-16');},'incorrect Peppol scheme');
$bad=$ae;$bad['payment_means']='invalid';rejects(function()use($bad){Payload::build($bad,[],'2026-12-16');},'invalid payment means');
$base=$ae['seller']+['country'=>'AE','vat_status'=>'registered','entity_type'=>'business','revenue_band'=>'ge_50m','scope_status'=>'in_scope','onboarding_status'=>'onboarded','mandatory_confirmed'=>true];
$profile=UaeProfile::normalize($base);
check($profile['endpoint_id']==='1000000000' && $profile['uae_profile_version']===2,'UAE profile normalization');
UaeProfile::assertSupported($profile,'sandbox');
$non=$base;$non['vat_status']='not_registered';$non['tax_id']='';$non=UaeProfile::normalize($non);
check($non['tax_id']===$non['tin'],'Non-VAT profile uses TIN without VAT TRN');
rejects(function()use($non){UaeProfile::assertSupported($non,'local');},'non-VAT submission blocked');
$bad=$profile;$bad['onboarding_status']='in_progress';rejects(function()use($bad){UaeProfile::assertSupported($bad,'sandbox');},'external submission before ASP onboarding');
check(UaeProfile::phase('business','ge_50m')['implement']==='2027-01-01' && UaeProfile::phase('government','na')['implement']==='2027-10-01','UAE mandate phases');
echo 'ALL SMOKE TESTS PASSED. Synthetic values only; no statutory validation performed.'.PHP_EOL;
