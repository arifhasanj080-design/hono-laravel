<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Pdf;
use App\Models\OrderManage;
use Illuminate\Http\Request;

class OrderManageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.order.index',['orders' => Order::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $order = Order::findOrFail($id);

        return view('admin.order.detail', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $order = Order::with('customer')->findOrFail($id);
        return view('admin.order.edit',['order' => $order]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'order_status'     => 'required',
            'delivery_address' => 'required_if:order_status,Processing',
            'courier_id'       => 'required_if:order_status,Processing',
            'delivery_date'    => 'required_if:order_status,Complete',
        ]);

        $order = Order::find($id);

        if ($request->order_status == 'Pending')
        {
            $order->order_status     = $request->order_status;
            $order->delivery_address = $request->order_status;
            $order->payment_status   = $request->order_status;
            $order->courier_id = $request->courier_id;
        }
        elseif($request->order_status == 'Processing')
        {
            $order->order_status = $request->order_status;
            $order->delivery_status = $request->order_status;
            $order->payment_status = $request->order_status;
            $order->delivery_address = $request->delivery_address;
            $order->courier_id = $request->courier_id;
        }
        elseif($request->order_status == 'Complete')
        {
            $order->order_status = $request->order_status;
            $order->delivery_status = $request->order_status;
            $order->payment_status = $request->order_status;
            $order->delivery_date = $request->delivery_date;
            $order->delivery_timestamp = strtotime($request->deliver_status);
            $order->payment_amount = $order->order_total;
            $order->payment_date = date('Y-m-d');
            $order->payment_timestamp = strtotime(date('Y-m-d'));
            $order->courier_id = $request->courier_id;
        }
        elseif($request->order_status == 'Cancel')
        {
            $order->order_status =$request->order_status;
            $order->delivery_status =$request->order_status;
            $order->payment_status =$request->order_status;
        }
        $order->save();


        return redirect('/order')->with('message','Update Sucessfully.');
    }
    public function invoice($id)
    {
        $order = Order::with('customer')->findOrFail($id);
        return view('admin.order.invoice',compact('order'));
    }
    public function downloadInvoice($id)
    {
       $output = PDF::loadView('admin.order.invoice-download',['order' => Order::find($id)]);
        return $output->download('invoice-'.$id.'.pdf');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Order::find($id)->delete();
        $orderDetails = OrderDetail::where('order_id', $id)->get();
        foreach ($orderDetails as $orderDetail)
        {
            $orderDetail->delete();
        }
        return redirect('/order')->with('message','Order Deleted Successfully.');
    }
}
