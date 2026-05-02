<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-11 w-11">
                <span class="font-display text-lg font-semibold text-white">{{ config('app.name') }}</span>
            </a>
        </x-slot>

        <p class="mb-6 text-sm text-muted leading-relaxed">
            {{ __('Forgot your password? Enter your email and we will send a reset link.') }}
        </p>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.email') }}" class="text-left">
            @csrf

            <div class="mb-6">
                <label for="email" class="sr-only">{{ __('Email') }}</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="{{ __('Email') }}"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted w-full">
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <a href="{{ route('login') }}" class="text-sm text-muted hover:text-primary transition order-2 sm:order-1">
                    {{ __('Back to sign in') }}
                </a>
                <button type="submit" class="nb-btn-primary rounded-xl px-6 py-3 order-1 sm:order-2">
                    {{ __('Send reset link') }}
                </button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
