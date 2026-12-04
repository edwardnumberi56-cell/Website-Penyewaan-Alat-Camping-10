<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserRoleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', Rule::in(User::ROLES)],
        ]);
        $query = User::query();

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $query->where(fn ($userQuery) => $userQuery
                ->where('name', 'like', $search)
                ->orWhere('email', 'like', $search));
        }

        if (! empty($filters['role'])) {
            if ($filters['role'] === 'penyewa') {
                $query->whereIn('role', ['penyewa', 'user']);
            } else {
                $query->where('role', $filters['role']);
            }
        }

        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');
        if ($roleCounts->has('user')) {
            $roleCounts->put('penyewa', $roleCounts->get('penyewa', 0) + $roleCounts->get('user'));
            $roleCounts->forget('user');
        }

        return view('admin.users.index', [
            'users' => $query->orderBy('name')->paginate(20)->withQueryString(),
            'filters' => $filters,
            'totalUsers' => User::count(),
            'roleCounts' => $roleCounts,
        ]);
    }

    public function update(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $role = $request->validated('role');

        DB::transaction(function () use ($role, $user): void {
            $adminIds = User::query()
                ->where('role', 'admin')
                ->lockForUpdate()
                ->pluck('id');
            $target = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->role === 'admin' && $role !== 'admin' && $adminIds->count() <= 1) {
                throw ValidationException::withMessages([
                    'role' => 'Minimal harus ada satu akun admin.',
                ]);
            }

            $target->role = $role;
            $target->save();
        });

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }
}
