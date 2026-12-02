<?php

namespace App\Http\Controllers;

use App\Actions\Miners\CreateMinerAction;
use App\Http\Requests\StoreMinerRequest;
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
}
