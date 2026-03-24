@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">
                    <i class="fa-solid fa-user-plus me-2 text-primary"></i> {{ __('general.Add New Admin') }}
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('super_admin.admins.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Role</label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">Select Role...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
                                @endforeach
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="gold-btn w-100 mt-2">
                            <i class="fa-solid fa-save me-1"></i> Create Admin
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">
                    <i class="fa-solid fa-users-gear me-2 text-primary"></i> {{__('general.Admin Staff List')}}
                </div>
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Info</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                          <tbody>
    @forelse($admins as $admin)
    <tr>
        <td>
            <div class="fw-bold">{{ $admin->name }}</div>
            <small class="text-muted">{{ $admin->email }}</small>
        </td>
        <td>{{ $admin->phone }}</td>
        <td>
            @foreach($admin->roles as $role)
                <span class="badge bg-info text-dark">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</span>
            @endforeach
        </td>
        <td>{{ $admin->created_at->format('Y-m-d') }}</td>
        {{-- عمود العمليات الجديد --}}
        <td>
            <div class="d-flex gap-2">
                {{-- زر العرض --}}
                <a href="{{ route('super_admin.admins.show', $admin->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                    <i class="fa-solid fa-eye"></i>
                </a>

                {{-- زر التعديل --}}
                <a href="{{ route('super_admin.admins.edit', $admin->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>

                {{-- زر الحذف مع تأكيد --}}
                <form action="{{ route('super_admin.admins.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this admin?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center text-muted p-4">No Admins Found</td>
    </tr>
    @endforelse
</tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
