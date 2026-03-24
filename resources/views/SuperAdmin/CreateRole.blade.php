@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="fa-solid fa-shield-halved me-2 text-primary"></i> {{ __('general.Create New Role') }}
                </div>
                <div class="card-body">
                    <form action="{{ route('super_admin.roles.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label small fw-bold">{{ __('general.Role Name') }}</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Content Manager" required>
                        </div>

                        <label class="form-label small fw-bold mb-3">{{ __('general.Assign Permissions') }}</label>
                        <div class="row g-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach($permissions as $permission)
                                <div class="col-6">
                                    <div class="form-check p-2 border rounded shadow-sm bg-light">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm-{{ $permission->id }}">
                                        <label class="form-check-label small" for="perm-{{ $permission->id }}">
                                            {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="gold-btn w-100 mt-4 py-2">{{ __('general.Save Role') }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="fa-solid fa-list-check me-2 text-primary"></i> {{ __('general.Existing Roles') }}
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>{{ __('general.Role Name') }}</th>
                                <th>{{ __('general.Permissions') }}</th>
                                <th>{{ __('general.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($roles as $role)
                            <tr>
                                <td><span class="fw-bold">{{ ucfirst($role->name) }}</span></td>
                                <td><span class="badge rounded-pill bg-primary px-3">{{ $role->permissions->count() }}</span></td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('super_admin.roles.show', $role->id) }}" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('super_admin.roles.edit', $role->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('super_admin.roles.destroy', $role->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
