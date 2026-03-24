@extends('layouts.admin')
@php
    App::setLocale(session('locale','en'))
@endphp
@section('content')
<div class="container py-4">

    <div class="card shadow-sm rounded-4">
        <div class="card-body">

            <h4 class="fw-bold mb-3 text-primary">
                {{__('general.Add Wallet Balance')}}
            </h4>

            <div class="mb-3">
                <strong>User Name:</strong> {{ $user->name }} <br>
                <strong>Email:</strong> {{ $user->email }} <br>
                <strong>Current Balance:</strong>
                <span class="badge bg-success">
                    ${{ optional($user->wallet)->balance ?? 0 }}
                </span>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.wallet.store', $user) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        balance
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="balance"
                        class="form-control @error('balance') is-invalid @enderror"
                        placeholder="e.g. 100.00"
                        required
                    >

                    @error('balance')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button class="btn btn-primary px-4">
                    Add Balance
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
