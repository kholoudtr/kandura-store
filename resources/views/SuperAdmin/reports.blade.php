@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4 text-dark fw-bold">{{ __('Business Insights & Reports') }}</h3>

    <!-- كروت الإحصائيات السريعة -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-center" style="background: #fff; border-radius: 15px;">
                <i class="fa-solid fa-sack-dollar fa-2x mb-2" style="color: #b08b5b;"></i>
                <h6 class="text-muted">{{ __('Total Revenue') }}</h6>
                <h4 class="fw-bold text-dark">${{ number_format($data['total_revenue'], 2) }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-center" style="background: #fff; border-radius: 15px;">
                <i class="fa-solid fa-cart-shopping fa-2x mb-2" style="color: #28a745;"></i>
                <h6 class="text-muted">{{ __('Total Orders') }}</h6>
                <h4 class="fw-bold text-dark">{{ $data['orders_count'] }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-center" style="background: #fff; border-radius: 15px;">
                <i class="fa-solid fa-shirt fa-2x mb-2" style="color: #17a2b8;"></i>
                <h6 class="text-muted">{{ __('Total Designs') }}</h6>
                <h4 class="fw-bold text-dark">{{ $data['designs_count'] }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-center" style="background: #fff; border-radius: 15px;">
                <i class="fa-solid fa-users fa-2x mb-2" style="color: #6c757d;"></i>
                <h6 class="text-muted">{{ __('Total Customers') }}</h6>
                <h4 class="fw-bold text-dark">{{ $data['users_count'] }}</h4>
            </div>
        </div>
    </div>

    <!-- الرسم البياني -->
    <!-- إجمالي الإيرادات بالدولار -->
<h4 class="fw-bold text-dark">${{ number_format($data['total_revenue'], 2) }}</h4>

<!-- الرسم البياني -->
<canvas id="salesChart" height="300"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($data['chart_labels']) !!},
        datasets: [{
            label: 'Monthly Sales ($)',
            data: {!! json_encode($data['chart_data']) !!},
            borderColor: '#b08b5b',
            backgroundColor: 'rgba(176, 139, 91, 0.2)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#ff6f61',
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: function(val){ return '$' + val; } },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});
</script>

@endsection
