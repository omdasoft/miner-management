<?php

namespace Database\Factories;

use App\Models\Miner;
use App\Models\PoolChangeLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PoolChangeLog>
 */
class PoolChangeLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'miner_id' => Miner::factory(),
            'user_id' => User::factory(),
            'old_pool_url' => 'stratum+tcp://old.example.com:3333',
            'new_pool_url' => 'stratum+ssl://new.example.com:443',
            'ip_address' => fake()->ipv4(),
            'created_at' => now('UTC'),
        ];
    }
}
