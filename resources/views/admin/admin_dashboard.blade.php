    @extends('layouts.admin')
    @php
        App::setLocale(session('locale','en'))
    @endphp
    @section('content')
    <style>.table .btn-sm {
    font-size: 11px;
    letter-spacing: 0.5px;
    font-weight: 600;
    border-radius: 4px;
}
.badge {
    font-size: 0.85rem;
    padding: 0.5em 0.8em;
}</style>
    <div class="container-fluid py-4">

        <h2 class="fw-bold mb-4 text-primary position-relative">
            <i class="fa-solid fa-person-dress me-2"></i>
            {{__('general.Users & Addresses')}}
        <img src="https://upload.wikimedia.org/wikipedia/commons/4/4f/Palm_tree_icon.svg"
        class="position-absolute top-0 end-0"
        style="width:40px; opacity:0.2;">

        </h2>

        <div class="card shadow border-0 position-relative">
            <img src="{{ asset('images/kanoura-icon.svg') }}"
                class="position-absolute top-0 end-0 m-3"
                style="width:50px; opacity:0.15; z-index:0;">
            <div class="card-header bg-gulf text-white position-relative" style="z-index:1;">
                <h5 class="mb-0 fw-semibold">All Registered Users</h5>
            </div>

            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Avatar</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Addresses</th>
                            <th>Wallet</th>
                            <th>Actions</th>
                            <th>Registered At</th>
                            <th>Active</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            {{-- Avatar --}}
                            <td>
                                <img src="{{ $user->avatar_url }}"
     alt="Avatar"
     class="rounded-circle"
     style="width:40px;height:40px;object-fit:cover;">

                            </td>

                              {{-- User info --}}
                            <td>
                                <strong>{{ $user->name }}</strong><br>
                                <small class="text-muted">ID: {{ $user->id }}</small>
                            </td>

                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>

                            {{-- Addresses --}}
                            <td style="max-width:300px;">
                                @forelse($user->addresses as $address)
                                    <div class="border rounded p-2 mb-1 bg-light">
                                        <strong>{{ $address->city ? $address->city->getTranslation('name', 'en') : 'Unknown' }}</strong>,
                                        {{ $address->street ?? '' }}
                                        @if($address->house_number)
                                            , House #: {{ $address->house_number }}
                                        @endif
                                        <br>
                                        <small class="text-muted">({{ $address->type ?? 'home' }})</small>
                                    </div>
                                @empty
                                    <span class="text-muted">No addresses</span>
                                @endforelse
                            </td>
                           {{-- عمود المحفظة --}}
<td>
    <div class="badge rounded-pill bg-light text-dark border p-2">
        <i class="fa-solid fa-wallet text-success me-1"></i>
        <span class="fw-bold">
            ${{ number_format($user->wallet ? $user->wallet->balance : 0, 2) }}
        </span>
    </div>
</td>


{{-- عمود العمليات (أزرار المحفظة) --}}
<td>
    <div class="btn-group" role="group">
        {{-- زر الإضافة --}}
        <a href="{{ route('admin.wallet.create', $user) }}"
           class="btn btn-sm btn-success" title="Add Balance">
            <i class="fa-solid fa-plus"></i>
        </a>

        {{-- زر الخصم/السحب --}}
        <a href="{{ route('admin.wallet.withdraw', $user) }}"
           class="btn btn-sm btn-danger" title="Withdraw Balance">
            <i class="fa-solid fa-minus"></i>
        </a>
    </div>
</td>


                            {{-- Registered at --}}
                            <td>{{ optional($user->created_at)->format('Y-m-d') ?? '-' }}</td>

                            {{-- Active checkbox --}}
                            <td>
                                <input type="checkbox"
                                    class="form-check-input toggle-active"
                                    data-user-id="{{ $user->id }}"
                                    {{ $user->is_active ? 'checked' : '' }}>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white">
               {{-- {{ $users->links() }} --}}
            </div>
        </div>

    </div>

    {{-- AJAX لتحديث حالة الحساب --}}
    <script>
    document.querySelectorAll('.toggle-active').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const userId = this.dataset.userId;
            const isActive = this.checked ? 1 : 0;

            fetch(`/admin/users/${userId}/toggle-active`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ is_active: isActive })
            }).then(res => res.json())
            .then(data => {
                if(data.success) console.log('User updated');
            });
        });
    });
    </script>

    @endsection

    {{-- Custom CSS للألوان الخليجية --}}
    @push('styles')
    <style>
    .bg-gulf {
        background: linear-gradient(90deg, #FFD580, #FFB347);
    }
    </style>
    @endpush
