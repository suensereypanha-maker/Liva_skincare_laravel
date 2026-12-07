<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDataTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admins_datatable(): void
    {
        $response = $this->get(route('admin.admins.index'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admin_can_view_admins_page(): void
    {
        $admin = Admin::create([
            'name' => 'LIVA Admin',
            'username' => 'admin',
            'email' => 'admin@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'status' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.admins.index'));

        $response->assertOk();
        $response->assertSee('id="admin-table"', false);
    }

    public function test_authenticated_admin_can_fetch_admins_datatable_json(): void
    {
        $admin = Admin::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@liva.com',
            'password' => Hash::make('password123'),
            'role' => 'Super Admin',
            'status' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.admins.index'), ['X-Requested-With' => 'XMLHttpRequest']);

        $response->assertOk();
        $response->assertJsonPath('data.0.username', 'superadmin');
        $response->assertJsonPath('data.0.email', 'superadmin@liva.com');
        $response->assertJsonPath('data.0.role', 'Super Admin');
    }
}
