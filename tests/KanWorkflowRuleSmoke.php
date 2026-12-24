<?php
require __DIR__.'/../app/Kan/Workflow/RuleSet.php';
use App\Kan\Workflow\RuleSet;
function expect($condition,$message){if(!$condition)throw new RuntimeException($message);}
function invalid(callable $f,$message){try{$f();}catch(InvalidArgumentException $e){return;}throw new RuntimeException($message);}
$rules=RuleSet::normalize([
 ['name'=>'High INR','currency'=>'INR','min'=>'50000.01','max'=>null,'levels'=>[2,3]],
 ['name'=>'Standard INR','currency'=>'INR','min'=>'0','max'=>'50000.00','levels'=>[4]],
 ['name'=>'Default','currency'=>'ANY','min'=>null,'max'=>null,'levels'=>[5]]
],true);
expect(RuleSet::choose($rules,'INR','50000.00')['levels']===[4],'Boundary standard');
expect(RuleSet::choose($rules,'INR','50000.01')['levels']===[2,3],'Boundary high');
expect(RuleSet::choose($rules,'AED','50000.01')['levels']===[5],'No cross-currency comparison');
expect(RuleSet::minor('999999999999.99')===99999999999999,'Exact high value');
invalid(function()use($rules){RuleSet::choose($rules,null,'100.00');},'Unknown currency accepted conditional policy');
invalid(function(){RuleSet::normalize([['name'=>'Bad','currency'=>'INR','min'=>'0','max'=>null,'levels'=>[2]]],true);},'Missing fallback accepted');
invalid(function(){RuleSet::normalize([['name'=>'Bad','currency'=>'ANY','levels'=>[2,2]]],true);},'Duplicate reviewer accepted');
invalid(function(){RuleSet::minor('0.001');},'Fractional minor unit accepted');
invalid(function(){RuleSet::normalize([['name'=>'Bad','currency'=>'ANY','min'=>'10','levels'=>[2]]],true);},'Mixed-currency amount accepted');
invalid(function(){RuleSet::normalize([['name'=>'Bad','currency'=>'ANY','levels'=>[2]],['name'=>'Other','currency'=>'INR','levels'=>[3]]],true);},'Fallback not last accepted');
expect(RuleSet::normalize([],false)===[],'Disabled empty policy');
echo "Workflow rule smoke tests passed.\n";
