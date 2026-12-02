@extends('layouts.app')

@section('content')
    <div class="mx-auto min-h-screen max-w-6xl px-4 py-10 sm:px-6">
        <header class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-900/80 px-5 py-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-emerald-400">Miner Management</p>
                <h1 class="mt-1 text-xl font-semibold text-white">My miners</h1>
            </div>

            <div class="flex items-center gap-3">
                <a
                    class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-500 hover:bg-slate-800"
                    href="{{ route('dashboard') }}"
                >
                    Dashboard
                </a>
                <a
                    class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400"
                    href="{{ route('miners.create') }}"
                >
                    Add miner
                </a>
            </div>
        </header>

        @if (session('status'))
            <div class="mt-6 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($miners->isEmpty())
            <section class="mt-6 flex min-h-72 flex-col items-center justify-center rounded-2xl border border-dashed border-slate-700 bg-slate-900/50 px-6 text-center">
                <h2 class="text-lg font-medium text-white">No miners yet</h2>
                <p class="mt-2 max-w-md text-sm text-slate-400">Mining machine records will appear here after they are added to your account.</p>
                <a class="mt-5 rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950" href="{{ route('miners.create') }}">Add your first miner</a>
            </section>
        @else
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($miners as $miner)
                    <article class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
                        <h2 class="text-lg font-semibold text-white">{{ $miner->name }}</h2>
                        <dl class="mt-4 grid gap-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-400">IP address</dt>
                                <dd class="font-mono text-slate-200">{{ $miner->ip_address }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-400">Worker</dt>
                                <dd class="text-slate-200">{{ $miner->worker_name }}</dd>
                            </div>
                            <div class="flex flex-col gap-1">
                                <dt class="text-slate-400">Pool</dt>
                                <dd class="break-all font-mono text-xs text-slate-300">{{ $miner->pool_url }}</dd>
                            </div>
                        </dl>

                        @can('updatePool', $miner)
                            <a
                                class="mt-5 inline-flex rounded-lg border border-slate-700 px-3 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-500 hover:bg-slate-800"
                                href="{{ route('miners.pool.edit', $miner) }}"
                            >
                                Edit pool
                            </a>
                        @endcan
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $miners->links() }}
            </div>
        @endif
    </div>
@endsection
