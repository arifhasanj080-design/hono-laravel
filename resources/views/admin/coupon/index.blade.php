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
                                <th class="wd-15p border-bottom-0">Code</th>
                                <th class="wd-15p border-bottom-0">Name</th>
                                <th class="wd-15p border-bottom-0">Discount</th>
                                <th class="wd-10p border-bottom-0">Min Order</th>
                                <th class="wd-10p border-bottom-0">User Limit</th>
                                <th class="wd-10p border-bottom-0">Expiry</th>
                                <th class="wd-10p border-bottom-0">Status</th>
                                <th class="wd-25p border-bottom-0">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($coupons as $coupon)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$coupon->coupon_code}}</td>
                                    <td>{{$coupon->coupon_name}}</td>
                                    <td>
                                        @if($coupon->discount_type === 'percentage')
                                            {{$coupon->discount_amount}}%
                                        @else
                                            ${{number_format($coupon->discount_amount,0)}}
                                        @endif
                                    </td>
                                    <td>$ {{number_format($coupon->min_order_amount,0)}}</td>
                                    <td>{{$coupon->user_limit ?? '∞'}}</td>
                                    <td>
                                        {{$coupon->expire_date->format('d M Y')}}
                                        @if(\Carbon\Carbon::today()->gt($coupon->expire_date))
                                            <span class="badge bg-danger ms-1">Expired</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="d-flex gap-2 align-items-center">
                                        <a href="{{route('coupons.edit',$coupon->id)}}" title="Product Edit" class="btn btn-success">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{route('coupons.destroy',$coupon->id)}}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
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


