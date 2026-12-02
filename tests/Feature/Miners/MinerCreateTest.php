<?php

namespace Tests\Feature\Miners;

use App\Models\Miner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinerCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_miner(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/miners', [
            'name' => 'Rig Alpha',
            'ip_address' => '192.168.1.50',
            'pool_url' => 'stratum+tcp://pool.example.com:3333',
            'worker_name' => 'rig-alpha',
        ]);

        $response->assertRedirect('/miners');

        $this->assertDatabaseHas('miners', [
            'user_id' => $user->id,
            'name' => 'Rig Alpha',
            'ip_address' => '192.168.1.50',
            'pool_url' => 'stratum+tcp://pool.example.com:3333',
            'worker_name' => 'rig-alpha',
        ]);
        $this->assertDatabaseCount('miners', 1);
    }

    public function test_miner_owner_is_derived_from_session(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)->post('/miners', [
            'name' => 'Owned Rig',
            'ip_address' => '10.0.0.25',
            'pool_url' => 'stratum+ssl://pool.example.com:443',
            'worker_name' => 'owned-rig',
            'user_id' => $otherUser->id,
        ]);

        $miner = Miner::where('name', 'Owned Rig')->firstOrFail();

        $this->assertTrue($miner->user->is($owner));
        $this->assertFalse($miner->user->is($otherUser));
    }

    public function test_invalid_miner_fields_are_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/miners/create')
            ->post('/miners', [
                'name' => '',
                'ip_address' => 'not-an-ip',
                'pool_url' => 'https://pool.example.com:443',
                'worker_name' => '',
            ]);

        $response->assertRedirect('/miners/create');
        $response->assertSessionHasErrors(['name', 'ip_address', 'pool_url', 'worker_name']);
        $this->assertDatabaseCount('miners', 0);
    }

    public function test_guest_cannot_create_miner(): void
    {
        $this->get('/miners/create')->assertRedirect('/login');
        $this->post('/miners', [
            'name' => 'Guest Rig',
            'ip_address' => '10.0.0.10',
            'pool_url' => 'stratum+tcp://pool.example.com:3333',
            'worker_name' => 'guest-rig',
        ])->assertRedirect('/login');

        $this->assertDatabaseCount('miners', 0);
    }

    public function test_create_miner_form_is_available_to_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/miners/create')
            ->assertOk()
            ->assertViewIs('miners.create');
    }
}
