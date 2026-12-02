<?php

namespace App\Traits;
use Modules\Account\Entities\ChartAccount;
use Modules\Setup\Entities\Tax;

trait Accounts
{
   
    public function defaultSalesAccount()
    {
        return ChartAccount::where('code', '04-15')->first()->id;
    }

    public function defaultSalesReturnAccount()
    {
        return ChartAccount::where('code', '03-23')->first();
    }

    public function defaultProductTaxAccount()
    {
        return ChartAccount::where('code', '02-12-13')->first()->id;
    }

    public function othersTaxAccountByTaxId($id)
    {
        if(Tax::findOrFail($id)->account){
            return Tax::findOrFail($id)->account->id;
        }else{
            return $this->defaultProductTaxAccount();
        }
    }

    public function shippingOrOthersChargeIncome()
    {
        return ChartAccount::where('code', '04-16-28')->first()->id;
    }

    public function shippingOrOthersChargeExpense()
    {
        return ChartAccount::where('code', '01-27')->first()->id;
    }

    public function defaultOtherPurchaseTaxAccount()
    {
        return ChartAccount::where('code', '01-27')->first()->id;
    }

    public function defaultPurchaseAccount()
    {
        return ChartAccount::where('code', '01-07')->first()->id;
    }

    public function defaultPurchaseReturnAccount()
    {
        return ChartAccount::where('code', '04-24')->first();
    }

    public function defaultCostofGoodsSoldAccount()
    {
        return ChartAccount::where('code', '03-19')->first()->id;
    }

    public function defaultWalkInCustomerAccount()
    {
        return ChartAccount::where('code', '01-05-25')->first();
    }

    public function inventoryBankAccount($account_id)
    {
        return ChartAccount::findOrFail($account_id)->id;
    }

    public function AccountFind($contactable_id, $contactable_type)
    {
        $account = ChartAccount::where('contactable_id', $contactable_id)->where('contactable_type', $contactable_type)->first();
        if (!$account && $contactable_type == 'Modules\Contact\Entities\ContactModel') {
            $contact = \Modules\Contact\Entities\ContactModel::find($contactable_id);
            if ($contact) {
                $chart_account = new ChartAccount;
                $chart_account->level = 2;
                $chart_account->is_group = 0;
                $chart_account->name = $contact->name;
                $chart_account->status = 1;
                if ($contact->contact_type == "Supplier") {
                    $chart_account->parent_id = 8;
                    $chart_account->type = 2;
                } else {
                    $chart_account->parent_id = 3;
                    $chart_account->type = 1;
                }
                $chart_account->contactable_type = "Modules\Contact\Entities\ContactModel";
                $chart_account->contactable_id = $contact->id;
                $chart_account->save();
                $chart_account->update(['code' => '0' . $chart_account->type . '-' . sprintf("%02d", $chart_account->parent_id) . '-' . $chart_account->id]);
                return $chart_account;
            }
        }
        return $account;
    }

    public function GetAccountId($contactable_id, $contactable_type)
    {
        $account = $this->AccountFind($contactable_id, $contactable_type);
        return $account ? $account->id : null;
    }

    public function defaultRetailEarningProfitAccount()
    {
        return  ChartAccount::where('code','02-14')->first()->id;
    }
}
