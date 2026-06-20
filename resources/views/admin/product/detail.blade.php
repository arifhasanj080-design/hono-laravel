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
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom">
                            <tr>
                                <th>Product Id</th>
                                <td>{{$product->id}}</td>
                            </tr>
                            <tr>
                                <th>Product Category</th>
                                <td>{{$product->category->name}}</td>
                            </tr>
                            <tr>
                                <th>Product Brand</th>
                                <td>{{$product->brand->name}}</td>
                            </tr>
                            <tr>
                                <th>Product Name</th>
                                <td>{{$product->product_name}}</td>
                            </tr>
                            <tr>
                                <th>Product Selling Price</th>
                                <td>{{$product->selling_price}}</td>
                            </tr>
                            <tr>
                                <th>Product regular Price</th>
                                <td>{{$product->regular_price}}</td>
                            </tr>
                            <tr>
                                <th>Product Stock</th>
                                <td>{{$product->product_stock}}</td>
                            </tr>
                            <tr>
                                <th>Product Slug</th>
                                <td>{{$product->product_slug}}</td>
                            </tr>
                            <tr>
                                <th>Product SKU</th>
                                <td>{{$product->product_sku}}</td>
                            </tr>
                            <tr>
                                <th>Meta Keyword</th>
                                <td>{{$product->meta_keyword}}</td>
                            </tr>
                            <tr>
                                <th>Product Weight</th>
                                <td>{{$product->product_weight}}</td>
                            </tr>
                            <tr>
                                <th>Product Length</th>
                                <td>{{$product->product_length}}</td>
                            </tr>
                            <tr>
                                <th>Product Width</th>
                                <td>{{$product->product_width}}</td>
                            </tr>
                            <tr>
                                <th>Product Height</th>
                                <td>{{$product->product_height}}</td>
                            </tr>
                            <tr>
                                <th>Product Material</th>
                                <td>{{$product->material}}</td>
                            </tr>
                            <tr>
                                <th>Product Warranty</th>
                                <td>{{$product->product_warranty}}</td>
                            </tr>
                            <tr>
                                <th>Product Short Description</th>
                                <td>{{$product->short_description}}</td>
                            </tr>
                            <tr>
                                <th>Product Long Description</th>
                                <td>{!!$product->long_description!!}</td>
                            </tr>
                            <tr>
                                <th>Product Image</th>
                                <td><img src="{{asset($product->image)}}" alt="" height="50px"></td>
                            </tr>
                            <tr>
                                <th>Product Other Images</th>
                                <td>
                                @foreach($product->productImages as $productImage)
                                    <img src="{{asset($productImage->image)}}" alt="" height="50px">
                                @endforeach
                                </td>
                            </tr>
                            <tr>
                                <th>Product Status</th>
                                <td>{{$product->status}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection



