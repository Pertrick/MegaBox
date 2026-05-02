<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-11 w-11">
                <span class="font-display text-lg font-semibold text-white">{{ config('app.name') }}</span>
            </a>
        </x-slot>

        <x-auth-session-status class="mb-4" :status="session('status')" />
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}" class="text-left text-grey">
            @csrf

            <div class="mb-5">
                <label for="email" class="sr-only">{{ __('Email') }}</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="{{ __('Email') }}"
                       required
                       autofocus
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted">
            </div>

            <div class="mb-5">
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input type="password"
                       name="password"
                       id="password"
                       placeholder="{{ __('Password') }}"
                       required
                       autocomplete="current-password"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted">
            </div>

            <div class="mb-6">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me"
                           type="checkbox"
                           name="remember"
                           class="rounded border-white/20 bg-darkmode text-primary focus:ring-primary focus:ring-offset-darkmode">
                    <span class="ml-2 text-sm text-muted">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="mb-8">
                <button type="submit"
                        class="w-full nb-btn-primary rounded-xl py-3 text-base font-semibold">
                    {{ __('Sign In') }}
                </button>
            </div>
        </form>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="mb-6 inline-block text-sm text-muted hover:text-primary transition">
                {{ __('Forgot your password?') }}
            </a>
        @endif

        <p class="text-muted text-sm">
            {{ __('Not a member yet?') }}
            <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">{{ __('Sign Up') }}</a>
        </p>
    </x-auth-card>
</x-guest-layout>
