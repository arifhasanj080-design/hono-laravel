@extends('admin.master')
@section('body')
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Category</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Module</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create Category</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h3 class="card-title">Create Category Form</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">{{session('message')}}</p>
                <form class="form-horizontal" action="{{route('category.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-4">
                        <label for="name" class="col-md-3 form-label">Category Name</label>
                        <div class="col-md-9">
                            <input class="form-control" id="name" placeholder="Enter Category Name" name="name" type="text">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="description" class="col-md-3 form-label">Category Description</label>
                        <div class="col-md-9">
                            <textarea  class="form-control" id="description" placeholder="Enter your Category Description" name="description" type="text"></textarea>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="image" class="col-md-3 form-label">Category Image</label>
                        <div class="col-md-9">
                            <input class="form-control" id="image" name="image" type="file">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <label for="image" class="col-md-3 form-label">Category Status</label>
                        <div class="col-md-9">
                            <label><input name="status" value="1" type="radio" checked>Active</label>
                            <label><input name="status" value="0" type="radio">Inactive</label>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Create New Category</button>
                </form>
            </div>
        </div>
    </div>
@endsection

