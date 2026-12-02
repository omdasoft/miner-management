<?php

namespace Tests\Feature\Miners;

use App\Models\Miner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_own_miners(): void
    {
        $user = User::factory()->create();
        $miners = Miner::factory()->count(2)->for($user)->create();

        $response = $this->actingAs($user)->get('/miners');

        $response->assertOk();
        $response->assertViewIs('miners.index');
        $response->assertViewHas('miners', function ($listedMiners) use ($miners) {
            return $listedMiners->count() === 2
                && $listedMiners->pluck('id')->sort()->values()->all()
                    === $miners->pluck('id')->sort()->values()->all();
        });
        $response->assertSeeText($miners[0]->name);
        $response->assertSeeText($miners[1]->name);
    }

    public function test_other_users_miners_are_not_visible(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $mine = Miner::factory()->for($user)->create(['name' => 'My Visible Miner']);
        Miner::factory()->for($otherUser)->create([
            'name' => 'Other Private Miner',
            'ip_address' => '203.0.113.77',
            'pool_url' => 'stratum+tcp://private.example.com:4444',
        ]);

        $response = $this->actingAs($user)->get('/miners');

        $response->assertOk();
        $response->assertSeeText($mine->name);
        $response->assertDontSeeText('Other Private Miner');
        $response->assertDontSeeText('203.0.113.77');
        $response->assertDontSeeText('private.example.com');
    }

    public function test_guest_cannot_list_miners(): void
    {
        $this->get('/miners')->assertRedirect('/login');
    }

    public function test_miner_belongs_to_its_user(): void
    {
        $user = User::factory()->create();
        $miner = Miner::factory()->for($user)->create();

        $this->assertTrue($miner->user->is($user));
        $this->assertTrue($user->miners()->whereKey($miner)->exists());
    }

    public function test_empty_miner_list_shows_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/miners')
            ->assertOk()
            ->assertSeeText('No miners yet');
    }
}
