<?php
namespace App\Kan\Expenses;
final class Fx {
    // These currencies have two minor-unit decimals, matching the existing ERP schema.
    const CURRENCIES=['INR','AED','USD','EUR','GBP','SAR','QAR','SGD','CAD','AUD','NZD','CHF'];
    public static function currencies():array {return self::CURRENCIES;}
    public static function rate($value):string {
        if(!is_string($value)&&!is_int($value))throw new \InvalidArgumentException('Enter a decimal exchange rate.');
        $s=trim((string)$value);
        if(!preg_match('/^\d{1,8}(?:\.\d{1,8})?$/D',$s))throw new \InvalidArgumentException('Rate must have up to 8 whole digits and 8 decimals.');
        $p=explode('.',$s);$whole=ltrim($p[0],'0');if($whole==='')$whole='0';
        $fraction=str_pad($p[1]??'',8,'0');
        if($whole==='0'&&$fraction==='00000000')throw new \InvalidArgumentException('Exchange rate must be greater than zero.');
        return $whole.'.'.$fraction;
    }
    // Pure decimal multiplication using digit arrays, no binary float or BCMath dependency.
    private static function multiply(string $a,string $b):string {
        $a=ltrim($a,'0');$b=ltrim($b,'0');if($a===''||$b==='')return '0';
        $out=array_fill(0,strlen($a)+strlen($b),0);
        for($i=strlen($a)-1;$i>=0;$i--)for($j=strlen($b)-1;$j>=0;$j--)$out[$i+$j+1]+=((int)$a[$i])*((int)$b[$j]);
        for($k=count($out)-1;$k>0;$k--){$out[$k-1]+=intdiv($out[$k],10);$out[$k]%=10;}
        return ltrim(implode('',$out),'0')?:'0';
    }
    public static function convert($amount,$rate):string {
        $minor=ReceiptParser::minor($amount);
        $rate=self::rate($rate);
        $product=str_pad(self::multiply((string)$minor,str_replace('.','',$rate)),9,'0',STR_PAD_LEFT);
        $rounded=ltrim(substr($product,0,-8),'0')?:'0';
        if(strlen($rounded)>14)throw new \InvalidArgumentException('Converted amount exceeds native voucher limit.');
        $cents=(int)$rounded;
        if((int)substr($product,-8,1)>=5)$cents++;
        if($cents<1||$cents>99999999999999)throw new \InvalidArgumentException('Converted amount must be at least 0.01 and within voucher limit.');
        return intdiv($cents,100).'.'.str_pad((string)($cents%100),2,'0',STR_PAD_LEFT);
    }
    public static function snapshot(string $document,string $base,string $amount,?string $rate,?string $date,?string $source,string $transactionDate):array {
        if(!in_array($document,self::currencies(),true)||!in_array($base,self::currencies(),true))throw new \InvalidArgumentException('Unsupported currency.');
        if($document===$base){$rate='1';$date=$transactionDate;$source='Base currency (parity)';}
        else{
            if(!$date||ReceiptParser::date($date)!==$date||$date>$transactionDate)throw new \InvalidArgumentException('Choose a verified rate date on or before the transaction date.');
            if(!$source||trim($source)==='')throw new \InvalidArgumentException('Enter the verified exchange-rate source.');
        }
        $rate=self::rate($rate);
        $value=self::convert($amount,$rate);
        return ['rate'=>$rate,'date'=>$date,'source'=>trim((string)$source),'amount'=>$value];
    }
}
