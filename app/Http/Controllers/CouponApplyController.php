<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Cart;
use Illuminate\Http\Request;
use Session;

class CouponApplyController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
           'coupon_code'=> 'required|string',
        ]);

        if (!session('customer_id'))
        {
            return redirect('/product-cart')->with('error','Please Login first to apply a coupon');
        }
        $cartTotal = Cart::content()->sum(function($item){
            return $item->price * $item->qty;
        });
        $result = Coupon::validateCoupon($request->coupon_code, (float) $cartTotal,session('customer_id'));

        if (!$result['valid'])
        {
            return redirect('/product-cart')->with('message',$result['message']);
        }
        Session([
            'coupon_code' => $result['coupon']->coupon_code,
            'coupon_id'   => $result['coupon']->id,
            'coupon_discount' => $result['discount'],
        ]);
        return redirect('/product-cart')->with('message', $result['message']);
    }
    public function remove()
    {
        session()->forget(['coupon_code','coupon_id','coupon_discount']);

        return redirect('/product-cart')->with('message','coupon remove');
    }
}
