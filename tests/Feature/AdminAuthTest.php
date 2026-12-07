<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_username(): void
    {
        $admin = Admin::create([
            'name' => 'LIVA Admin',
            'username' => 'admin',
            'email' => 'admin@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'status' => true,
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertNotNull($admin->fresh()->last_login_at);
    }

    public function test_admin_can_login_with_email(): void
    {
        $admin = Admin::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Super Admin',
            'status' => true,
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'username' => 'superadmin@liva.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_inactive_admin_cannot_login(): void
    {
        Admin::create([
            'name' => 'Inactive Admin',
            'username' => 'inactive',
            'email' => 'inactive@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'status' => false,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.submit'), [
            'username' => 'inactive',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest('admin');
    }

    public function test_admin_cannot_login_with_invalid_password(): void
    {
        Admin::create([
            'name' => 'LIVA Admin',
            'username' => 'admin',
            'email' => 'admin@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'status' => true,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest('admin');
    }

    public function test_authenticated_admin_can_logout(): void
    {
        $admin = Admin::create([
            'name' => 'LIVA Admin',
            'username' => 'admin',
            'email' => 'admin@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'status' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }
}
