@php
    App::setLocale(session('locale', 'en'));
    $user = auth()->user();
    $unreadCount = $user ? $user->unreadNotifications->count() : 0;
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard – Kandura Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { background-color: #f9f5f0; font-family: 'Poppins', sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: linear-gradient(180deg, #d7c7b4, #b8a48c); position: fixed; top: 0; left: 0; color: #3d2f22; padding-top: 20px; box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1); z-index: 1000; }
        .sidebar h3 { font-weight: bold; text-align: center; margin-bottom: 40px; color: #3b2a1f; }
        .sidebar a { display: block; padding: 14px 22px; color: #3d2f22; text-decoration: none; font-size: 15px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: #eadccf; border-right: 5px solid #8a6b49; color: #3b2a1f; font-weight: bold; }
        .content { margin-left: 260px; padding: 25px; }
        .topbar { background: #ffffff; padding: 15px 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .gold-btn { background-color: #b08b5b; border: none; padding: 8px 16px; border-radius: 6px; color: #fff; font-weight: 500; transition: 0.3s; }
        .gold-btn:hover { background-color: #8a6e47; }
        [dir="rtl"] .sidebar { left: auto; right: 0; }
        [dir="rtl"] .content { margin-left: 0; margin-right: 260px; }
    </style>
</head>

<body>

    <div class="sidebar">
        <h3>Kandura</h3>

        {{-- 1. الإدارة العليا للسوبر أدمن --}}
        @if($user && $user->hasRole('super_admin'))
            <a href="{{ route('super_admin.roles.index') }}" class="{{ request()->is('super-admin/roles*') ? 'active' : '' }}">
                <i class="fa-solid fa-key me-2"></i> {{ __('general.Roles & Permissions') }}
            </a>
            <a href="{{ route('super_admin.admins.index') }}" class="{{ request()->is('super-admin/admins*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-shield me-2"></i> {{ __('general.Manage Admins') }}
            </a>
             <a href="{{ route('admin.cities.index') }}" class="{{ request()->is('admin/cities*') ? 'active' : '' }}">
                <i class="fa-solid fa-city me-2"></i> {{ __('general.Cities Management') }}
            </a>
            <a href="{{ route('admin.reports') }}" class="{{ request()->is('admin/reports*') ? 'active' : '' }}">
    <i class="fa-solid fa-chart-line me-2"></i> {{ __('general.Reports') }}
</a>

        @endif

        {{-- 2. إحصائيات الداشبورد والمستخدمين --}}
        @if($user && ($user->hasPermissionTo('view_users', 'web') || $user->hasRole('super_admin')))
            <a href="{{ route('admin_dashboard') }}" class="{{ request()->is('admindb') ? 'active' : '' }}">
                <i class="fa-solid fa-users me-2"></i> {{ __('general.Users') }}
            </a>
        @endif



        {{-- 3. المحتوى والتصاميم (التي كانت ناقصة) --}}
        @if($user && ($user->hasPermissionTo('manage_design_option', 'web') || $user->hasRole('super_admin')))
            <a href="{{ route('design-options.index') }}" class="{{ request()->is('design/options*') ? 'active' : '' }}">
                <i class="fa-solid fa-puzzle-piece me-2"></i> {{ __('general.Design Options') }}
            </a>
        @endif

        @if($user && ($user->hasPermissionTo('view_design_admin', 'web') || $user->hasRole('super_admin')))
            <a href="{{ route('admin.designs.index') }}" class="{{ request()->is('admin/designs*') ? 'active' : '' }}">
                <i class="fa-solid fa-shirt me-2"></i> {{ __('general.Designs') }}
            </a>
        @endif

        {{-- 4. الكوبونات --}}
        @if($user && ($user->hasPermissionTo('create_coupon', 'web') || $user->hasRole('super_admin')))
            <a href="{{ route('admin.coupons.index') }}" class="{{ request()->is('admin/coupons*') ? 'active' : '' }}">
                <i class="fa-solid fa-tag me-2"></i> {{ __('general.Coupons') }}
            </a>
        @endif

        {{-- 5. الطلبات والتقييمات --}}
        @if($user && ($user->hasPermissionTo('view_orders_admin', 'web') || $user->hasRole('super_admin')))
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->is('admin/orders*') ? 'active' : '' }}">
                <i class="fa-solid fa-box me-2"></i> {{ __('general.Orders') }}
            </a>
        @endif




        @can('view_reviews')
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
        <i class="fa-solid fa-star me-2"></i>
        <span>{{__('general.Review Management')}}</span>

        {{-- إشعار التقييمات المعلقة --}}
        @php
            $pendingReviewsCount = \App\Models\Review::where('status', 'pending')->count();
        @endphp

        @if($pendingReviewsCount > 0)
            <span class="badge rounded-pill bg-warning text-dark float-end">
                {{ $pendingReviewsCount }}
            </span>
        @endif
    </a>
</li>
@endcan

        {{-- 6. الإشعارات --}}
        @if($user && ($user->hasPermissionTo('send_notifications', 'web') || $user->hasRole('super_admin')))
            <a href="{{ route('admin.notifications') }}" class="{{ request()->is('admin/notifications*') ? 'active' : '' }}">
                <i class="fa-solid fa-bell me-2"></i> {{ __('general.Notifications') }}
                @if($unreadCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $unreadCount }}</span>
                @endif
            </a>
        @endif
    </div>

    <div class="content">
        <div class="topbar">
            <h4 class="mb-0">{{ __('general.Admin Panel') }}</h4>
            <div class="d-flex align-items-center">
                <a href="{{ route('lang.toggle') }}" class="gold-btn me-4">
                    {{ app()->getLocale() === 'ar' ? 'EN' : 'عربي' }}
                </a>
                <div class="d-flex align-items-center border-start ps-4">
                    <span class="me-3 text-muted fw-bold small">{{ $user->name ?? '' }}</span>
                    {{-- سهم خروج صغير جداً --}}
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="text-danger p-0 border-0 bg-transparent" title="{{ __('Log Out') }}">
           <i class="fa-solid fa-power-off" style="font-size: 14px;"></i>
        </a>
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                        {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            @yield('content')
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-messaging.js"></script>
    <script>
        const firebaseConfig = {
            apiKey: "AIzaSyD6fOE6-5-UG-2nFD7FHgt-IZ86DiXs3cI",
            authDomain: "kandura-7f9e9.firebaseapp.com",
            projectId: "kandura-7f9e9",
            storageBucket: "kandura-7f9e9.firebasestorage.app",
            messagingSenderId: "837605955421",
            appId: "1:837605955421:web:e43991f3339a8a3358fab4"
        };
        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();
        // ... (باقي كود getToken و saveToken كما هو لديكِ)
    </script>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">

        @csrf


</form>
<script>
document.addEventListener('DOMContentLoaded', async () => {

    if (!('Notification' in window)) return;

    const permission = await Notification.requestPermission();

    if (permission !== 'granted') return;

    const token = await messaging.getToken({
        vapidKey: '{{ config("services.firebase.vapid_key") }}'
    });

    if (!token) return;

    await fetch('/save-fcm-token', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .content
        },
        body: JSON.stringify({ fcm_token: token })
    });

});
</script>
</body>
</html>
