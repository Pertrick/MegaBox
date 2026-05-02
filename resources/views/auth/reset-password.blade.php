<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-11 w-11" width="44" height="44">
                <span class="font-display text-lg font-semibold text-white">{{ config('app.name') }}</span>
            </a>
        </x-slot>

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.update') }}" class="text-left text-grey space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-sm font-medium text-muted mb-2">{{ __('Email') }}</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email', $request->email) }}"
                       required
                       autofocus
                       autocomplete="username"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base w-full">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-muted mb-2">{{ __('Password') }}</label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base w-full">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-muted mb-2">{{ __('Confirm Password') }}</label>
                <input id="password_confirmation"
                       type="password"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base w-full">
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full nb-btn-primary rounded-xl py-3 text-base font-semibold">
                    {{ __('Reset Password') }}
                </button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
