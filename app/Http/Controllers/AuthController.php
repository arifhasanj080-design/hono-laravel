<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function login()
    {
        return view('website.auth.login');
    }
    public function loginCheck(Request $request)
    {
        $request->validate([
            'email'     => 'required|email',
            'password'  => 'required'
        ]);


        $customer = Customer::where('email',$request->email)->first();
        if ($customer)
        {
            if (password_verify($request->password,$customer->password))
            {
                Session::put('customer_id',$customer->id);
                Session::put('customer_name',$customer->name);

                $request->session()->regenerate();


                return redirect('/customer-dashboard');
            }
            else
            {
                return back()->with('message','Sorry...Invalid Password');
            }
        }
        else
        {
            return back()->with('message','Sorry...Invalid email');
        }
    }
    public function register()
    {
        return view('website.auth.register');
    }
    public function newRegister(Request $request)
    {
        $request->validate([
            'name'      => 'required|max:255',
            'email'     => 'required|email|unique:customers,email',
            'mobile'    => 'required',
            'password'  => 'required|min:8|confirmed'
        ]);


        $customer = new Customer();
        $customer->name     = $request->name;
        $customer->email    = $request->email;
        $customer->mobile   = $request->mobile;
        $customer->password = bcrypt($request->password);
        $customer->save();

        Session::put('customer_id',$customer->id);
        Session::put('customer_name',$customer->name);

        $request->session()->regenerate();

        return redirect('/customer-dashboard');
    }
}
