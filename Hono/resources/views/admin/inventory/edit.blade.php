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
                    <form action="{{route('inventory.update',$product->id)}}" method="post">
                        @csrf
                        <div class="row mb-3">
                            <label class="col-md-3">Product Stock Add</label>
                            <div class="col-md-9">
                                <input type="text" name="product_stock" class="form-control" value="{{$product->product_stock}}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Product SKU </label>
                            <div class="col-md-9">
                                <input type="text" name="product_sku" class="form-control" value="{{$product->product_sku}}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3"></label>
                            <div class="col-md-9">
                                <input type="submit" name="updateInventory" value="Update Inventory" class="btn btn-success">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection



