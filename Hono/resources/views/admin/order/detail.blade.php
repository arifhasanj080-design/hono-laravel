@extends('admin.master')
@section('body')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Brand</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Module</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manage Brand</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- Row -->
    <div class="row row-sm">
        <div class="col-lg-12">
            <div class="card">
                <p class="text-muted">{{session('message')}}</p>
                <div class="card-header border-bottom">
                    <h3 class="card-title">All Brand Info</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Order Id</th>
                            <td>{{$order->id}}</td>
                        </tr>
                        <tr>
                            <th>Customer Id</th>
                            <td>{{$order->customer_id}}</td>
                        </tr>
                        <tr>
                            <th>Order total</th>
                            <td>{{$order->order_total}}</td>
                        </tr>
                        <tr>
                            <th>tax_total</th>
                            <td>{{$order->tax_total}}</td>
                        </tr>
                        <tr>
                            <th>shipping_total</th>
                            <td>{{$order->shipping_total}}</td>
                        </tr>
                        <tr>
                            <th>order_status</th>
                            <td>{{$order->order_status}}</td>
                        </tr>
                        <tr>
                            <th>Order Date</th>
                            <td>{{$order->order_date}}</td>
                        </tr>
                        <tr>
                            <th>Delivery Address </th>
                            <td>{{$order->delivery_address}}</td>
                        </tr>
                        <tr>
                            <th>delivery_date</th>
                            <td>{{$order->delivery_date}}</td>
                        </tr>
                        <tr>
                            <th>delivery_status</th>
                            <td>{{$order->delivery_status}}</td>
                        </tr>
                        <tr>
                            <th>payment_method</th>
                            <td>{{$order->payment_method}}</td>
                        </tr>
                        <tr>
                            <th>Courier Id</th>
                            <td>
                                {{$order->courier_id == 1 ? 'Stedfast' :''}}
                                {{$order->courier_id == 2 ? 'Pathao' :''}}
                                {{$order->courier_id == 3 ? 'SA Poribahan' :''}}
                            </td>
                        </tr>
                        <tr>
                            <th>payment_date</th>
                            <td>{{$order->payment_date}}</td>
                        </tr>
                        <tr>
                            <th>payment_status</th>
                            <td>{{$order->payment_status}}</td>
                        </tr>
                        <tr>
                            <th>currency</th>
                            <td>{{$order->currency}}</td>
                        </tr>
                        <tr>
                            <th>transaction_id</th>
                            <td>{{$order->transaction_id}}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection


