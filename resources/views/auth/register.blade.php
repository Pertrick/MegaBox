<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-11 w-11">
                <span class="font-display text-lg font-semibold text-white">{{ config('app.name') }}</span>
            </a>
        </x-slot>

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('register') }}" class="text-left text-grey">
            @csrf

            <div class="mb-5">
                <label for="name" class="sr-only">{{ __('Name') }}</label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       placeholder="{{ __('Name') }}"
                       required
                       autofocus
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted">
            </div>

            <div class="mb-5">
                <label for="email" class="sr-only">{{ __('Email') }}</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="{{ __('Email') }}"
                       required
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted">
            </div>

            <div class="mb-5">
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input type="password"
                       name="password"
                       id="password"
                       placeholder="{{ __('Password') }}"
                       required
                       autocomplete="new-password"
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted">
            </div>

            <div class="mb-5">
                <label for="password_confirmation" class="sr-only">{{ __('Confirm Password') }}</label>
                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       placeholder="{{ __('Confirm Password') }}"
                       required
                       class="nb-input-dark rounded-xl px-4 py-3 text-base placeholder:text-muted">
            </div>

            <div class="mb-8">
                <button type="submit"
                        class="w-full nb-btn-primary rounded-xl py-3 text-base font-semibold">
                    {{ __('Sign Up') }}
                </button>
            </div>
        </form>

        <p class="text-muted text-xs mb-6 leading-relaxed">
            {{ __('By creating an account you agree to our') }}
            <a href="#" class="text-primary hover:underline">{{ __('Privacy') }}</a>
            {{ __('and') }}
            <a href="#" class="text-primary hover:underline">{{ __('Terms') }}</a>.
        </p>

        <p class="text-muted text-sm">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">{{ __('Sign In') }}</a>
        </p>
    </x-auth-card>
</x-guest-layout>
