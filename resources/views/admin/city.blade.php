@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white"><strong>{{ __('general.Add New City') }}</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.cities.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <input type="text" name="name_ar" class="form-control" placeholder="الاسم بالعربي" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="name_en" class="form-control" placeholder="Name in English" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="gold-btn w-100">{{ __('Add') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Arabic</th><th>English</th><th>Action</th></tr></thead>
            <tbody>
                @foreach($cities as $city)
                <tr>
                    <td>{{ $city->id }}</td>
                    <td>{{ $city->getTranslation('name', 'ar') }}</td>
                    <td>{{ $city->getTranslation('name', 'en') }}</td>
                    <td>
                        <form action="{{ route('admin.cities.destroy', $city->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm text-danger"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
