@php
    App::setLocale(session('locale', 'en'));
@endphp

@extends('layouts.admin')

@section('content')


<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">{{ __('general.Notifications List') }}</h5>
        </div>
        <div class="list-group list-group-flush">
            @forelse($notifications as $notification)
                <a href="{{ route('admin.notifications.redirect', $notification->id) }}"
                   class="list-group-item list-group-item-action p-3"
                   style="background-color: {{ $notification->read_at ? 'transparent' : '#f8f9ff' }}">

                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1 text-primary">
                            @php
                                $event = strtolower($notification->data['event'] ?? '');
                                $hasOrderId = isset($notification->data['order_id']);
                                $hasDesignId = isset($notification->data['design_id']);
                            @endphp

                            @if(str_contains($event, 'order') || $hasOrderId)
                                <i class="fa-solid fa-cart-plus me-2 text-success"></i>
                            @elseif(str_contains($event, 'design') || $hasDesignId)
                                <i class="fa-solid fa-shirt me-2 text-info"></i>
                            @else
                                <i class="fa-solid fa-bell me-2 text-secondary"></i>
                            @endif

                            {{ $notification->data['title'] ?? 'Notification' }}
                        </h6>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>

                    <p class="mb-1 text-dark">{{ $notification->data['body'] ?? '' }}</p>

                    @if($hasOrderId)
                        <small class="text-secondary font-monospace">
                             : #{{
                                is_array($notification->data['order_id'])
                                ? ($notification->data['order_id']['id'] ?? 'N/A')
                                : $notification->data['order_id']
                            }}
                        </small>
                    @endif
                </a>
            @empty
                <div class="p-5 text-center">{{__('general.No Notifications')}}</div>
            @endforelse
        </div>
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-center">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</div>
<script>Echo.private(`App.Models.User.{{ auth()->id() }}`)
    .notification((notification) => {
        let newNotificationHtml = `
            <a href="/admin/notifications/redirect/${notification.id}" class="list-group-item list-group-item-action p-3" style="background-color: #f8f9ff">
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 text-primary">${notification.title}</h6>
                    <small class="text-muted">Just now</small>
                </div>
                <p class="mb-1 text-dark">${notification.body}</p>
            </a>`;

        $('.list-group').prepend(newNotificationHtml);

    });
</script>
@endsection
