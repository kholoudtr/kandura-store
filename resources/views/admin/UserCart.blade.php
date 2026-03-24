@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h2 class="fw-bold mb-4">Dashboard <span class="text-primary">Statistics</span></h2>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="background: linear-gradient(45deg, #4e73df, #224abe); color: white; border-radius: 15px;">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase small">Total Users</h6>
                        <h2 class="fw-bold">{{ $users_count }}</h2>
                    </div>
                    <i class="fa-solid fa-users fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="background: linear-gradient(45deg, #1cc88a, #13855c); color: white; border-radius: 15px;">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase small">Admins</h6>
                        <h2 class="fw-bold">{{ $admins_count }}</h2>
                    </div>
                    <i class="fa-solid fa-user-shield fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="background: linear-gradient(45deg, #f6c23e, #dda20a); color: white; border-radius: 15px;">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase small">Reviews Pending</h6>
                        <h2 class="fw-bold">{{ $pendingReviews }}</h2>
                    </div>
                    <i class="fa-solid fa-star fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-chart-line me-2 text-primary"></i> User Registration Growth</h5>
                <div style="height: 300px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Email</th>
                        <th>Joined At</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td class="text-muted">{{ $user->created_at->format('Y-m-d') }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary border-0"><i class="fa-solid fa-eye"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('growthChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($days),
                datasets: [{
                    label: 'New Users',
                    data: @json($users_growth),
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#4e73df'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection
