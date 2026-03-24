@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">{{__('general.All Design Options')}}</h2>
        <a href="{{ route('design-options.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> {{__('general.Add Design Option')}}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Name (Arabic)</th>
                <th>Name (English)</th>
                <th>Type</th>
                <th>Status</th>
                <th>Image</th>
                {{-- <th>Actions</th> --}}
            </tr>
        </thead>
        <tbody>
            {{-- Ensure the $options variable is passed and has data --}}
            @forelse ($options ?? [] as $option)
                <tr>
                    <td>{{ $option->id }}</td>
                    {{-- Based on your service code, 'name' fields are JSON translatable fields --}}
                    <td>{{ $option->name['ar'] ?? '-' }}</td>
                    <td>{{ $option->name['en'] ?? '-' }}</td>
                    <td>{{ ucfirst($option->type) }}</td>
                    <td>
                        <span class="badge bg-{{ $option->is_active ? 'success' : 'danger' }}">
                            {{ $option->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        {{-- Access the first image via the relationship --}}
                       @foreach($option->images as $img)
<img src="{{ asset('storage/' . $img->path) }}" width="50" alt="Option Image">
@endforeach

                    </td>
                    {{-- <td>
                        {{-- Add edit and delete buttons here if needed
                        <a href="#" class="btn btn-sm btn-info">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger">Delete</a>
                    </td> --}}
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No design options to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-4">
        {{ $options->links() }}
    </div>
</div>
@endsection
