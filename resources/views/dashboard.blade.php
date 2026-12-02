@extends('layouts.app')

@section('content')
    <div class="mx-auto flex min-h-screen max-w-5xl flex-col px-4 py-10 sm:px-6">
        <header class="flex items-center justify-between rounded-2xl border border-white/10 bg-slate-900/80 px-5 py-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-emerald-400">Miner Management</p>
                <h1 class="mt-1 text-xl font-semibold text-white">Dashboard</h1>
            </div>

            <div class="flex items-center gap-3">
                <a
                    class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-500 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-slate-400/20"
                    href="{{ route('profile.edit') }}"
                >
                    Profile
                </a>

                <a
                    class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-500 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-slate-400/20"
                    href="{{ route('miners.index') }}"
                >
                    Miners
                </a>

                <a
                    class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-500 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-slate-400/20"
                    href="{{ route('security') }}"
                >
                    Security
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-500 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-slate-400/20"
                        type="submit"
                    >
                        Log out
                    </button>
                </form>
            </div>
        </header>

        <main class="mt-6 rounded-2xl border border-white/10 bg-slate-900/80 p-6">
            <p class="text-slate-300">Welcome, <span class="font-medium text-white">{{ auth()->user()->name }}</span>.</p>

            @if (session('status'))
                <div class="mt-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

        </main>
    </div>
@endsection
