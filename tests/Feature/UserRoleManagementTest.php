<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_change_another_users_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('Kelola Role Pengguna');

        $this->patch(route('admin.users.update-role', $user), [
            'role' => 'petugas',
        ])->assertRedirect();

        $this->assertSame('petugas', $user->fresh()->role);

        $this->patch(route('admin.users.update-role', $user), [
            'role' => 'superadmin',
        ])->assertSessionHasErrors('role');

        $this->assertSame('petugas', $user->fresh()->role);
    }

    public function test_only_admin_can_access_role_management(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = User::factory()->create(['role' => 'user']);
        $target = User::factory()->create(['role' => 'user']);

        $this->actingAs($petugas)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->patch(route('admin.users.update-role', $target), [
            'role' => 'admin',
        ])->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->patch(route('admin.users.update-role', $target), [
            'role' => 'petugas',
        ])->assertForbidden();

        $this->assertSame('user', $target->fresh()->role);
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-role', $admin), [
                'role' => 'user',
            ])
            ->assertForbidden();

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_registration_and_profile_updates_cannot_assign_roles(): void
    {
        $this->post(route('register'), [
            'name' => 'New Renter',
            'email' => 'renter@example.test',
            'password' => 'CampRent!2026',
            'password_confirmation' => 'CampRent!2026',
            'role' => 'admin',
        ])->assertRedirect();

        $user = User::query()->where('email', 'renter@example.test')->firstOrFail();
        $this->assertSame('penyewa', $user->role);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'New Renter',
                'email' => 'renter@example.test',
                'role' => 'admin',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('penyewa', $user->fresh()->role);
    }

    public function test_role_management_link_is_only_rendered_for_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kelola Role');

        $this->actingAs($petugas)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola Role');
    }
}
