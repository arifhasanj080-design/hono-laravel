<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;

class CustomerDashboard extends Controller
{
    public function index()
    {
        return view('customer.index');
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
