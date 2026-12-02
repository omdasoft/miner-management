@extends('layouts.app')

@section('content')
    <div class="mx-auto min-h-screen max-w-3xl px-4 py-10 sm:px-6">
        <a class="text-sm font-medium text-emerald-400 hover:text-emerald-300" href="{{ route('miners.index') }}">&larr; My miners</a>

        <section class="mt-5 rounded-2xl border border-white/10 bg-slate-900/80 p-6 sm:p-8">
            <h1 class="text-2xl font-semibold text-white">Update pool</h1>
            <p class="mt-2 text-sm text-slate-400">{{ $miner->name }}</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-200" role="alert">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="mt-6 flex flex-col gap-5" method="POST" action="{{ route('miners.pool.update', $miner) }}">
                @csrf
                @method('PATCH')

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="pool_url">Pool URL</label>
                    <input
                        class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 font-mono text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                        id="pool_url"
                        name="pool_url"
                        type="text"
                        value="{{ old('pool_url', $miner->pool_url) }}"
                        maxlength="2048"
                        aria-invalid="{{ $errors->has('pool_url') ? 'true' : 'false' }}"
                        required
                    >
                    @error('pool_url')
                        <p class="text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <button class="rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400" type="submit">
                    Update pool
                </button>
            </form>
        </section>
    </div>
@endsection
