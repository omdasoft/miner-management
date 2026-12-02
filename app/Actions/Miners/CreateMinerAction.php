<?php

namespace App\Actions\Miners;

use App\Models\Miner;
use App\Models\User;

class CreateMinerAction
{
    /**
     * Initial miner configuration is not written to the pool change audit log.
     *
     * @param  array{name: string, ip_address: string, pool_url: string, worker_name: string}  $attributes
     */
    public function handle(User $user, array $attributes): Miner
    {
        return $user->miners()->create([
            'name' => $attributes['name'],
            'ip_address' => $attributes['ip_address'],
            'pool_url' => $attributes['pool_url'],
            'worker_name' => $attributes['worker_name'],
        ]);
    }
}
