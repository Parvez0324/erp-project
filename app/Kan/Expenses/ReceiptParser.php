<?php
namespace App\Kan\Expenses;
final class ReceiptParser {
    const FIELDS=['vendor','reference','bill_date','due_date','tax_id','currency','net','tax','amount','description','category'];
    public static function blank():array{return array_fill_keys(self::FIELDS,null);}
    public static function money($value):?string {
        if(!is_string($value)&&!is_int($value))return null;
        $v=preg_replace('/[ ,\x{00A0}]/u','',trim((string)$value));
        if(!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/D',$v))return null;
        $p=explode('.',$v);
        return ltrim($p[0],'0')!==''?ltrim($p[0],'0').'.'.str_pad($p[1]??'',2,'0'):'0.'.str_pad($p[1]??'',2,'0');
    }
    public static function minor($v):int {
        $s=self::money($v);if($s===null)throw new \InvalidArgumentException('Invalid amount.');
        [$a,$b]=explode('.',$s);return (int)$a*100+(int)$b;
    }
    public static function date($value):?string {
        $value=trim((string)$value);
        foreach(['!Y-m-d','!d/m/Y','!d-m-Y','!d.m.Y','!d M Y','!d M, Y','!d F Y'] as $f){
            $d=\DateTimeImmutable::createFromFormat($f,$value);
            $err=\DateTimeImmutable::getLastErrors();
            if($d && (!$err||(!$err['warning_count']&&!$err['error_count'])))return $d->format('Y-m-d');
        }return null;
    }
    private static function capture(string $pattern,string $text):?string {
        return preg_match($pattern,$text,$m)?trim($m[1]):null;
    }
    private static function labelledMoney(string $text,string $labels):?string {
        $values=[];foreach(explode("\n",$text) as $line){
            if(preg_match('/^\s*(?:'.$labels.')\s*[:\-]?\s*(?:INR|AED|USD|EUR|GBP|SAR|QAR|SGD|CAD|AUD|NZD|CHF|₹|Rs\.?|\$)?\s*([0-9][0-9,. ]{0,24})\s*(?:INR|AED|USD|EUR|GBP|SAR|QAR|SGD|CAD|AUD|NZD|CHF)?\s*$/iu',trim($line),$m)){
                $v=self::money($m[1]);if($v!==null)$values[]=$v;
            }
        }$values=array_values(array_unique($values));return count($values)===1?$values[0]:null;
    }
    public static function parse(string $text):array {
        $text=preg_replace('/\r\n?/',"\n",$text);$out=self::blank();
        $out['vendor']=self::capture('/^\s*(?:supplier|vendor|seller|merchant|billed\s+by)(?:\s+name)?\s*[:\-]\s*([^\r\n]{2,160})/imu',$text);
        if($out['vendor']===null){
            foreach(array_slice(explode("\n",$text),0,6) as $line){$line=trim($line);if(preg_match('/^[\p{L}][\p{L}\s&.\-]{3,100}$/u',$line)&&!preg_match('/invoice|receipt|tax|cash memo|bill|original|duplicate|customer|date|address|phone|gstin|trn/i',$line)){
                $out['vendor']=$line;break;
            }}
        }
        $out['reference']=self::capture('/(?:invoice|bill|receipt)\s*(?:no\.?|number|#)\s*[:\-]?\s*([A-Z0-9][A-Z0-9\/_\-.]{1,80})/iu',$text);
        $date='(\d{4}-\d{2}-\d{2}|\d{1,2}[\/\-.]\d{1,2}[\/\-.]\d{4}|\d{1,2}\s+[A-Za-z]{3,9},?\s+\d{4})';
        $out['bill_date']=self::date(self::capture('/(?:invoice\s+date|bill\s+date|receipt\s+date|^\s*date)\s*[:\-]?\s*'.$date.'/imu',$text));
        $out['due_date']=self::date(self::capture('/(?:due\s+date|payment\s+due)\s*[:\-]?\s*'.$date.'/iu',$text));
        $out['tax_id']=self::capture('/(?:supplier\s+GSTIN|seller\s+GSTIN)\s*[:\-]?\s*([0-9A-Z]{15})\b/iu',$text);
        if($out['tax_id']===null&&preg_match_all('/^\s*(?:GSTIN|TRN)\s*[:\-]?\s*([0-9A-Z]{15})\b/imu',$text,$ids) && count(array_unique($ids[1]))===1)$out['tax_id']=$ids[1][0];
        $curr=[];foreach(['INR','AED','USD','EUR','GBP','SAR','QAR','SGD','CAD','AUD','NZD','CHF'] as $c)if(preg_match('/\b'.$c.'\b/i',$text))$curr[]=$c;
        if(preg_match('/₹|\bRs\.?\s*[0-9]/u',$text))$curr[]='INR';
        if(preg_match('/\bAED\b|\bDhs\.?\s*[0-9]/iu',$text))$curr[]='AED';
        $curr=array_unique($curr);$out['currency']=count($curr)===1?reset($curr):null;
        $out['amount']=self::labelledMoney($text,'grand\s+total|invoice\s+total|total\s+payable')??self::labelledMoney($text,'total\s+amount|total');
        $out['net']=self::labelledMoney($text,'sub\s*total|taxable\s+(?:value|amount)|net\s+amount');
        $out['tax']=self::labelledMoney($text,'total\s+(?:tax|gst|vat)|tax\s+amount|vat\s+amount|gst\s+amount');
        if($out['tax']===null){$c=self::labelledMoney($text,'CGST(?:\s+amount)?');$s=self::labelledMoney($text,'SGST(?:\s+amount)?');if($c!==null&&$s!==null)$out['tax']=number_format((self::minor($c)+self::minor($s))/100,2,'.','');else $out['tax']=self::labelledMoney($text,'IGST(?:\s+amount)?');}
        $out['description']=self::capture('/^\s*(?:description|particulars|service)\s*[:\-]\s*([^\r\n]{2,180})/imu',$text);
        $out['category']=self::category($text);
        return $out;
    }
    public static function category(string $text):?string {
        $patterns=['Travel Expense'=>'travel|flight|airline|hotel|railway|taxi|makemytrip','Office Supplies'=>'stationery|office supplies|printer paper','Electricity'=>'electricity|mahavitaran|power bill','Mobile Expenses'=>'airtel|vodafone|telecom|mobile bill','Rent Expense'=>'rent|landlord|lease','Employee Insurance'=>'insurance|premium','Software Subscription'=>'software|subscription|saas|license'];
        $matches=[];foreach($patterns as $name=>$p)if(preg_match('/\b(?:'.$p.')\b/i',$text))$matches[]=$name;
        return count($matches)===1?$matches[0]:null;
    }
    public static function normalize(array $value):array {
        $out=self::blank();
        foreach($out as $k=>$v){$x=$value[$k]??null;if(!is_string($x)||trim($x)==='')continue;
            if(in_array($k,['net','tax','amount'],true))$out[$k]=self::money($x);
            elseif(in_array($k,['bill_date','due_date'],true))$out[$k]=self::date($x);
            elseif($k==='currency')$out[$k]=in_array(strtoupper($x),['INR','AED','USD','EUR','GBP','SAR','QAR','SGD','CAD','AUD','NZD','CHF'],true)?strtoupper($x):null;
            else $out[$k]=mb_substr(trim($x),0,$k==='vendor'?180:($k==='reference'?100:($k==='tax_id'?30:220)));
        }return $out;
    }
}
