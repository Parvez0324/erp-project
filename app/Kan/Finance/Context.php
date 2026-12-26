<?php
namespace App\Kan\Finance;
use Illuminate\Support\Facades\Auth;

class Context
{
    public $company; public $settings; public $role; public $actor;
    public static function memberships()
    {
        abort_unless(config('kan_finance.enabled') && Auth::check(),403);
        $user = Auth::user();
        $members = (array) config('kan_finance.memberships.'.$user->id,[]);
        if ((int)($user->role_id ?? 0) === 1) {
            foreach ((array) config('kan_finance.companies',[]) as $key => $cfg) {
                if (is_array($cfg) && !isset($members[$key])) {
                    $members[$key] = 'admin';
                }
            }
        }
        return $members;
    }
    public function __construct($company)
    {
        $members=self::memberships(); $companies=(array)config('kan_finance.companies',[]);
        abort_unless(isset($members[$company],$companies[$company]) && in_array($members[$company],['viewer','maker','approver','admin'],true),403);
        abort_unless(preg_match('/^[a-zA-Z0-9_-]{1,64}$/D',$company),403);
        $this->company=$company; $this->settings=$companies[$company]; $this->role=$members[$company]; $this->actor=(int)Auth::id();
        abort_unless($this->actor>0 && in_array($this->settings['currency']??'', ['INR','AED','USD','EUR','GBP'],true),403);
    }
    public function can($capability)
    {
        $matrix=['read'=>['viewer','maker','approver','admin'],'make'=>['maker','admin'],'post'=>['approver','admin'],'admin'=>['admin']];
        return in_array($this->role,$matrix[$capability]??[],true);
    }
    public function require($capability){abort_unless($this->can($capability),403);}
    public function branches(){return (array)($this->settings['branches']??[]);}
    public function centers(){return (array)($this->settings['cost_centers']??[]);}
    public function currency(){return $this->settings['currency'];}
    public function dimension($branch,$center=null)
    {
        if(!array_key_exists($branch,$this->branches()) || ($center!==null && $center!=='' && !array_key_exists($center,$this->centers()))) throw new \DomainException('Choose a configured branch and cost center.');
        return [$branch,$center?:null];
    }
}
