<?php
namespace App\Kan\EInvoice;

use InvalidArgumentException;
use DateTimeImmutable;
use DateTimeZone;

/** Narrow first release: positive, domestic, standard taxable B2B invoices, base currency. */
class Payload
{
    private static function check($ok,$message) { if (!$ok) throw new InvalidArgumentException($message); }
    private static function required(array $a,$k,$label,$max=100)
    {
        $v=trim((string)($a[$k]??''));
        self::check($v!=='' && strlen($v)<=$max,$label.' is required (max '.$max.' bytes).');
        return $v;
    }
    private static function cents($v)
    {
        $s=(string)$v;
        self::check(preg_match('/^\d{1,10}(\.\d{1,2})?$/D',$s)===1,'Invalid monetary value; use nonnegative amounts with at most two decimals.');
        $a=explode('.',$s); return (int)$a[0]*100+(int)str_pad($a[1]??'',2,'0');
    }
    private static function date($v)
    {
        $d=DateTimeImmutable::createFromFormat('!Y-m-d',(string)$v,new DateTimeZone('UTC'));
        self::check($d && $d->format('Y-m-d')===$v,'Use a valid YYYY-MM-DD date.');
        return $d;
    }
    public static function build(array $x, array $profile, $today = null)
    {
        $country=$x['country']; self::check(in_array($country,['IN','AE'],true),'Unsupported jurisdiction.');
        $s=$x['seller']; $b=$x['buyer']; $in=$country==='IN';
        self::check(($x['currency']??null)===($in?'INR':'AED'),'Only native currency invoices are supported.');
        foreach (['name','address','city','tax_id'] as $k) {
            self::required($s,$k,'Seller '.$k,$k==='address'?100:100);
            self::required($b,$k,'Buyer '.$k,$k==='address'?100:100);
        }
        $date=self::date($x['date']); $tz=new DateTimeZone($in?'Asia/Kolkata':'Asia/Dubai');
        $today=self::date($today?: (new DateTimeImmutable('now',$tz))->format('Y-m-d'));
        self::check($date<=$today,'Future invoices cannot be submitted.');
        $number=self::required($x,'number','Invoice number',$in?16:100);
        if ($in) {
            self::check(preg_match('/^[1-9A-Z][A-Z0-9\/-]{0,15}$/D',$number)===1,'India invoice number must satisfy the IRP 16-character format.');
            foreach ([$s,$b] as $party) {
                self::check(preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/D',$party['tax_id'])===1,'Seller and buyer must have valid-format GSTINs.');
                self::check(preg_match('/^\d{2}$/D',$party['state_code']??'')===1 && substr($party['tax_id'],0,2)===$party['state_code'],'GSTIN state prefix must match state code.');
                self::check(preg_match('/^[1-9]\d{5}$/D',$party['postal_code']??'')===1,'A six-digit PIN code is required for both parties.');
            }
            self::check($s['tax_id']!==$b['tax_id'],'Seller and buyer GSTINs must differ.');
            self::check(($x['place_of_supply']??'')===$b['state_code'],'This release requires place of supply to equal the buyer GSTIN state.');
            self::check(is_bool($profile['aato_10crore_or_more']??null),'Confirm the India 30-day reporting applicability in the tax profile.');
            if ($profile['aato_10crore_or_more']) self::check($date->diff($today)->days < 30,'Invoice exceeds the 30-day IRP reporting window.');
        } else {
            foreach ([$s,$b] as $party) {
                self::check(preg_match('/^\d{15}$/D',$party['tax_id'])===1,'Seller and buyer must have 15-digit UAE VAT TRNs for this supported invoice type.');
                self::check(in_array($party['emirate']??'', UaeProfile::EMIRATES,true),'Select a valid UAE emirate for each party.');
                self::check(preg_match('/^\d{10}$/D',(string)($party['tin']??''))===1 && substr($party['tax_id'],0,10)===$party['tin'],'Verify the 10-digit TIN matches the VAT registration for each party.');
                self::check(($party['endpoint_scheme']??'')===UaeProfile::SCHEME && ($party['endpoint_id']??'')===$party['tin'],'Domestic Peppol participant identifier must use 0235 and the verified TIN.');
            }
            UaeProfile::legal($s);
            self::check($s['tax_id']!==$b['tax_id'],'Seller and buyer TRNs must differ. Same-tax-group transactions require separate review.');
            self::check(self::date($x['due_date']??'') >= $date,'Payment due date must not precede issue date.');
            self::check(isset(UaeProfile::PAYMENT_MEANS[$x['payment_means']??'']),'Select a valid payment means.');
        }
        $lines=[]; $ass=0;$cgst=0;$sgst=0;$igst=0;$vat=0;$j=0;
        self::check(count($x['lines'])>0 && count($x['lines'])<=1000,'Invoice must contain 1–1000 lines.');
        foreach ($x['lines'] as $l) {
            $j++;$label='Line '.$j.': ';
            $name=self::required($l,'name',$label.'description',100);
            self::check(preg_match('/^[1-9]\d{0,5}$/D',(string)$l['qty'])===1,$label.'only positive whole-number quantities supported.');
            $qty=(int)$l['qty']; $unitPrice=self::cents($l['price']); $rate=self::cents($l['rate']);
            self::check($unitPrice>0 && $unitPrice<=10000000000 && $qty*$unitPrice<=100000000000,$label.'amount outside supported range.');
            self::check($rate>0 && $rate<=10000 && ($in || $rate===500),$label.'requires a positive GST rate or UAE standard 5% VAT.');
            $base=$unitPrice*$qty;
            $tax=(int)round($base*$rate/10000,0,PHP_ROUND_HALF_UP);
            $c=0;$sg=0;$ig=0;
            if ($in) {
                self::check(preg_match('/^\d{4}(\d{2})?(\d{2})?$/D',(string)($l['hsn_sac']??''))===1,$label.'enter the applicable HSN/SAC (4, 6 or 8 digits; confirm statutory digit requirement).');
                self::check(!$l['service'] || strlen($l['hsn_sac'])===6,$label.'service SAC must have six digits.');
                $unit=self::required($l,'unit',$label.'GST UQC',3);
                self::check(preg_match('/^[A-Z]{3}$/D',$unit)===1,$label.'invalid UQC format.');
                if ($s['state_code']===$x['place_of_supply']) {
                    $c=(int)round($base*$rate/20000,0,PHP_ROUND_HALF_UP);$sg=$c;$tax=$c+$sg;
                } else $ig=$tax;
                $cgst+=$c;$sgst+=$sg;$igst+=$ig;
                $lines[]=['SlNo'=>(string)$j,'PrdDesc'=>$name,'IsServc'=>$l['service']?'Y':'N','HsnCd'=>$l['hsn_sac'],
                    'Qty'=>$qty,'Unit'=>$unit,'UnitPrice'=>$unitPrice/100,'TotAmt'=>$base/100,'Discount'=>0,
                    'AssAmt'=>$base/100,'GstRt'=>$rate/100,'IgstAmt'=>$ig/100,'CgstAmt'=>$c/100,'SgstAmt'=>$sg/100,
                    'CesRt'=>0,'CesAmt'=>0,'CesNonAdvlAmt'=>0,'StateCesRt'=>0,'StateCesAmt'=>0,'StateCesNonAdvlAmt'=>0,'OthChrg'=>0,
                    'TotItemVal'=>($base+$tax)/100];
            } else {
                $unit=self::required($l,'unit',$label.'UN/ECE unit code',3);
                self::check(preg_match('/^[A-Z0-9]{2,3}$/D',$unit)===1,$label.'invalid UN/ECE unit format.');
                $vat+=$tax;
                $lines[]=['id'=>(string)$j,'description'=>$name,'quantity'=>$qty,'quantityUnitCode'=>$unit,'unitNetPrice'=>$unitPrice/100,
                    'lineNetAmount'=>$base/100,'vatCategory'=>'S','vatRate'=>5,'vatAmount'=>$tax/100,
                    'itemName'=>$name,'itemDescription'=>$name,'itemGrossPrice'=>$unitPrice/100,'priceBaseQuantity'=>1,
                    'vatLineAmountAED'=>$tax/100,'invoiceLineAmountAED'=>($base+$tax)/100];
            }
            self::check(self::cents($l['stored_total'])===$base+$tax,$label.'stored ERP amount differs from calculated taxable amount plus tax. Correct the source or tax rounding before proceeding.');
            $ass+=$base;
        }
        $total=$ass+$cgst+$sgst+$igst+$vat;
        self::check(self::cents($x['erp_total'])===$total,'ERP payable amount does not reconcile to line net plus tax. Nothing was submitted.');
        if ($in) {
            $party=function($p){return ['Gstin'=>$p['tax_id'],'LglNm'=>$p['name'],'Addr1'=>$p['address'],'Loc'=>$p['city'],
                'Pin'=>(int)$p['postal_code'],'Stcd'=>$p['state_code']];};
            $buyer=$party($b);$buyer['Pos']=$x['place_of_supply'];
            return ['Version'=>'1.1','TranDtls'=>['TaxSch'=>'GST','SupTyp'=>'B2B','RegRev'=>'N','IgstOnIntra'=>'N'],
                'DocDtls'=>['Typ'=>'INV','No'=>$number,'Dt'=>$date->format('d/m/Y')],
                'SellerDtls'=>$party($s),'BuyerDtls'=>$buyer,'ItemList'=>$lines,
                'ValDtls'=>['AssVal'=>$ass/100,'CgstVal'=>$cgst/100,'SgstVal'=>$sgst/100,'IgstVal'=>$igst/100,
                  'CesVal'=>0,'StCesVal'=>0,'Discount'=>0,'OthChrg'=>0,'RndOffAmt'=>0,'TotInvVal'=>$total/100]];
        }
        // PINT tax category totals use the taxable category base; do not silently alter ERP amounts.
        self::check($vat===(int)round($ass*5/100,0,PHP_ROUND_HALF_UP),'Line VAT rounding differs from the invoice VAT breakdown. Reconcile with your ASP before submission.');
        $party=function(array $p){
            $p['countryCode']='AE';
            $p['taxScheme']='VAT';
            $p['vatTRN']=$p['tax_id'];
            $p['electronicAddress']=$p['tin'];
            $p['electronicAddressScheme']=UaeProfile::SCHEME;
            return $p;
        };
        // KAN canonical ASP input v2, not a validated PINT-AE XML document.
        // The selected ASP connector must map canonical keys and validate its active PINT-AE rules.
        return ['format'=>'KAN-AE-ASP-INPUT-2','invoiceNumber'=>$number,'invoiceTypeCode'=>'380',
            'invoiceTransactionTypeCode'=>'00000000','issueDate'=>$x['date'],
            'paymentDueDate'=>$x['due_date'],'paymentMeansCode'=>$x['payment_means'],'currency'=>'AED',
            'specificationIdentifier'=>'urn:peppol:pint:billing-1@ae-1','businessProcessType'=>'urn:peppol:bis:billing',
            'seller'=>$party($s),'buyer'=>$party($b),'invoiceLines'=>$lines,
            'vatBreakdown'=>[['category'=>'S','rate'=>5,'taxableAmount'=>$ass/100,'taxAmount'=>$vat/100]],
            'totals'=>['lineNetTotal'=>$ass/100,'taxExclusiveAmount'=>$ass/100,'taxAmount'=>$vat/100,'taxInclusiveAmount'=>$total/100,'payableAmount'=>$total/100]];
    }
    public static function documentKey(array $x)
    {
        $year=(int)substr($x['date'],0,4);
        if ((int)substr($x['date'],5,2)<4) $year--;
        return hash('sha256',implode('|',[$x['country'],strtoupper($x['seller']['tax_id']),$x['country']==='IN'?$year:'', 'INV',strtoupper($x['number'])]));
    }
}
