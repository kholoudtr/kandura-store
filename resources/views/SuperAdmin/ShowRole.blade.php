@extends('layouts.admin')
@php
    App::setLocale(session('locale', 'en'));
@endphp
@section('content')
<div class="container-fluid">
    <div class="topbar mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('super_admin.roles.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h4 class="mb-0">{{ __('general.Role Details') }}: <span class="text-primary">{{ ucfirst($role->name) }}</span></h4>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white p-3">
            <h5 class="card-title mb-0 fw-bold"><i class="fa-solid fa-key me-2 text-warning"></i>{{ __('general.Assigned Permissions') }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($role->permissions as $permission)
                    <div class="col-md-3 mb-3">
                        <div class="p-3 border rounded shadow-sm bg-light d-flex align-items-center">
                            <i class="fa-solid fa-check-circle text-success me-2"></i>
                            <span class="small fw-bold">{{ ucfirst(str_replace('_', ' ', $permission->name)) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted py-4 w-100">{{ __('general.No permissions found for this role.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
