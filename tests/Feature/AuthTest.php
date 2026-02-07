<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        // Setup Temporary User
        $email = 'testtest_' . time() . '@example.com';
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => $email,
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => $email,
            'password' => 'password',
        ]);

        // Cleanup first
        $user->delete();

        // Assert
        $response->assertStatus(302);
        // Default redirect might be /dashboard or /admin/dashboard depending on implementation
        // So checking if authenticated is safer
        $this->assertAuthenticated();
    }
    
    public function test_guest_cannot_access_dashboard()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }
}
