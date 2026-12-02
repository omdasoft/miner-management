<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'owner@example.com',
            'password' => 'SecurePassword123!',
        ]);

        $response = $this->post('/login', [
            'email' => 'owner@example.com',
            'password' => 'SecurePassword123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'owner@example.com',
            'password' => 'SecurePassword123!',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'owner@example.com',
            'password' => 'IncorrectPassword123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_is_rate_limited(): void
    {
        $response = null;
        
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $response = $this->from('/login')->post('/login', [
                'email' => 'owner@example.com',
                'password' => 'IncorrectPassword123!',
            ]);
        }

        $response->assertTooManyRequests();
        $this->assertGuest();
    }
}
