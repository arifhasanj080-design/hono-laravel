@extends('admin.master')
@section('body')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Order</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Module</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Order</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- Row -->
    <div class="row row-sm">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <h3 class="card-title">Edit Order Info</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('order.update',$order->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <label class="col-md-3">Order Total</label>
                            <div class="col-md-9">
                                <input type="text" name="order_total" class="form-control" value="{{$order->order_total}}" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Customer Info</label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control" value="{{$order->customer->name}}" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Delivery Address</label>
                            <div class="col-md-9">
                                <textarea type="text" name="delivery_address" class="form-control">{{$order->delivery_address}}</textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Order Status</label>
                            <div class="col-md-9">
                                <select name="order_status" class="form-control">
                                    <option value="">---Select Option---</option>
                                    <option value="Pending"@selected($order->order_status == 'Pending')>Pending</option>
                                    <option value="Processing"@selected($order->order_status == 'Processing')>Processing</option>
                                    <option value="Complete" @selected($order->order_status == 'Complete')>Complete</option>
                                    <option value="Cancel">Cancel</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Courier Info</label>
                            <div class="col-md-9">
                                <select name="courier_id" class="form-control">
                                    <option value="">---Select Option---</option>
                                    <option value="1"@selected($order->courier_id == 1)>Stedfast</option>
                                    <option value="2"@selected($order->courier_id == 2)>Pathao</option>
                                    <option value="3"@selected($order->courier_id == 3)>SA Poribahan</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3"></label>
                            <div class="col-md-9">
                                <input type="submit" name="updateOrder" value="Update Order" class="btn btn-success">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection


