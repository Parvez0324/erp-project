<?php
namespace App\Kan\Finance;
class Money
{
    // All amounts are integral minor units. Reject floating point, exponent,
    // excessive precision, negative input and amounts exceeding the safe cap.
    const MAX=99999999999999;
    public static function parse($input)
    {
        $s=trim((string)$input);
        if(!preg_match('/^(0|[1-9][0-9]{0,11})(?:\.([0-9]{1,2}))?$/D',$s,$m)) throw new \DomainException('Use a non-negative amount with up to two decimal places.');
        $value=(int)$m[1]*100+(int)str_pad($m[2]??'',2,'0');
        if($value>self::MAX) throw new \DomainException('Amount exceeds permitted limit.');
        return $value;
    }
    public static function decimal($amount)
    {
        $n=(int)$amount; $a=abs($n);
        return ($n<0?'-':'').intdiv($a,100).'.'.str_pad((string)($a%100),2,'0',STR_PAD_LEFT);
    }
    public static function display($amount,$currency='INR')
    {
        $n=(int)$amount; $a=abs($n); $whole=(string)intdiv($a,100);
        if($currency==='INR' && strlen($whole)>3){
            $last=substr($whole,-3); $head=substr($whole,0,-3);
            $whole=implode(',',str_split(strrev($head),2)); $whole=strrev($whole).','.$last;
        }else{$whole=preg_replace('/\B(?=(\d{3})+(?!\d))/',',',$whole);}
        $symbol=['INR'=>'₹','AED'=>'AED ','USD'=>'$','EUR'=>'€','GBP'=>'£'][$currency]??$currency.' ';
        return ($n<0?'-':'').$symbol.$whole.'.'.str_pad((string)($a%100),2,'0',STR_PAD_LEFT);
    }
    public static function balanced(array $lines)
    {
        if(count($lines)<2 || count($lines)>100) throw new \DomainException('Use 2–100 journal lines.');
        $debit=0;$credit=0;
        foreach($lines as $line){
            $d=$line['debit'];$c=$line['credit'];
            if(!is_int($d)||!is_int($c)||$d<0||$c<0||$d>self::MAX||$c>self::MAX||($d>0)==($c>0)) throw new \DomainException('Each journal line must contain exactly one positive debit or credit.');
            $debit+=$d;$credit+=$c;
        }
        if($debit!==$credit || $debit===0) throw new \DomainException('Debit and credit totals must match and be positive.');
        return $debit;
    }
}
