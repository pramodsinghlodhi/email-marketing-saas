@extends('layouts.core.backend', [
'menu' => 'coupon',
])

@section('title', 'Edit Coupon')

@section('page_header')
<div class="page-title" style="padding-bottom:0">
    <ul class="breadcrumb breadcrumb-caret position-right">
        <li class="breadcrumb-item"><a href="{{ action("Admin\HomeController@index") }}">{{ trans('messages.home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}">Coupons</a></li>
    </ul>
    <h1>
        <span class="text-semibold">Edit Coupon</span>
    </h1>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <form action="{{ route('admin.coupons.update', $coupon->uid) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="card">
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $coupon->code) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control">
                            <option value="percentage" {{ $coupon->type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed_amount" {{ $coupon->type == 'fixed_amount' ? 'selected' : '' }}>Fixed Amount</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $coupon->amount) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Usage Limit (Optional)</label>
                        <input type="number" name="usage_limit" class="form-control" value="{{ old('usage_limit', $coupon->usage_limit) }}">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Expiry Date (Optional)</label>
                        <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $coupon->expiry_date ? $coupon->expiry_date->format('Y-m-d') : '') }}">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">
                            <input type="checkbox" name="status" value="1" {{ $coupon->status ? 'checked' : '' }}> Active
                        </label>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Update Coupon</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection