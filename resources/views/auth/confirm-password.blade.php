<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-11 w-11" width="44" height="44">
                <span class="font-display text-lg font-semibold text-white">{{ config('app.name') }}</span>
            </a>
        </x-slot>

        <div class="mb-4 text-sm text-muted leading-relaxed text-left">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.confirm') }}" class="text-left text-grey">
            @csrf

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-muted mb-2">{{ __('Password') }}</label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base w-full">
            </div>

            <button type="submit" class="w-full nb-btn-primary rounded-xl py-3 text-base font-semibold">
                {{ __('Confirm') }}
            </button>
        </form>
    </x-auth-card>
</x-guest-layout>
