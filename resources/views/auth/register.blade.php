@extends('layouts.app')

@section('content')
    <div class="relative flex min-h-screen items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-32 -top-32 size-80 rounded-full bg-emerald-500/10 blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 size-96 rounded-full bg-cyan-500/10 blur-3xl"></div>
        </div>

        <section class="relative w-full max-w-md">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-5 flex size-12 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-400/10 text-emerald-400">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="4" width="16" height="16" rx="3"></rect>
                        <path d="M9 4v16M15 4v16M4 9h16M4 15h16"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-semibold tracking-tight text-white">Create your account</h1>
                <p class="mt-2 text-sm text-slate-400">Register to manage your mining machines</p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-200" role="alert">
                        <p class="font-medium">Please correct the following:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="flex flex-col gap-5" method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-200" for="name">Name</label>
                        <input
                            class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            autofocus
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-200" for="email">Email address</label>
                        <input
                            class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-200" for="password">Password</label>
                        <input
                            class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-200" for="password_confirmation">Confirm password</label>
                        <input
                            class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button
                        class="mt-1 flex w-full justify-center rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400 focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-emerald-400/40"
                        type="submit"
                    >
                        Create account
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-400">
                    Already have an account?
                    <a class="font-medium text-emerald-400 transition hover:text-emerald-300" href="{{ route('login') }}">Sign in</a>
                </p>
            </div>
        </section>
    </div>
@endsection
