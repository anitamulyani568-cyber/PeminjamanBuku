<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin12345',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'ADMIN@GMAIL.COM',
            'password' => 'admin12345',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_login_redirects_to_user_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi',
            'email' => 'budi@library.com',
            'password' => 'password',
            'role' => User::ROLE_USER,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'budi@library.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
