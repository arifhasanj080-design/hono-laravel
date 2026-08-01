<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Session;

class CustomerDashboard extends Controller
{
    public function index()
    {
//        $orders = Order::where('customer_id',Session::get('customer_id'))->get();
        $orders = Order::with('orderDetails.product')
            ->where('customer_id', Session::get('customer_id'))
            ->get();
        return view('customer.index',compact('orders'));
    }
    public function profile()
    {
        return view('customer.profile');
    }
    public function order()
    {
        return view('customer.order');
    }
    public function changePassword()
    {
        return view('customer.change-password');
    }
    public function logout()
    {
        Session::forget('customer_id');
        Session::forget('customer_name');

        return redirect('/')->with('message');
    }
}
