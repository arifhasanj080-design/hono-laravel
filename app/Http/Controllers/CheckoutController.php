<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Http\Controllers\SslCommerzPaymentController;

class CheckoutController extends Controller
{
    public function checkout()
    {
        return view('website.checkout.index');
    }
    public function newOrder(Request $request)
    {



        if ($request->payment_method == 'cash')
        {
            $order = new Order();
            $order->customer_id = Auth::guard('customer')->id();
            $order->order_total = $request->order_total;
            $order->tax_total = $request->tax_total;
            $order->shipping_total = $request->shipping_total;
            $order->order_date = date('Y-m-d');
            $order->order_timestamp = strtotime(date('Y-m-d'));
            $order->delivery_address = $request->delivery_address;
            $order->payment_method = $request->payment_method;
            $order->save();

            foreach (Cart::content() as $item)
            {
                $orderDetail = new OrderDetail();
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $item->id;
                $orderDetail->product_name = $item->name;
                $orderDetail->product_price = $item->price;
                $orderDetail->product_qty = $item->qty;
                $orderDetail->save();

                $product = Product::find($item->id);
                $product->product_stock -= $item->qty;
                $product->save();

            }
            return redirect('/product-complete-order')->with('message','Payment Successfully.. Please wait Contact Us....');
        }
        elseif ($request->payment_method == 'online')
        {
            $customer = Customer::find(session('customer_id'));$customer = Customer::find(session('customer_id'));
            $sslCommerzPaymentController = new SslCommerzPaymentController();
            $sslCommerzPaymentController->index($request, $customer);
        }
    }
    public function completeOrder()
    {
        return view('website.checkout.complete-order');
    }
}
