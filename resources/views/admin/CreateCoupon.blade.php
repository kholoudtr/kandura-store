@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container-fluid py-4">

    <h2 class="fw-bold text-primary mb-4">
        <i class="fa-solid fa-ticket me-2"></i> {{__('general.Create Coupon')}}
    </h2>

    <div class="card shadow border-0">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf

                {{-- Code --}}
                <div class="mb-3">
                    <label class="form-label">Coupon Code</label>
                    <input type="text" name="code"
                           class="form-control"
                           value="{{ old('code') }}"
                           required>
                </div>

                {{-- Discount Type --}}
                <div class="mb-3">
                    <label class="form-label">Discount Type</label>
                    <select name="type" class="form-select" required>
                        <option value="percent">Percentage</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>

                {{-- Discount Amount --}}
                <div class="mb-3">
                    <label class="form-label">Discount Amount</label>
                    <input type="number" name="amount"
                           class="form-control"
                           step="0.01"
                           value="{{ old('amount') }}"
                           required>
                </div>

                {{-- Usage Limit --}}
                <div class="mb-3">
                    <label class="form-label">Usage Limit</label>
                    <input type="number" name="usage_limit"
                           class="form-control"
                           value="{{ old('usage_limit') }}"
                           required>
                </div>

                {{-- Dates --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Date (optional)</label>
                        <input type="datetime-local" name="starts_at"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Date (optional)</label>
                        <input type="datetime-local" name="ends_at"
                               class="form-control">
                    </div>
                </div>

                <div class="text-end">
                    <button class="btn btn-primary px-4">
                        <i class="fa fa-save"></i> Save Coupon
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
