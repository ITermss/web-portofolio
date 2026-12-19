<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/projects')->assertRedirect('/login');
        $this->get('/post/projects')->assertRedirect('/login');
        $this->get('/post/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_access_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/post/dashboard')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/projects')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/projects/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/projects/trash')
            ->assertStatus(200);
    }
}
