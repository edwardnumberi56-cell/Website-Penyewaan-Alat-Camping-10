<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserRoleController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->paginate(20),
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
