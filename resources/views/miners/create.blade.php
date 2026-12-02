@extends('layouts.app')

@section('content')
    <div class="mx-auto min-h-screen max-w-3xl px-4 py-10 sm:px-6">
        <a class="text-sm font-medium text-emerald-400 hover:text-emerald-300" href="{{ route('miners.index') }}">&larr; My miners</a>

        <section class="mt-5 rounded-2xl border border-white/10 bg-slate-900/80 p-6 sm:p-8">
            <h1 class="text-2xl font-semibold text-white">Add a miner</h1>
            <p class="mt-2 text-sm text-slate-400">Register the machine configuration for your account.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-200" role="alert">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="mt-6 grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('miners.store') }}">
                @csrf

                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label class="text-sm font-medium text-slate-200" for="name">Miner name</label>
                    <input class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15" id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" required autofocus>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="ip_address">IP address</label>
                    <input class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15" id="ip_address" name="ip_address" type="text" value="{{ old('ip_address') }}" maxlength="45" required>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="worker_name">Worker name</label>
                    <input class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15" id="worker_name" name="worker_name" type="text" value="{{ old('worker_name') }}" maxlength="255" required>
                </div>

                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label class="text-sm font-medium text-slate-200" for="pool_url">Pool URL</label>
                    <input class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 font-mono text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15" id="pool_url" name="pool_url" type="text" value="{{ old('pool_url') }}" maxlength="2048" placeholder="stratum+tcp://pool.example.com:3333" required>
                </div>

                <button class="rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400 sm:col-span-2" type="submit">Create miner</button>
            </form>
        </section>
    </div>
@endsection
