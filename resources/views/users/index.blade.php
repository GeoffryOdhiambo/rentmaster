@extends('layouts.app')

@section('title', 'Manage business users - RentalMaster')
@section('page-breadcrumb', 'Workspace / Users')
@section('page-title', 'Manage business users')
@section('page-subtitle', 'Invite teammates to help with collections, service charges, or accounting.')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
    @endphp

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Seats overview</p>
                <h2 style="margin: 0;">Team seats</h2>
                <p class="muted">
                    Every user is scoped to {{ $workspace->name ?? 'this workspace' }}. Invite accountants, managers, or fellow admins.
                </p>
            </div>
            <button class="btn btn-primary" type="button" id="openInviteModal">+ Invite teammate</button>
        </div>

        @if (session('status'))
            <div class="alert" style="margin-top:1rem;">
                {{ session('status') }}
            </div>
        @endif

        <div class="table-wrapper" style="margin-top:1.5rem;">
            <table>
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td data-label="Name">{{ $user->name }}</td>
                            <td data-label="Email">{{ $user->email }}</td>
                            <td data-label="Role">{{ str($user->role)->headline() }}</td>
                            <td data-label="Status">
                                <span class="status-pill status-pill--success">Active</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:1.2rem;">
                                <p class="muted" style="margin:0;">No teammates yet. Use “Invite teammate” to give someone access.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal" id="inviteUserModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <div>
                    <h3 style="margin:0;">Invite teammate</h3>
                    <p class="muted" style="margin:0;">They will receive login instructions after you share the credentials.</p>
                </div>
                <button type="button" class="btn btn-secondary" data-close-modal>Close</button>
            </div>
            <form method="POST" action="{{ route('users.store') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Full name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Role</span>
                    <select name="role" required>
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select a role</option>
                        @foreach ($roleOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', 'admin') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Temporary password</span>
                    <input type="password" name="password" placeholder="Min 8 characters" required>
                    @error('password') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Create user</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const inviteModal = document.getElementById('inviteUserModal');
        const openInviteBtn = document.getElementById('openInviteModal');
        const closeBtns = document.querySelectorAll('#inviteUserModal [data-close-modal]');

        const openModal = () => inviteModal?.classList.add('open');
        const closeModal = () => inviteModal?.classList.remove('open');

        openInviteBtn?.addEventListener('click', openModal);
        closeBtns.forEach((btn) => btn.addEventListener('click', closeModal));
        inviteModal?.addEventListener('click', (event) => {
            if (event.target === inviteModal) {
                closeModal();
            }
        });

        @if ($errors->any())
            openModal();
        @endif
    </script>
@endpush
