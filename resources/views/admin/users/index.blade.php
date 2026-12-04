@extends('layouts.app')

@section('title', 'Kelola Role Pengguna')

@section('content')
@php
    $roleLabels = [
        'admin' => 'Admin',
        'petugas' => 'Petugas',
        'penyewa' => 'Penyewa',
        'user' => 'User (kompatibilitas lama)',
    ];
@endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Role Pengguna</h3>
        <p class="text-muted mb-0">Hanya admin yang dapat mengubah role akun.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role Saat Ini</th>
                    <th>Ubah Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-secondary">{{ $roleLabels[$user->role] ?? $user->role }}</span></td>
                        <td>
                            @if($user->is(auth()->user()))
                                <span class="text-muted small">Role akun admin yang sedang digunakan tidak dapat diubah.</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.update-role', $user) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" aria-label="Role untuk {{ $user->name }}" required>
                                        @foreach(\App\Models\User::ROLES as $role)
                                            <option value="{{ $role }}" @selected($user->role === $role)>{{ $roleLabels[$role] ?? ucfirst($role) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-success text-nowrap">Simpan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada akun pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
