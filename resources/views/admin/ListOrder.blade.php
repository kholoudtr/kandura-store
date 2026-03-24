@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="fa-solid fa-box-open me-2"></i>
            {{__('general.Orders Management')}}
        </h2>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-header bg-gulf text-brown">
            <h5 class="mb-0 fw-semibold">
                <i class="fa-solid fa-list me-2"></i> Orders Table
            </h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Payment</th>
                        {{-- <th>Payment Status</th> --}}
                        <th>Order Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>

                            <td>
                                <strong>{{ $order->user->name ?? 'Guest' }}</strong><br>
                                <small class="text-muted">
                                    {{ $order->user->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <span class="badge bg-success px-3 py-2">
                                    {{ $order->total_price }} $
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ ucfirst($order->payment_method) }}
                                </span>
                            </td>

                           {{-- <td>
    @if($order->paymentTransaction)
        <span class="badge bg-{{
            $order->paymentTransaction->status === 'paid' ? 'success' :
            ($order->paymentTransaction->status === 'pending' ? 'warning' : 'danger')
        }}">
            {{ ucfirst($order->payment_status) }}
        </span>
    @else
        <span class="badge bg-secondary">Not Paid</span>
    @endif
</td> --}}


                            <td>
                                <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <select name="status"
                                            class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                        @foreach(['pending', 'paid', 'canceled'] as $status)
                                            <option value="{{ $status }}"
                                                {{ $order->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            <td>
                                {{ $order->created_at->format('Y-m-d') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fa fa-folder-open"></i> No orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
