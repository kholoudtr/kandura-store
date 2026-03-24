@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="topbar mb-4">
        <h4 class="mb-0">{{ __('general.Edit Role') }}: <span class="text-primary">{{ $role->name }}</span></h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('super_admin.roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-bold">{{ __('general.Role Name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                </div>

                <label class="form-label fw-bold mb-3">{{ __('general.Permissions') }}</label>
                <div class="row g-3">
                    @foreach($permissions as $permission)
                        <div class="col-md-3">
                            <div class="form-check p-2 border rounded shadow-sm bg-light">
                                <input class="form-check-input ms-0 me-2" type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}"
                                       id="perm-{{ $permission->id }}"
                                       {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="perm-{{ $permission->id }}">
                                    {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('super_admin.roles.index') }}" class="btn btn-secondary">{{ __('general.Cancel') }}</a>
                    <button type="submit" class="gold-btn px-4">{{ __('general.Update Role') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
