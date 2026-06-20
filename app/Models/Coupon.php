<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use phpDocumentor\Reflection\Types\String_;

class Coupon extends Model
{
    protected $fillable = ['coupon_code','coupon_name','discount_type','discount_amount','min_order_amount','user_limit','start_date','expire_date','status'];

    protected $casts = [
        'start_date' => 'date',
        'expire_date' => 'date',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }
    public static function ValidateCoupon(string $code,float $cartTotal,int $customerId):array
    {
        $coupon = self::where('coupon_code',strtoupper($code))->where('status','active')->first();
        if (!$coupon)
        {
            return ['valid' => false ,'message'=>'Invalid Coupon Code'];
        }
        $today = Carbon::today();
        if ($today->lt($coupon->start_date))
        {
            return ['valid' => false,'message' => 'Coupon is not Active yet.'];
        }
        if ($today->gt($coupon->expire_date))
        {
            return ['valid' => false ,'message' => 'Coupon is Expired'];
        }
        if ($cartTotal < $coupon->min_order_amount)
        {
            return ['valid' => false ,'message' => 'Minimum order amount $'.number_format($coupon->min_order_amount,0).'required',];
        }

        $alreadyUsed = CouponUsage::where('coupon_id',$coupon->id)->where('customer_id',$customerId)->exists();
        if ($alreadyUsed)
        {
            return ['valid' => false,'message' => 'You have already used this coupon'];
        }

        $discount = $coupon->discount_type === 'percentage' ? round($cartTotal * ($coupon->discount_amount/100),2) : $coupon->discount_amount;
        $discount = min($discount,$cartTotal);
        return [
            'valid' => true ,
            'coupon' => $coupon,
            'discount' => $discount,
            'message' => 'Coupon applied! You saved $'.number_format($discount,0).'.',
        ];
    }

}
