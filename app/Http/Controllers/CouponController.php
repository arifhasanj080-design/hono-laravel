<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Requests\storeCouponRequest;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = Coupon::latest()->paginate(15);
        return view('admin.coupon.index',compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.coupon.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeCouponRequest $request)
    {
        Coupon::create([
            'coupon_code' => strtoupper($request->coupon_code),
            'coupon_name' => $request->coupon_name,
            'discount_type' => $request->discount_type,
            'discount_amount' => $request->discount_amount,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'user_limit' => $request->user_limit,
            'start_date' => $request->start_date,
            'expire_date' => $request->expire_date,
            'status' => $request->status,

        ]);

        return redirect('/coupons')->with('message','coupon create successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coupon $coupon)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coupon $coupon)
    {
        return view('admin.coupon.edit',compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(storeCouponRequest $request, Coupon $coupon)
    {
        $coupon->update([
            'coupon_code'      => strtoupper($request->coupon_code),
            'coupon_name'      => $request->coupon_name,
            'discount_type'    => $request->discount_type,
            'discount_amount'  => $request->discount_amount,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'user_limit'       => $request->user_limit,
            'start_date'       => $request->start_date,
            'expire_date'      => $request->expire_date,
            'status'           => $request->status,
        ]);

        return redirect('/coupons')->with('message','Coupon Update Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect('/coupons')->with('message','Coupon delete Successfully.');
    }
}
