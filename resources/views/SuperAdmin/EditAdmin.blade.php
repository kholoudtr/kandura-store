@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="fa-solid fa-user-pen me-2 text-warning"></i> تعديل بيانات المسؤول
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('super_admin.admins.update', $admin->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-bold">الاسم</label>
                            <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="{{ $admin->email }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="{{ $admin->phone }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">الرتبة (Role)</label>
                            <select name="role" class="form-select" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ $admin->hasRole($role->name) ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-danger">كلمة المرور الجديدة (اتركها فارغة إذا لم ترد التغيير)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="gold-btn flex-grow-1">تحديث البيانات</button>
                            <a href="{{ route('super_admin.admins.index') }}" class="btn btn-light border flex-grow-1">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
