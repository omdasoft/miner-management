<?php

namespace Tests\Feature\Miners;

use App\Models\Miner;
use App\Models\PoolChangeLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PoolUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_update_pool_and_create_audit_log(): void
    {
        $this->freezeTime();
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create([
            'pool_url' => 'stratum+tcp://old.example.com:3333',
        ]);

        $response = $this->actingAs($owner)
            ->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->patch('/miners/'.$miner->id.'/pool', [
                'pool_url' => 'stratum+ssl://new.example.com:443',
            ]);

        $response->assertRedirect('/miners');
        $response->assertSessionHas('status', 'Pool URL updated successfully.');
        $this->assertSame('stratum+ssl://new.example.com:443', $miner->fresh()->pool_url);

        $log = PoolChangeLog::query()->firstOrFail();

        $this->assertTrue($log->miner->is($miner));
        $this->assertTrue($log->user->is($owner));
        $this->assertSame('stratum+tcp://old.example.com:3333', $log->old_pool_url);
        $this->assertSame('stratum+ssl://new.example.com:443', $log->new_pool_url);
        $this->assertSame('127.0.0.1', $log->ip_address);
        $this->assertSame(now('UTC')->format('Y-m-d H:i:s'), $log->created_at->format('Y-m-d H:i:s'));
    }

    public function test_pool_update_cannot_modify_worker_or_owner(): void
    {
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create([
            'pool_url' => 'stratum+tcp://old.example.com:3333',
            'worker_name' => 'unchanged-worker',
        ]);

        $this->actingAs($owner)->patch('/miners/'.$miner->id.'/pool', [
            'pool_url' => 'stratum+tcp://new.example.com:3333',
            'worker_name' => 'changed-worker',
            'user_id' => User::factory()->create()->id,
        ]);

        $miner->refresh();
        $this->assertSame('stratum+tcp://new.example.com:3333', $miner->pool_url);
        $this->assertSame('unchanged-worker', $miner->worker_name);
        $this->assertTrue($miner->user->is($owner));
    }

    public function test_unchanged_pool_does_not_create_audit_log(): void
    {
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create([
            'pool_url' => 'stratum+tcp://same.example.com:3333',
        ]);

        $this->actingAs($owner)->patch('/miners/'.$miner->id.'/pool', [
            'pool_url' => 'stratum+tcp://same.example.com:3333',
        ]);

        $this->assertDatabaseCount('pool_change_logs', 0);
        $this->assertSame('stratum+tcp://same.example.com:3333', $miner->fresh()->pool_url);
    }

    public function test_pool_updates_are_rate_limited(): void
    {
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create([
            'pool_url' => 'stratum+tcp://start.example.com:3333',
        ]);

        $response = null;

        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $response = $this->actingAs($owner)->patch('/miners/'.$miner->id.'/pool', [
                'pool_url' => 'stratum+ssl://pool-'.$attempt.'.example.com:443',
            ]);
        }

        $response->assertTooManyRequests();
        $this->assertDatabaseCount('pool_change_logs', 5);
    }

    public function test_rate_limit_is_per_user(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $firstMiner = Miner::factory()->for($firstUser)->create([
            'pool_url' => 'stratum+tcp://first.example.com:3333',
        ]);
        $secondMiner = Miner::factory()->for($secondUser)->create([
            'pool_url' => 'stratum+tcp://second.example.com:3333',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->actingAs($firstUser)->patch('/miners/'.$firstMiner->id.'/pool', [
                'pool_url' => 'stratum+tcp://first-'.$attempt.'.example.com:3333',
            ]);
        }

        $this->actingAs($firstUser)
            ->patch('/miners/'.$firstMiner->id.'/pool', [
                'pool_url' => 'stratum+tcp://first-limited.example.com:3333',
            ])
            ->assertTooManyRequests();

        $this->actingAs($secondUser)
            ->patch('/miners/'.$secondMiner->id.'/pool', [
                'pool_url' => 'stratum+tcp://second-new.example.com:3333',
            ])
            ->assertRedirect('/miners');

        $this->assertDatabaseCount('pool_change_logs', 6);
    }

    public function test_rate_limit_resets_after_window(): void
    {
        $this->freezeTime();
        $owner = User::factory()->create();
        $miner = Miner::factory()->for($owner)->create([
            'pool_url' => 'stratum+tcp://initial.example.com:3333',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->actingAs($owner)->patch('/miners/'.$miner->id.'/pool', [
                'pool_url' => 'stratum+tcp://attempt-'.$attempt.'.example.com:3333',
            ]);
        }

        $this->actingAs($owner)
            ->patch('/miners/'.$miner->id.'/pool', [
                'pool_url' => 'stratum+tcp://limited.example.com:3333',
            ])
            ->assertTooManyRequests();

        $this->travel(61)->seconds();

        $this->actingAs($owner)
            ->patch('/miners/'.$miner->id.'/pool', [
                'pool_url' => 'stratum+tcp://after-reset.example.com:3333',
            ])
            ->assertRedirect('/miners');

        $this->assertDatabaseCount('pool_change_logs', 6);
    }
}
