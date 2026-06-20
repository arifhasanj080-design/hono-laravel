<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class storeCouponRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $couponId = $this->route('coupon');

        return [
            'coupon_code' => [
                'required','string','max:20','unique:coupons,coupon_code,'.($couponId ? $couponId->id :'NULL'),
                ],
            'coupon_name' =>'required|string|max:255',
            'discount_type' => 'required|in:fixed,percentage',
            'discount_amount' => $this->discount_type ==='percentage' ? 'required|numeric|min:0|max:100' : 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'user_limit' =>'nullable|integer|min:1',
            'start_date' => 'required|date',
            'expire_date' =>'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',

        ];
    }
}
