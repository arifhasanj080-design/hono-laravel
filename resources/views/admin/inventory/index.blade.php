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
                <div class="card-header border-bottom">
                    <h3 class="card-title">All Brand Info</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{session('message')}}</p>
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom" id="basic-datatable">
                            <thead>
                            <tr>
                                <th class="wd-15p border-bottom-0">Sl No</th>
                                <th class="wd-15p border-bottom-0">Product</th>
                                <th class="wd-15p border-bottom-0">Category</th>
                                <th class="wd-15p border-bottom-0">SKU</th>
                                <th class="wd-10p border-bottom-0">Stock</th>
                                <th class="wd-10p border-bottom-0">Unit Price</th>
                                <th class="wd-10p border-bottom-0">Status</th>
                                <th class="wd-25p border-bottom-0">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$product->product_name}}</td>
                                    <td>{{$product->category->name}}</td>
                                    <td>{{$product->product_sku}}</td>
                                    <td>{{$product->product_stock}}</td>
                                    <td>{{$product->selling_price}}</td>
                                    <td>
                                        @if($product->product_stock == 0 )
                                            <span class="badge bg-success">Out of stock</span>
                                            <span class="badge bg-danger">In Stock</span>
                                        @elseif($product->product_stock <= 10 )
                                            <span class="badge bg-warning">Low Stock</span>
                                        @else
                                            <span class="badge bg-danger">In Stock</span>
                                        @endif
                                    </td>
                                    <td class="d-flex gap-2 align-items-center">
                                        <a href="{{route('inventory.edit',$product->id)}}" title="Product Edit" class="btn btn-success">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="{{route('inventory.delete',$product->id)}}" class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection

