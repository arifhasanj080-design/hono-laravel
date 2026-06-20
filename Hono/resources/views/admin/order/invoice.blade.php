@extends('admin.master')
@section('body')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Order Invoice</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Apps</li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Invoices</a></li>
                <li class="breadcrumb-item active" aria-current="page">Order Invoice</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- ROW-1 OPEN -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="clearfix">
                        <div class="float-start">
                            <h3 class="card-title mb-0">#INV-00{{$order->id}}</h3>
                        </div>
                        <div class="float-end">
                            <h3 class="card-title">Date: {{$order->date}}</h3>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-6 ">
                            <p class="h3">Invoice Form:</p>
                            <address>
                                Street, Line<br>
                                State, City<br>
                                Country, Postal Code<br>
                                invoice@spruko.com
                            </address>
                        </div>
                        <div class="col-lg-6 text-end">
                            <p class="h3">Invoice To:</p>
                            <address>
                                {{$order->customer->name}}<br>
                                {{$order->customer->email}}<br>
                                {{$order->customer->mobile}}<br>
                                {{$order->delivery_address}}
                            </address>
                        </div>
                    </div>
                    <div class="table-responsive push">
                        <table class="table table-bordered table-hover mb-0 text-nowrap border-bottom">
                            <tbody><tr class=" ">
                                <th class="text-center">SL No</th>
                                <th>Item Info</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Sub Total</th>
                            </tr>
                            @php($sum = 0)
                            @foreach($order->orderDetails as $orderDetail)
                            <tr>
                                <td class="text-center">{{$loop->iteration}}</td>
                                <td>
                                    <p class="font-w600 mb-1">{{$orderDetail->product_name}}</p>
                                </td>
                                <td class="text-center">{{$orderDetail->product_qty}}</td>
                                <td class="text-end">{{$orderDetail->product_price}}</td>
                                <td class="text-end">{{$orderDetail->product_price * $orderDetail->product_qty}}</td>
                            </tr>
                                @php($sum = $sum+($orderDetail->product_price * $orderDetail->product_qty))
                            @endforeach
                            <tr>
                                <td colspan="4" class="fw-bold text-uppercase text-end">Product Total</td>
                                <td class="fw-bold text-end h4">{{$sum}}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="fw-bold text-uppercase text-end">Product Tax</td>
                                <td class="fw-bold text-end h4">{{$tax = round($sum * 0.15)}}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="fw-bold text-uppercase text-end">Product Shipping</td>
                                <td class="fw-bold text-end h4">{{$shipping = 100}}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="fw-bold text-uppercase text-end">Product Total</td>
                                <td class="fw-bold text-end h4">{{$totalPayable = $sum + $tax + $shipping}}</td>
                            </tr>
                            </tbody></table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="button" class="btn btn-primary mb-1" onclick="javascript:window.print();"><i class="si si-wallet"></i> Pay Invoice</button>
                    <button type="button" class="btn btn-success mb-1" onclick="javascript:window.print();"><i class="si si-paper-plane"></i> Send Invoice</button>
                    <button type="button" class="btn btn-info mb-1" onclick="javascript:window.print();"><i class="si si-printer"></i> Print Invoice</button>
                </div>
            </div>
        </div><!-- COL-END -->
    </div>
    <!-- ROW-1 CLOSED -->
@endsection
