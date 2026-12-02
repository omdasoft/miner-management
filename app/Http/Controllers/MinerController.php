<?php

namespace App\Http\Controllers;

use App\Actions\Miners\CreateMinerAction;
use App\Actions\Miners\UpdateMinerPoolAction;
use App\Http\Requests\StoreMinerRequest;
use App\Http\Requests\UpdatePoolRequest;
use App\Models\Miner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MinerController extends Controller
{
    public function index(Request $request): View
    {
        $miners = $request->user()
            ->miners()
            ->latest()
            ->paginate(15);

        return view('miners.index', ['miners' => $miners]);
    }

    public function create(): View
    {
        return view('miners.create');
    }

    public function store(StoreMinerRequest $request, CreateMinerAction $action): RedirectResponse
    {
        $action->handle($request->user(), $request->validated());

        return redirect()
            ->route('miners.index')
            ->with('status', 'Miner added successfully.');
    }

    public function editPool(Miner $miner, Request $request): View
    {
        $request->user()->can('updatePool', $miner)
            ?: abort(403);

        return view('miners.edit-pool', ['miner' => $miner]);
    }

    public function updatePool(UpdatePoolRequest $request, Miner $miner, UpdateMinerPoolAction $action): RedirectResponse
    {
        $changed = $action->handle(
            $request->user(),
            $miner,
            $request->string('pool_url')->toString(),
            $request->ip(),
        );

        return redirect()
            ->route('miners.index')
            ->with('status', $changed
                ? 'Pool URL updated successfully.'
                : 'Pool URL is unchanged.');
    }
}
