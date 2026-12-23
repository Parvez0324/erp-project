<?php
namespace App\Kan\Workflow;
use InvalidArgumentException;
final class RuleSet
{
    // Exact integer minor units; decimal strings only, nonnegative, max 12 whole digits.
    public static function minor($value): int
    {
        if (!is_int($value) && !is_string($value)) throw new InvalidArgumentException('Use decimal amounts, not floating-point values.');
        if (!preg_match('/^([0-9]{1,12})(?:\.([0-9]{1,2}))?$/D', (string)$value, $m))
            throw new InvalidArgumentException('Use a nonnegative amount with up to two decimal places.');
        return ((int)$m[1])*100+(int)str_pad($m[2]??'',2,'0',STR_PAD_RIGHT);
    }
    public static function normalize(array $rules, bool $enabled): array
    {
        if (count($rules)>20 || ($enabled && !$rules)) throw new InvalidArgumentException('Add 1–20 rules when enabling approval.');
        $out=[]; $fallback=0; $names=[];
        foreach(array_values($rules) as $i=>$r) {
            if (!is_array($r)) throw new InvalidArgumentException('Invalid rule.');
            $name=trim((string)($r['name']??'')); $currency=strtoupper(trim((string)($r['currency']??'')));
            if ($name==='' || strlen($name)>100 || isset($names[strtolower($name)])) throw new InvalidArgumentException('Rule names must be unique and 1–100 characters.');
            $names[strtolower($name)]=true;
            if (!in_array($currency,['ANY','INR','AED','USD','EUR','GBP'],true)) throw new InvalidArgumentException('Choose a supported currency.');
            $min=($r['min']??'')==='' || ($r['min']??null)===null ? null : self::minor($r['min']);
            $max=($r['max']??'')==='' || ($r['max']??null)===null ? null : self::minor($r['max']);
            if ($currency==='ANY' && ($min!==null||$max!==null)) throw new InvalidArgumentException('Amount conditions require a specific currency.');
            if ($min!==null && $max!==null && $min>$max) throw new InvalidArgumentException('Minimum cannot exceed maximum.');
            if ($currency==='ANY') { $fallback++; if ($i!==count($rules)-1) throw new InvalidArgumentException('The any-currency fallback must be last.'); }
            $levels=$r['levels']??[];
            if(!is_array($levels)||count($levels)<1||count($levels)>10) throw new InvalidArgumentException('Choose one to ten ordered approvers per rule.');
            $ids=[]; foreach($levels as $uid) {
                if (!is_scalar($uid)||!ctype_digit((string)$uid)||(int)$uid<1) throw new InvalidArgumentException('Select a valid active user for every level.');
                $ids[]=(int)$uid;
            }
            if (count($ids)!==count(array_unique($ids))) throw new InvalidArgumentException('Approvers must be distinct within a rule.');
            $out[]=['name'=>$name,'currency'=>$currency,'min'=>$min===null?null:self::decimal($min),'max'=>$max===null?null:self::decimal($max),'levels'=>$ids];
        }
        if (($enabled && $fallback!==1)||$fallback>1) throw new InvalidArgumentException('An enabled policy requires one final any-currency fallback rule.');
        return $out;
    }
    public static function decimal(int $minor): string { return intdiv($minor,100).'.'.str_pad((string)($minor%100),2,'0',STR_PAD_LEFT); }
    public static function choose(array $rules, ?string $currency, $amount): array
    {
        // Unknown currency/amount can only match unconditional fallback; never compare unlike currencies.
        if($currency!==null&&!preg_match('/^[A-Z]{3}$/D',$currency)) throw new InvalidArgumentException('Invalid document currency.');
        foreach($rules as $r) {
            if ($r['currency']==='ANY') {
                // If specific amount rules exist but document metadata is missing, do not silently bypass them.
                if (($currency===null||$amount===null) && count($rules)>1) throw new InvalidArgumentException('Document currency and amount must be verified before applying conditional rules.');
                return $r;
            }
            if ($currency!==$r['currency'] || $amount===null) continue;
            $n=self::minor($amount);
            if (($r['min']===null || $n>=self::minor($r['min'])) && ($r['max']===null||$n<=self::minor($r['max']))) return $r;
        }
        throw new InvalidArgumentException('No applicable approval rule; contact your administrator.');
    }
}
