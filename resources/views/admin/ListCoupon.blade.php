@extends('layouts.admin')
@php
    App::setLocale(session('locale', 'en'));
@endphp
@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="fa-solid fa-ticket me-2"></i> {{__('general.Coupons')}}
        </h2>

        <a href="{{ route('admin.coupons.create') }}"
           class="btn btn-primary">
            <i class="fa fa-plus"></i> {{__('general.New Coupon')}}
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-0">

            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Usage</th>
                        <th>Validity</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>Deleted At</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td>{{ $coupon->id }}</td>
                        <td><strong>{{ $coupon->code }}</strong></td>
                        <td><span class="badge bg-info">{{ ucfirst($coupon->type) }}</span></td>
                        <td>{{ $coupon->type === 'percent' ? $coupon->amount . '%' : $coupon->amount . ' $' }}</td>
                        <td>{{ $coupon->usage_count }} / {{ $coupon->usage_limit }}</td>
                        <td><small>{{ $coupon->starts_at?->format('Y-m-d') ?? 'Always' }} → {{ $coupon->ends_at?->format('Y-m-d') ?? 'Unlimited' }}</small></td>
                        <td>
                            @if($coupon->deleted_at)
                                <span class="badge bg-danger">Deleted</span>
                            @else
                                <span class="badge bg-{{ $coupon->is_active ? 'success' : 'secondary' }}">{{ $coupon->is_active ? 'Active' : 'Disabled' }}</span>
                            @endif
                        </td>
                        <td>
                            @if(!$coupon->deleted_at)
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete coupon?')"><i class="fa fa-trash"></i></button>
                                </form>
                            @else
                                @if(auth()->user()->hasRole('super_admin'))
                                    <a href="{{ route('admin.coupons.restore', $coupon->id) }}" class="btn btn-sm btn-outline-success"><i class="fa fa-undo"></i></a>
                                    <form method="POST" action="{{ route('admin.coupons.forceDelete', $coupon->id) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete forever?')"><i class="fa fa-trash"></i></button>
                                    </form>
                                @endif
                            @endif
                        </td>
                        <td>{{ $coupon->deleted_at ? $coupon->deleted_at->format('Y-m-d H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No coupons found</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

        <div class="card-footer bg-white">
            {{ $coupons->links() }}
        </div>
    </div>
</div>
@endsection
