@extends('admin.master')
@section('body')
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Product</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Module</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create Product</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h3 class="card-title">Create Product Form</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">{{session('message')}}</p>
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="form-horizontal" action="{{route('product.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-4">
                        <label for="category_id" class="col-md-3 form-label">Category Name</label>
                        <div class="col-md-9">
                            <select name="category_id" class="form-control" required>
                                <option value="">---Select Category---</option>
                                @foreach($categories as $category)
                                <option value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="brand_id" class="col-md-3 form-label">Brand Name</label>
                        <div class="col-md-9">
                            <select name="brand_id" class="form-control">
                                <option value="">---Select Brand---</option>
                                @foreach($brands as $brand)
                                <option value="{{$brand->id}}">{{$brand->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_name" class="col-md-3 form-label">Product Name</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_name" placeholder="Enter Product Name" name="product_name" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="price" class="col-md-3 form-label">Product Price</label>
                        <div class="col-md-9 input-group">
                            <input class="form-control" id="price" placeholder="Enter Product Price" name="selling_price" type="number">
                            <input class="form-control" id="price" placeholder="Enter Product price" name="regular_price" type="number">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_stock" class="col-md-3 form-label">Product Stock</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_stock" placeholder="Enter Product Stock" name="product_stock" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_slug" class="col-md-3 form-label">Product Slug</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_slug" placeholder="Enter Product Slug" name="product_slug" type="text" required>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_sku" class="col-md-3 form-label">Product SKU</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_sku" placeholder="Enter Product SKU" name="product_sku" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="color_name" class="col-md-3 form-label">Product Color Name</label>
                        <div class="col-md-9">
                            <input class="form-control" id="color_name" placeholder="Enter Product Color" name="color_name[]" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="color_code" class="col-md-3 form-label">Product Color Code</label>
                        <div class="col-md-9">
                            <input class="form-control" id="color_code" placeholder="Enter Product Color" name="color_code[]" type="color">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="meta_keyword" class="col-md-3 form-label">Meta Keyword</label>
                        <div class="col-md-9">
                            <input class="form-control" id="meta_keyword" placeholder="Enter Product Keyword" name="meta_keyword" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_weight" class="col-md-3 form-label">Product Weight</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_weight" placeholder="Enter Product Weight" name="product_weight" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_length" class="col-md-3 form-label">Product Length</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_length" placeholder="Enter Product Length" name="product_length" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_width" class="col-md-3 form-label">Product Width</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_width" placeholder="Enter Product Width" name="product_width" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_height" class="col-md-3 form-label">Product Height</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_height" placeholder="Enter Product Height" name="product_height" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_height" class="col-md-3 form-label">Product Material</label>
                        <div class="col-md-9">
                            <select name="material" class="form-control" id="product_height">
                                <option value="">Select Material</option>
                                <option value="Wood">Wood</option>
                                <option value="Metal">Metal</option>
                                <option value="Plastic">Plastic</option>
                                <option value="Glass">Glass</option>
                                <option value="MDF">MDF</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="product_warranty" class="col-md-3 form-label">Product Warranty</label>
                        <div class="col-md-9">
                            <input class="form-control" id="product_warranty" placeholder="Enter Product Warranty" name="product_warranty" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="short_description" class="col-md-3 form-label">Product Short Description</label>
                        <div class="col-md-9">
                            <textarea  class="form-control" id="short_description" placeholder="Enter your Product Short Description" name="short_description" type="text"></textarea>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="summernote" class="col-md-3 form-label">Product Long Description</label>
                        <div class="col-md-9">
                            <textarea  class="form-control" id="summernote" placeholder="Enter your Product Long Description" name="long_description" type="text"></textarea>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="image" class="col-md-3 form-label">Product Image</label>
                        <div class="col-md-9">
                            <input class="form-control" id="image" name="image" type="file">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="other_image" class="col-md-3 form-label">Product Other Images</label>
                        <div class="col-md-9">
                            <input class="form-control" id="image" name="other_image[]" multiple type="file">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="image" class="col-md-3 form-label">Product Status</label>
                        <div class="col-md-9">
                            <label><input name="status" value="1" type="radio" checked>In stock</label>
                            <label><input name="status" value="0" type="radio">Out of stock</label>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Create New Product</button>
                </form>
            </div>
        </div>
    </div>
@endsection


