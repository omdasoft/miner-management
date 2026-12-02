@extends('layouts.app')

@section('content')
    <div class="mx-auto min-h-screen max-w-3xl px-4 py-10 sm:px-6">
        <a class="text-sm font-medium text-emerald-400 hover:text-emerald-300" href="{{ route('dashboard') }}">&larr; Dashboard</a>

        <section class="mt-5 rounded-2xl border border-white/10 bg-slate-900/80 p-6 sm:p-8">
            <h1 class="text-2xl font-semibold text-white">Profile settings</h1>

            @if (session('status'))
                <div class="mt-5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-200" role="alert">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="mt-6 flex flex-col gap-6" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-5">
                    @if ($user->avatar_path)
                        <img
                            id="profile-avatar-preview"
                            class="size-24 rounded-full border border-white/10 object-cover"
                            src="{{ route('profile.avatar') }}"
                            alt="{{ $user->name }}"
                        >
                    @else
                        <div
                            id="profile-avatar-preview-placeholder"
                            class="flex size-24 items-center justify-center rounded-full border border-white/10 bg-slate-950 text-2xl font-semibold text-emerald-400"
                        >
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <img id="profile-avatar-preview" class="hidden size-24 rounded-full border border-white/10 object-cover" alt="New profile picture">
                    @endif

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-200" for="avatar">Profile picture</label>
                        <input
                            class="block rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-2 text-sm text-slate-300 file:mr-3 file:border-0 file:bg-emerald-500 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-slate-950"
                            id="avatar"
                            name="avatar"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            data-max-avatar-size="2097152"
                        >
                        <p id="avatar-size-error" class="hidden text-sm text-red-300" role="alert">The profile picture must be 2 MiB or smaller.</p>
                        @error('avatar')
                            <p class="text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="name">Name</label>
                    <input
                        class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        maxlength="255"
                        required
                    >
                    @error('name')
                        <p class="text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-200" for="email">Email address</label>
                    <input
                        class="rounded-lg border border-slate-700 bg-slate-950/60 px-3.5 py-3 text-sm text-white outline-none focus:border-emerald-400 focus:ring-3 focus:ring-emerald-400/15"
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email) }}"
                        maxlength="255"
                        required
                    >
                    @error('email')
                        <p class="text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <button class="rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400" type="submit">
                    Save profile
                </button>
            </form>
        </section>
    </div>

    <script>
        const avatarInput = document.querySelector('#avatar');
        const avatarSizeError = document.querySelector('#avatar-size-error');
        const avatarPreview = document.querySelector('#profile-avatar-preview');
        const avatarPlaceholder = document.querySelector('#profile-avatar-preview-placeholder');

        avatarInput?.addEventListener('change', () => {
            const file = avatarInput.files?.[0];
            const isTooLarge = file && file.size > Number(avatarInput.dataset.maxAvatarSize);

            avatarSizeError?.classList.toggle('hidden', !isTooLarge);
            avatarInput.setCustomValidity(isTooLarge ? 'The profile picture must be 2 MiB or smaller.' : '');

            if (!file || isTooLarge) {
                return;
            }

            avatarPreview?.classList.remove('hidden');
            avatarPlaceholder?.classList.add('hidden');
            avatarPreview.src = URL.createObjectURL(file);
        });
    </script>
@endsection
