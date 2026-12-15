<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_seeder_seeds_only_one_admin_user(): void
    {
        $this->seed(UserSeeder::class);

        $this->assertSame(1, User::count());
        $this->assertDatabaseHas('users', [
            'email' => 'admin@admin.com',
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_create_a_new_user_with_default_admin_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('user-controller-index'))
            ->post(route('user-controller-create'), [
                'name' => 'Admin Baru',
                'email' => 'admin-baru@example.com',
                'password' => 'password123',
            ])
            ->assertRedirect(route('user-controller-index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Admin Baru',
            'email' => 'admin-baru@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_creating_user_always_assigns_admin_role_even_if_another_role_is_sent(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('user-controller-index'))
            ->post(route('user-controller-create'), [
                'name' => 'Admin Tetap',
                'email' => 'admin-tetap@example.com',
                'password' => 'password123',
                'role' => 'superadmin',
            ])
            ->assertRedirect(route('user-controller-index'));

        $this->assertDatabaseHas('users', [
            'email' => 'admin-tetap@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_edit_another_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('user-controller-index'))
            ->patch(route('user-controller-edit', $otherAdmin->id), [
                'name' => 'Admin Diperbarui',
                'role' => 'staff',
            ])
            ->assertRedirect(route('user-controller-index'));

        $this->assertDatabaseHas('users', [
            'id' => $otherAdmin->id,
            'name' => 'Admin Diperbarui',
            'role' => 'admin',
        ]);
    }

    public function test_admin_cannot_edit_self_from_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Awal']);

        $this->actingAs($admin)
            ->from(route('user-controller-index'))
            ->patch(route('user-controller-edit', $admin->id), ['name' => 'Diubah Sendiri'])
            ->assertRedirect(route('user-controller-index'))
            ->assertSessionHasErrors('server');

        $this->assertSame('Admin Awal', $admin->fresh()->name);
    }

    public function test_admin_can_delete_another_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('user-controller-index'))
            ->delete(route('user-controller-delete', $otherAdmin->id))
            ->assertRedirect(route('user-controller-index'));

        $this->assertDatabaseMissing('users', ['id' => $otherAdmin->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('user-controller-index'))
            ->delete(route('user-controller-delete', $admin->id))
            ->assertRedirect(route('user-controller-index'))
            ->assertSessionHasErrors('server');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
