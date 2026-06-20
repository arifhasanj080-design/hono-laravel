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

    {{--        @if($errors->any())--}}
    {{--            <div class="alert alert-danger">--}}
    {{--                <ul class="mb-0">--}}
    {{--                    @foreach($errors->all() as $error)--}}
    {{--                        <li>{{ $error }}</li>--}}
    {{--                    @endforeach--}}
    {{--                </ul>--}}
    {{--            </div>--}}
    {{--        @endif--}}

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('coupons.update',$coupon->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                        <input type="text" name="coupon_code" class="form-control text-uppercase"
                               value="{{ old('coupon_code',$coupon->coupon_code) }}" placeholder="e.g. EID50" required>
                        <div class="form-text">Automatically converted to UPPERCASE</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Coupon Name <span class="text-danger">*</span></label>
                        <input type="text" name="coupon_name" class="form-control"
                               value="{{ old('coupon_name',$coupon->coupon_name) }}" placeholder="e.g. Eid Special Discount" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                        <select name="discount_type" class="form-select" id="discount_type" required>
                            <option value="">-- Select --</option>
                            <option value="fixed" {{ old('discount_type',$coupon->discount_type) == 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                            <option value="percentage" {{ old('discount_type',$coupon->discount_type) == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Discount Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" id="discount_symbol">৳ / %</span>
                            <input type="number" name="discount_amount" class="form-control"
                                   value="{{ old('discount_amount',$coupon->discount_amount) }}" min="1" step="0.01" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Minimum Order Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">৳</span>
                            <input type="number" name="min_order_amount" class="form-control"
                                   value="{{ old('min_order_amount',$coupon->min_order_amount) }}" min="0" step="1">
                        </div>
                        <div class="form-text">0 = no minimum</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">User Limit</label>
                        <input type="number" name="user_limit" class="form-control"
                               value="{{ old('user_limit',$coupon->user_limit) }}" min="1" placeholder="Leave empty for unlimited">
                        <div class="form-text">Per-customer (একবার use হয়ে গেলে আর হবে না)</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control"
                               value="{{ old('start_date', $coupon->start_date->format('Y-m-d'))}}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Expire Date <span class="text-danger">*</span></label>
                        <input type="date" name="expire_date" class="form-control"
                               value="{{ old('expire_date',$coupon->expire_date->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status',$coupon->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status',$coupon->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save Coupon</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>


@endsection
