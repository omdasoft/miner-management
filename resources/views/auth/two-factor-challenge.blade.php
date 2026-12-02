@extends('layouts.app')

@section('content')
    <div class="relative flex min-h-screen items-center justify-center px-4 py-12">
        <section class="relative w-full max-w-md rounded-2xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/30 sm:p-8">
            <h1 class="text-2xl font-semibold text-white">Two-factor authentication</h1>
            <p class="mt-2 text-sm text-slate-400">Enter a code from your authenticator app or use a recovery code.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-200" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="mt-6 flex flex-col gap-5" method="POST" action="{{ route('two-factor.login.store') }}">
                @csrf

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="code">Authentication code</label>
                    <input
                        class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                        id="code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        autofocus
                    >
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="recovery_code">Recovery code</label>
                    <input
                        class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                        id="recovery_code"
                        name="recovery_code"
                        type="text"
                        autocomplete="off"
                    >
                </div>

                <button class="rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400" type="submit">
                    Verify
                </button>
            </form>
        </section>
    </div>
@endsection
