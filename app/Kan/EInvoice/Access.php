<?php
namespace App\Kan\EInvoice;
use Modules\Sale\Entities\Sale;

class Access
{
    public static function active($user) {return $user && (bool)$user->is_active;}
    public static function admin($user=null) {
        $user=$user?:auth()->user();
        return self::active($user) && optional($user->role)->type==='system_user';
    }
    public static function owner(Sale $sale,$user=null) {
        $user=$user?:auth()->user();
        return self::active($user) && (self::admin($user) || ((int)$sale->created_by===(int)$user->id && (int)$user->id>0));
    }
    public static function adminOnly(){abort_unless(self::admin(),403);}
}
