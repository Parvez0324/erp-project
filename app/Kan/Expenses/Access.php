<?php
namespace App\Kan\Expenses;
use Illuminate\Support\Facades\Schema;
use Modules\Inventory\Entities\ShowRoom;
final class Access {
    public static function admin():bool {
        $u=auth()->user();return $u && (bool)$u->is_active && optional($u->role)->type==='system_user';
    }
    public static function scope(bool $write=false):int {
        abort_unless(config('kan_expenses.enabled') && Schema::hasTable('kan_expense_receipts') && Schema::hasColumn('kan_expense_receipts','base_currency') && Schema::hasTable('kan_expense_fx_rates'),503,'Expenses workspace must be enabled in an isolated company database and migrated.');
        $u=auth()->user();abort_unless($u && (bool)$u->is_active,403);
        $id=(int)session('showroom_id');abort_unless($id>0 && ShowRoom::whereKey($id)->where('status',1)->exists(),403,'Select an authorized active showroom.');
        if(!self::admin()){
            $members=(array)config('kan_expenses.memberships',[]);
            $allowed=array_map('intval',(array)($members[$u->id]??[]));
            abort_unless(in_array($id,$allowed,true) && permissionCheck('expenses.show'),403);
            if($write)abort_unless(permissionCheck('expenses.create'),403);
        }
        return $id;
    }
    public static function canWrite(int $scope):bool {
        return self::admin() || (auth()->check() && permissionCheck('expenses.create') && in_array($scope,array_map('intval',(array)(config('kan_expenses.memberships',[])[auth()->id()]??[])),true));
    }
}
