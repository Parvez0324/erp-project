<?php

namespace Modules\Sale\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $customer = explode('-', $this->customer_id);
        $arr = [];
        if (count($customer) > 1){
            $arr['customer'] = $customer[1];
            $arr['type'] = $customer[0];
        }

        if ($this->has('product_price') && is_array($this->product_price)) {
            $arr['product_price'] = array_map(function($p) {
                return (float) str_replace([',', ' '], '', $p);
            }, $this->product_price);
        }
        if ($this->has('product_quantity') && is_array($this->product_quantity)) {
            $arr['product_quantity'] = array_map(function($q) {
                return (float) str_replace([',', ' '], '', $q);
            }, $this->product_quantity);
        }
        if ($this->has('product_discount') && is_array($this->product_discount)) {
            $arr['product_discount'] = array_map(function($d) {
                return (float) str_replace([',', ' ', '%'], '', $d);
            }, $this->product_discount);
        }
        if ($this->has('product_tax') && is_array($this->product_tax)) {
            $arr['product_tax'] = array_map(function($t) {
                return (float) str_replace([',', ' ', '%'], '', $t);
            }, $this->product_tax);
        }
        if ($this->has('item_amount')) {
            $arr['item_amount'] = (float) str_replace([',', ' '], '', $this->item_amount);
        }
        if ($this->has('total_amount')) {
            $arr['total_amount'] = (float) str_replace([',', ' '], '', $this->total_amount);
        }
        if ($this->has('total_discount_amount')) {
            $arr['total_discount_amount'] = (float) str_replace([',', ' '], '', $this->total_discount_amount);
        }

        $this->merge($arr);
    }


    public function rules()
    {
        $rules = [
            "customer_id" => ["required"],
            "customer" => ["required", Rule::exists('contacts', 'id')->where(function ($query) {
                return $query->where('contact_type', ucfirst($this->type));
            })],
            "type" => ["required", Rule::in(['customer'])],
            "date" => "required",
            "warehouse_id" => "required",
        ];

        if ($this->getMethod() == 'POST') {
            $rules += ['product_id' => 'required_without_all:combo_product_id,product'];
            $rules += ["payment_method" => "required"];
        }

        if ($this->getMethod() == 'PUT') {
            $rules += ['product_id' => 'required_without_all:items,combo_items,product'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'product_id.required_without_all' => 'Select At least one product',
            'product_id.required_without' => 'Select At least one product',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
