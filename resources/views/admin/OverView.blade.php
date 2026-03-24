@extends('layouts.admin') {{-- تأكدي من اسم ملف السايدبار عندك --}}

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>{{ __('Welcome') }}, {{ auth()->user()->name }} 👋</h2>
            <p class="text-muted">إليك ملخص سريع لما يحدث في متجر الكندورة اليوم.</p>
        </div>
    </div>

    <div class="row">
        {{-- بطاقة المستخدمين - تظهر للسوبر أدمن أو من لديه صلاحية --}}
        @can('view_users')
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white mb-3">
                <div class="card-body text-center">
                    <i class="fa fa-users fa-2x mb-2"></i>
                    <h5>إجمالي المستخدمين</h5>
                    <h3>{{ $data['users_count'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        @endcan

        {{-- بطاقة الطلبات المعلقة - لمدير العمليات --}}
        @can('view_orders_admin')
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-dark mb-3">
                <div class="card-body text-center">
                    <i class="fa fa-shopping-cart fa-2x mb-2"></i>
                    <h5>طلبات بانتظار التجهيز</h5>
                    <h3>{{ $data['pending_orders'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        @endcan

        {{-- بطاقة التصاميم - لمدير المحتوى --}}
        @can('view_design_admin')
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-info text-white mb-3">
                <div class="card-body text-center">
                    <i class="fa fa-paint-brush fa-2x mb-2"></i>
                    <h5>التصاميم المتاحة</h5>
                    <h3>{{ $data['designs_count'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        @endcan
    </div>

    {{-- قسم الروابط السريعة للجميع --}}
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm p-4">
                <h5>الوصول السريع</h5>
                <div class="d-flex gap-2 flex-wrap mt-3">
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">تعديل ملفي الشخصي</a>
                    @can('create_design')
                        <a href="{{ route('design-options.create') }}" class="btn btn-gold">إضافة خيار تصميم</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
