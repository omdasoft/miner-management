<?php

namespace Tests\Feature\Miners;

use App\Models\Miner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinerOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_update_another_users_miner(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create([
            'pool_url' => 'stratum+tcp://original.example.com:3333',
            'worker_name' => 'original-worker',
        ]);

        $response = $this->actingAs($attacker)->patch('/miners/'.$miner->id.'/pool', [
            'pool_url' => 'stratum+ssl://attacker.example.com:443',
            'worker_name' => 'changed-worker',
            'user_id' => $attacker->id,
        ]);

        $response->assertForbidden();

        $miner->refresh();
        $this->assertSame('stratum+tcp://original.example.com:3333', $miner->pool_url);
        $this->assertSame('original-worker', $miner->worker_name);
        $this->assertTrue($miner->user->is($owner));
        $this->assertDatabaseCount('pool_change_logs', 0);
    }

    public function test_owner_can_access_pool_edit_form(): void
    {
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create();

        $this->actingAs($owner)
            ->get('/miners/'.$miner->id.'/pool/edit')
            ->assertOk()
            ->assertViewIs('miners.edit-pool')
            ->assertViewHas('miner', fn (Miner $viewMiner) => $viewMiner->is($miner));
    }

    public function test_non_owner_cannot_access_pool_edit_form(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create();

        $this->actingAs($attacker)
            ->get('/miners/'.$miner->id.'/pool/edit')
            ->assertForbidden();
    }

    public function test_missing_miner_returns_not_found(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/miners/999999/pool/edit')
            ->assertNotFound();

        $this->actingAs($user)
            ->patch('/miners/999999/pool', [
                'pool_url' => 'stratum+tcp://pool.example.com:3333',
            ])
            ->assertNotFound();
    }

    public function test_guest_cannot_update_pool(): void
    {
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create();

        $this->get('/miners/'.$miner->id.'/pool/edit')->assertRedirect('/login');
        $this->patch('/miners/'.$miner->id.'/pool', [
            'pool_url' => 'stratum+tcp://pool.example.com:3333',
        ])->assertRedirect('/login');
    }
}
