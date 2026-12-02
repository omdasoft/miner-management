<?php

namespace App\Actions\Miners;

use App\Models\Miner;
use App\Models\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class UpdateMinerPoolAction
{
    public function handle(User $actor, Miner $miner, string $poolUrl, string $ipAddress): bool
    {
        return DB::transaction(function () use ($actor, $miner, $poolUrl, $ipAddress): bool {
            $currentMiner = Miner::query()
                ->whereKey($miner->getKey())
                ->firstOrFail();

            if ($currentMiner->user_id !== $actor->getKey()) {
                abort(403);
            }

            if ($currentMiner->pool_url === $poolUrl) {
                return false;
            }

            $oldPoolUrl = $currentMiner->pool_url;

            $currentMiner->forceFill(['pool_url' => $poolUrl])->save();

            $currentMiner->poolChangeLogs()->create([
                'user_id' => $actor->getKey(),
                'old_pool_url' => $oldPoolUrl,
                'new_pool_url' => $poolUrl,
                'ip_address' => $ipAddress,
                'created_at' => Date::now('UTC'),
            ]);

            return true;
        });
    }
}
