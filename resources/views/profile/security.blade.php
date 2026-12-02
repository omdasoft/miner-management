@extends('layouts.app')

@section('content')
    <div class="mx-auto min-h-screen max-w-3xl px-4 py-10 sm:px-6">
        <a class="text-sm font-medium text-emerald-400 hover:text-emerald-300" href="{{ route('dashboard') }}">&larr; Dashboard</a>

        <section class="mt-5 rounded-2xl border border-white/10 bg-slate-900/80 p-6 sm:p-8">
            <h1 class="text-2xl font-semibold text-white">Security settings</h1>

            @if (session('status'))
                <div class="mt-5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" role="status">
                    {{ match (session('status')) {
                        'two-factor-authentication-enabled' => 'Two-factor authentication has been enabled. Scan the QR code and confirm a code.',
                        'two-factor-authentication-confirmed' => 'Two-factor authentication is now confirmed.',
                        'two-factor-authentication-disabled' => 'Two-factor authentication has been disabled.',
                        'recovery-codes-generated' => 'A new set of recovery codes has been generated.',
                        default => 'Your security settings were updated.',
                    } }}
                </div>
            @endif

            @php
                $user = auth()->user();
                $twoFactorEnabled = $user->hasEnabledTwoFactorAuthentication();
                $twoFactorPending = ! is_null($user->two_factor_secret) && is_null($user->two_factor_confirmed_at);
            @endphp

            @if ($twoFactorPending)
                <div class="mt-8">
                    <h2 class="text-lg font-medium text-white">Finish setup</h2>
                    <p class="mt-2 text-sm text-slate-400">Scan this QR code with an authenticator app, then enter the current code.</p>

                    <div class="mt-5 flex flex-col gap-6 sm:flex-row">
                        <div class="rounded-xl border border-white/10 bg-white p-4">
                            {!! $user->twoFactorQrCodeSvg() !!}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-300">Setup key</p>
                            <code class="mt-2 block break-all rounded-lg bg-slate-950 px-3 py-2 text-sm text-emerald-300">{{ Laravel\Fortify\Fortify::currentEncrypter()->decrypt($user->two_factor_secret) }}</code>

                            <form class="mt-5 flex flex-col gap-3" method="POST" action="{{ route('two-factor.confirm') }}">
                                @csrf
                                <label class="text-sm font-medium text-slate-200" for="code">Authenticator code</label>
                                <input
                                    class="block w-full rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                                    id="code"
                                    name="code"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="one-time-code"
                                    required
                                >
                                @error('code', 'confirmTwoFactorAuthentication')
                                    <p class="text-sm text-red-300">{{ $message }}</p>
                                @enderror
                                <button class="rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400" type="submit">
                                    Confirm two-factor authentication
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @elseif (! $twoFactorEnabled)
                <div class="mt-8 flex items-center justify-between gap-4 border-t border-white/10 pt-6">
                    <div>
                        <h2 class="text-lg font-medium text-white">Two-factor authentication</h2>
                        <p class="mt-1 text-sm text-slate-400">Add an extra verification step during login.</p>
                    </div>

                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        <button class="rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400" type="submit">
                            Enable
                        </button>
                    </form>
                </div>
            @else
                <div class="mt-8 border-t border-white/10 pt-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-medium text-white">Two-factor authentication</h2>
                            <p class="mt-1 text-sm text-emerald-300">Enabled</p>
                        </div>

                        <form method="POST" action="{{ route('two-factor.disable') }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-400/30 px-4 py-3 text-sm font-medium text-red-300 hover:bg-red-400/10" type="submit">
                                Disable
                            </button>
                        </form>
                    </div>

                    @if ($user->hasRecoveryCodes())
                        <details class="mt-6 rounded-xl border border-white/10 bg-slate-950/40 p-4">
                            <summary class="cursor-pointer text-sm font-medium text-slate-200">View recovery codes</summary>
                            <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                                @foreach ($user->recoveryCodes() as $code)
                                    <li><code class="rounded bg-slate-950 px-2 py-1 text-sm text-slate-300">{{ $code }}</code></li>
                                @endforeach
                            </ul>
                        </details>

                        <form class="mt-4" method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">
                            @csrf
                            <button class="text-sm font-medium text-emerald-400 hover:text-emerald-300" type="submit">
                                Regenerate recovery codes
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </section>
    </div>
@endsection
