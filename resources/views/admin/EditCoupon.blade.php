@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <h2 class="fw-bold text-primary mb-4">
        <i class="fa-solid fa-ticket me-2"></i> Edit Coupon
    </h2>

    <div class="card shadow border-0">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.coupons.update', $coupon->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Coupon Code</label>
                    <input type="text" name="code"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code', $coupon->code) }}" required>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount Type</label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="percent" {{ old('type', $coupon->type) === 'percent' ? 'selected' : '' }}>Percent</option>
                            <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" name="amount"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount', $coupon->amount) }}" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="starts_at"
                               class="form-control"
                               value="{{ old('starts_at', optional($coupon->starts_at)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="ends_at"
                               class="form-control"
                               value="{{ old('ends_at', optional($coupon->ends_at)->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Usage Limit</label>
                    <input type="number" name="usage_limit"
                           class="form-control"
                           value="{{ old('usage_limit', $coupon->usage_limit) }}" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input"
                           {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>

                <button type="submit" class="btn btn-primary">Update Coupon</button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

</div>
@endsection
