@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 overflow-hidden">
                {{-- هيدر ملون يعطي طابع البروفايل --}}
                <div class="bg-primary p-4 text-center text-white">
                    <div class="rounded-circle bg-white text-primary mx-auto d-flex align-items-center justify-content-center fw-bold mb-2" style="width: 80px; height: 80px; font-size: 2rem;">
                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                    </div>
                    <h4>{{ $admin->name }}</h4>
                    <span class="badge bg-light text-primary">{{ $admin->getRoleNames()->first() }}</span>
                </div>

                <div class="card-body p-4">
                    <div class="row mb-4 text-center">
                        <div class="col-md-4 border-end">
                            <small class="text-muted d-block">البريد الإلكتروني</small>
                            <span class="fw-bold">{{ $admin->email }}</span>
                        </div>
                        <div class="col-md-4 border-end">
                            <small class="text-muted d-block">رقم الهاتف</small>
                            <span class="fw-bold">{{ $admin->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">تاريخ الانضمام</small>
                            <span class="fw-bold">{{ $admin->created_at->format('Y-m-d') }}</span>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-2">الصلاحيات الممنوحة له:</h6>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @forelse($admin->getAllPermissions() as $permission)
                            <span class="badge border text-dark bg-light px-3 py-2">
                                <i class="fa-solid fa-check text-success me-1"></i> {{ str_replace('_', ' ', $permission->name) }}
                            </span>
                        @empty
                            <p class="text-muted small">لا توجد صلاحيات مباشرة.</p>
                        @endforelse
                    </div>

                    <div class="mt-5 text-center">
                        <a href="{{ route('super_admin.admins.index') }}" class="btn btn-secondary px-4">العودة للقائمة</a>
                        <a href="{{ route('super_admin.admins.edit', $admin->id) }}" class="btn btn-warning px-4 text-white">تعديل البيانات</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
