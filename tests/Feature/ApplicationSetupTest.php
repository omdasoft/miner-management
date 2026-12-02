<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_boots(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_user_factory_creates_a_user(): void
    {
        $user = User::factory()->create();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
        $this->assertNotNull($user->password);
    }
}
