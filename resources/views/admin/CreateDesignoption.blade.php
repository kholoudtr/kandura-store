@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')

<div class="container mt-4">

    <h2 class="mb-4">{{__('general.Add New Design Option')}}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('design-options.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">اسم الخيار (عربي)</label>
            <input type="text" name="name_ar" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">اسم الخيار (English)</label>
            <input type="text" name="name_en" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">نوع خيار التصميم</label>
            <select name="type" class="form-select" required>
                <option value="">اختيار النوع...</option>
                <option value="color">Color</option>
                <option value="fabric">Fabric Type</option>
                <option value="dome">Dome Type</option>
                <option value="sleeve">Sleeve Type</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">صور الخيار (اختياري)</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>

        <div class="mb-3">
            <label class="form-label">الحالة</label>
            <select name="is_active" class="form-select">
                <option value="1" selected>نشط</option>
                <option value="0">غير نشط</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-5">إضافة</button>
        <a href="{{ route('design-options.index') }}" class="btn btn-secondary">إلغاء</a>

    </form>

</div>

@endsection
