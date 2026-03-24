@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h2 class="fw-bold text-primary">Order #{{ $order->id }}</h2>

    <div class="card p-3 mb-4">
        <p><strong>User:</strong> {{ $order->user->name ?? 'Guest' }}</p>
        <p><strong>Total:</strong> {{ $order->total_price }} $</p>
        {{-- <p><strong>Payment Status:</strong>
            @if($order->paymentTransaction)
                {{ ucfirst($order->paymentTransaction->status) }}
            @else
                Not Paid
            @endif
        </p> --}}
        <p><strong>Order Status:</strong> {{ ucfirst($order->status) }}</p>
    </div>

    <div class="card p-3">
        <h5>Items</h5>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Design</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->design->name['en'] ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }} $</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
