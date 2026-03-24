@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">
            <i class="fa-solid fa-comments me-2"></i> {{__('general.Review Management')}}
        </h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark small text-uppercase">Recent Customer Reviews</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">User</th>
                            <th>Order ID</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $review->user->name ?? 'Deleted User' }}</div>
                                <small class="text-muted">{{ $review->user->email ?? '' }}</small>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border font-monospace">
                                    #{{ $review->order_id }}
                                </span>
                            </td>

                            <td class="text-nowrap">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fa fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-light border-secondary' }}"></i>
                                @endfor
                            </td>

                            <td style="max-width: 250px;">
                                <p class="mb-0 small text-truncate" title="{{ $review->comment }}">
                                    {{ $review->comment }}
                                </p>
                            </td>

                            <td>
                                @php
                                    $statusClass = [
                                        'approved' => 'bg-success-subtle text-success border-success',
                                        'pending' => 'bg-warning-subtle text-warning-emphasis border-warning',
                                        'rejected' => 'bg-danger-subtle text-danger border-danger'
                                    ][$review->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge border px-3 {{ $statusClass }}">
                                    {{ ucfirst($review->status) }}
                                </span>
                            </td>

                            <td class="text-center pe-4">
                                @if($review->status == 'pending')
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('admin.reviews.status', [$review->id, 'approved']) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success shadow-sm" title="Approve">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.reviews.status', [$review->id, 'rejected']) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-danger shadow-sm" title="Reject">
                                                <i class="fa fa-xmark"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted fw-normal">Processed</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-inbox d-block mb-2 fs-2"></i>
                                No reviews found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reviews->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
