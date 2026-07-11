@extends('layouts.core.backend', [
'menu' => 'coupon',
])

@section('title', 'Coupons')

@section('page_header')

<div class="page-title" style="padding-bottom:0">
    <ul class="breadcrumb breadcrumb-caret position-right">
        <li class="breadcrumb-item"><a href="{{ action("Admin\HomeController@index") }}">{{ trans('messages.home') }}</a></li>
    </ul>
    <h1>
        <span class="text-semibold">Coupons</span>
    </h1>
</div>

@endsection

@section('content')

<div class="listing-form">
    <div class="d-flex top-list-controls top-sticky-content">
        <div class="me-auto">

        </div>
        <div class="text-end">
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-secondary">
                <span class="material-symbols-rounded">add</span> Create Coupon
            </a>
        </div>
    </div>

    <div class="pml-table-container">
        <table class="table table-box pml-table mt-2">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Usage</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($coupons as $coupon)
                <tr>
                    <td>
                        <span class="fw-bold">{{ $coupon->code }}</span>
                    </td>
                    <td>{{ ucfirst(str_replace('_', ' ', $coupon->type)) }}</td>
                    <td>
                        @if($coupon->type == 'percentage')
                        {{ $coupon->amount }}%
                        @else
                        {{ $coupon->amount }}
                        @endif
                    </td>
                    <td>
                        {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}
                    </td>
                    <td>
                        {{ $coupon->expiry_date ? $coupon->expiry_date->format('Y-m-d') : 'Never' }}
                    </td>
                    <td>
                        @if($coupon->status)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.coupons.edit', $coupon->uid) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('admin.coupons.delete', $coupon->uid) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $coupons->links() }}
        </div>
    </div>
</div>

@endsection