@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0"><i class="fa-solid fa-money-bill-transfer me-2"></i> سحب رصيد من المحفظة</h5>
                </div>
                <div class="card-body p-4">
                    {{-- عرض بيانات المستخدم --}}
                    <div class="alert alert-secondary border-0">
                        <strong>المستخدم:</strong> {{ $user->name }} <br>
                        <strong>الرصيد الحالي:</strong>
                        <span class="badge bg-success">${{ number_format($user->wallet->balance ?? 0, 2) }}</span>
                    </div>

                    <form action="{{ route('admin.wallet.withdraw.store', $user->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">المبلغ المراد خصمه</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="amount" step="0.01"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       placeholder="0.00" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">ملاحظة: لا يمكنك خصم مبلغ أكبر من الرصيد الحالي.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">سبب السحب (اختياري)</label>
                            <textarea name="reason" class="form-control" rows="2" placeholder="مثلاً: استرجاع مبلغ طلب ملغي"></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-minus-circle me-1"></i> تأكيد الخصم
                            </button>
                            <a href="{{ route('admin_dashboard') }}" class="btn btn-light border">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
