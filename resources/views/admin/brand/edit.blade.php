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
                <li class="breadcrumb-item active" aria-current="page">Edit Brand</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h3 class="card-title">Edit Brand Form</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">{{session('message')}}</p>
                <form class="form-horizontal" action="{{route('brand.update',$brand->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-4">
                        <label for="name" class="col-md-3 form-label">Brand Name</label>
                        <div class="col-md-9">
                            <input class="form-control" id="name" placeholder="Enter Category Name" value="{{$brand->name}}" name="name" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="description" class="col-md-3 form-label">Brand Description</label>
                        <div class="col-md-9">
                            <textarea  class="form-control" id="description" placeholder="Enter your Category Description" name="description" type="text">{{$brand->description}}</textarea>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="image" class="col-md-3 form-label">Brand Image</label>
                        <div class="col-md-9">
                            <input class="form-control" id="image" name="image" type="file">
                            <img src="{{asset($brand->image)}}" alt="" height="50px">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="image" class="col-md-3 form-label">Brand Status</label>
                        <div class="col-md-9">
                            <label><input name="status" value="1" type="radio" {{$brand->status == 1 ? 'checked' : ''}} >Active</label>
                            <label><input name="status" value="0" type="radio" {{$brand->status == 0 ? 'checked' : ''}} >Inactive</label>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Update New Brand</button>
                </form>
            </div>
        </div>
    </div>
@endsection


