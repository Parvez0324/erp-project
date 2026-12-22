<?php
require_once __DIR__.'/../app/Kan/Finance/Money.php';
use App\Kan\Finance\Money;
$ok=0;
function check($condition,$name){global $ok;if(!$condition)throw new RuntimeException('FAIL: '.$name);echo "PASS: $name\n";$ok++;}
function reject(callable $fn,$name){try{$fn();}catch(DomainException $e){check(true,$name);return;}throw new RuntimeException('FAIL: '.$name);}
check(PHP_INT_SIZE===8,'64-bit integer runtime');
check(Money::parse('123.45')===12345,'exact minor unit conversion');
check(Money::parse('0.1')===10,'one decimal conversion');
check(Money::decimal(-12345)==='-123.45','signed decimal');
check(Money::display(5284000000,'INR')==='₹5,28,40,000.00','Indian digit grouping');
check(Money::display(123456,'USD')==='$1,234.56','international digit grouping');
reject(function(){Money::parse('1e3');},'scientific notation rejected');
reject(function(){Money::parse('-10');},'negative input rejected');
reject(function(){Money::parse('1.001');},'extra decimal rejected');
reject(function(){Money::parse('1000000000000');},'overflow cap rejected');
check(Money::balanced([['debit'=>100,'credit'=>0],['debit'=>0,'credit'=>100]])===100,'balanced journal');
reject(function(){Money::balanced([['debit'=>100,'credit'=>0],['debit'=>0,'credit'=>99]]);},'unbalanced rejected');
reject(function(){Money::balanced([['debit'=>100,'credit'=>100],['debit'=>0,'credit'=>0]]);},'two-sided line rejected');
echo "$ok checks passed.\n";
