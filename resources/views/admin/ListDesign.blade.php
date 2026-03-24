@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="fa-solid fa-shirt me-2"></i>
            {{__('general.All Designs')}}
        </h2>
        <i class="fa-solid fa-tree" style="font-size:35px; opacity:0.3;"></i>
    </div>

    <div class="card shadow-lg border-0">

        <div class="p-3 border-bottom bg-light">
            <form method="GET" class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Search name or user">
                </div>
                <div class="col-md-2">
                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                           class="form-control" placeholder="Min Price">
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                           class="form-control" placeholder="Max Price">
                </div>
                <div class="col-md-3">
                    <select name="size[]" class="form-select" multiple>
                        @foreach($sizes as $size)
                            <option value="{{ $size->id }}"
                                {{ in_array($size->id, request('size', [])) ? 'selected' : '' }}>
                                {{ $size->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="designOptionIds[]" class="form-select" multiple>
                        @foreach($options as $opt)
                            <option value="{{ $opt->id }}"
                                {{ in_array($opt->id, request('designOptionIds', [])) ? 'selected' : '' }}>
                                 {{ is_array($opt->name) ? ($opt->name['en'] ?? $opt->name['ar']) : $opt->name }}

                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 text-end mt-2">
                    <button class="btn btn-primary px-4">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.designs.index') }}" class="btn btn-secondary px-3">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-header bg-gulf text-brown">
            <h5 class="mb-0 fw-semibold">
                <i class="fa-solid fa-list me-2"></i> Designs Table
            </h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Name (AR)</th>
                        <th>Name (EN)</th>
                        <th>Description (AR)</th>
                        <th>Description (EN)</th>
                        <th>Price</th>
                        <th>Measurements</th>
                        <th>Design Options</th>
                        <th>Images</th>
                        <th>Created</th>
                        <th>Updated</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($designs as $design)
                    <tr>
                        <td>{{ $design->id }}</td>
                        <td>
                            <strong>{{ $design->user->name ?? 'N/A' }}</strong><br>
                            <small class="text-muted">ID: {{ $design->user->id ?? '-' }}</small>
                        </td>
                        <td>{{ $design->name['ar'] ?? '-' }}</td>
                        <td>{{ $design->name['en'] ?? '-' }}</td>
                        <td style="max-width:200px;"><small>{{ $design->description['ar'] ?? '-' }}</small></td>
                        <td style="max-width:200px;"><small>{{ $design->description['en'] ?? '-' }}</small></td>
                        <td><span class="badge bg-success px-3 py-2">{{ $design->price }} $</span></td>
                        <td>
                            @foreach($design->measurementsDesign as $m)
                                <span class="badge bg-secondary">{{ $m->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            @foreach($design->design_options as $opt)
                                <div class="small">
                                    <strong>
                                    {{ $opt->type ?? 'N/A' }}:
                                    {{ $opt->name['en'] }}
                                    </strong>
                                    <span class="text-muted">{{ $opt->pivot->value }}</span>
                                </div>
                            @endforeach
                        </td>
                        <td>
                           @foreach($design->images as $img)
    <img src="{{ asset('storage/' . $img->path) }}" alt="Design Image" width="80">
@endforeach
                        </td>
                        <td>{{ $design->created_at->format('Y-m-d') }}</td>
                        <td>{{ $design->updated_at->format('Y-m-d') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-4 text-muted">
                            <i class="fa fa-folder-open"></i> No designs found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white">
            {{ $designs->links() }}
        </div>
    </div>
</div>

@endsection
