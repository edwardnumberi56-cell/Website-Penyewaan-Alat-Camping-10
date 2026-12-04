@extends('layouts.app')

@section('title', 'Kelola Role Pengguna')

@section('content')
@php
    $roleLabels = [
        'admin' => 'Admin',
        'petugas' => 'Petugas',
        'penyewa' => 'Penyewa',
    ];
    $roleBadgeClasses = [
        'admin' => 'role-badge--admin',
        'petugas' => 'role-badge--staff',
        'penyewa' => 'role-badge--renter',
    ];
@endphp
<section class="roles-page">
    <header class="roles-header">
        <div>
            <span class="roles-eyebrow">Keamanan CampRent</span>
            <h1>Kelola Role Pengguna</h1>
            <p>Atur hak akses dan peran pengguna CampRent.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-success roles-back-action">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14.5 5-7 7 7 7M8 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Kembali ke Dashboard
        </a>
    </header>

    <div class="roles-stats">
        <article class="roles-stat roles-stat--total">
            <span class="roles-stat__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.5a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4V20m7-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.5a4 4 0 0 1 0 7.7m6 8.3v-1.5a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
            <span>Total Pengguna</span>
            <strong>{{ number_format($totalUsers, 0, ',', '.') }}</strong>
        </article>
        <article class="roles-stat roles-stat--admin">
            <span class="roles-stat__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3 4 6v5.5c0 4.5 3.1 7.7 8 9.5 4.9-1.8 8-5 8-9.5V6l-8-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <span>Total Admin</span>
            <strong>{{ number_format((int) ($roleCounts['admin'] ?? 0), 0, ',', '.') }}</strong>
        </article>
        <article class="roles-stat roles-stat--staff">
            <span class="roles-stat__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M4 20a8 8 0 0 1 16 0M18 5.5a3 3 0 0 1 0 5.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
            <span>Total Petugas</span>
            <strong>{{ number_format((int) ($roleCounts['petugas'] ?? 0), 0, ',', '.') }}</strong>
        </article>
        <article class="roles-stat roles-stat--renter">
            <span class="roles-stat__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
            <span>Total Penyewa</span>
            <strong>{{ number_format((int) ($roleCounts['penyewa'] ?? 0), 0, ',', '.') }}</strong>
        </article>
    </div>

    <section class="roles-panel">
        <form method="GET" action="{{ route('admin.users.index') }}" class="roles-toolbar">
            <div class="roles-toolbar__search">
                <label for="user-search">Cari nama atau email</label>
                <input id="user-search" type="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Cari pengguna">
            </div>
            <div>
                <label for="user-role-filter">Filter role</label>
                <select id="user-role-filter" name="role" class="form-select">
                    <option value="">Semua role</option>
                    @foreach(\App\Models\User::ROLES as $role)
                        <option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ $roleLabels[$role] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="roles-toolbar__actions">
                <button type="submit" class="btn btn-success">Terapkan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="roles-table-heading">
            <div>
                <h2>Daftar Pengguna</h2>
                <p>{{ $users->total() }} akun ditemukan</p>
            </div>
            <span class="roles-security-note">Hanya Admin yang dapat mengubah role</span>
        </div>
        <div class="roles-table-scroll">
            <table class="table roles-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role Saat Ini</th>
                        <th scope="col">Ubah Role</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $displayRole = in_array($user->role, \App\Models\User::ROLES, true)
                                ? $user->role
                                : 'penyewa';
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $users->firstItem() + $loop->index }}</td>
                            <td class="roles-user-name">{{ $user->name }}</td>
                            <td class="roles-user-email">{{ $user->email }}</td>
                            <td><span class="role-badge {{ $roleBadgeClasses[$displayRole] }}">{{ $roleLabels[$displayRole] }}</span></td>
                            <td>
                                @if(!$user->is(auth()->user()))
                                    <form id="role-form-{{ $user->id }}" method="POST" action="{{ route('admin.users.update-role', $user) }}" class="roles-change-form">
                                        @csrf
                                        @method('PATCH')
                                        <label class="visually-hidden" for="role-select-{{ $user->id }}">Pilih role untuk {{ $user->name }}</label>
                                        <select id="role-select-{{ $user->id }}" name="role" class="form-select" required>
                                            @foreach(\App\Models\User::ROLES as $role)
                                                <option value="{{ $role }}" @selected($displayRole === $role)>{{ $roleLabels[$role] }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    <span class="roles-self-label">Akun yang sedang digunakan</span>
                                @endif
                            </td>
                            <td>
                                @if(!$user->is(auth()->user()))
                                    <button type="submit" form="role-form-{{ $user->id }}" class="btn btn-sm btn-success">Simpan</button>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="roles-empty">Tidak ada pengguna yang cocok dengan filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="roles-pagination">{{ $users->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
</section>
@endsection
