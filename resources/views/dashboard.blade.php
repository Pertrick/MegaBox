<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-muted uppercase tracking-[0.2em] mb-1 font-medium">
                    {{ __('Overview') }}
                </p>
                <h2 class="font-display font-semibold text-24 text-grey leading-tight">
                    {{ __('Dashboard') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8 space-y-8">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="nb-card px-6 py-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-16 opacity-[0.15]" aria-hidden="true">
                    <svg viewBox="0 0 100 60" class="w-full h-full text-primary" fill="currentColor"><path d="M0 60 L30 20 L50 45 L70 10 L100 50 V60 Z"/></svg>
                </div>
                <p class="text-xs font-medium text-muted uppercase tracking-wide mb-2">{{ __('Balance') }}</p>
                <p class="font-display text-30 font-semibold text-primary">₦0.00</p>
            </div>
            <div class="nb-card px-6 py-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-16 opacity-[0.15]" aria-hidden="true">
                    <svg viewBox="0 0 100 60" class="w-full h-full text-secondary" fill="currentColor"><path d="M10 50 L25 35 L40 48 L55 25 L75 40 L90 30 V60 H10 Z"/></svg>
                </div>
                <p class="text-xs font-medium text-muted uppercase tracking-wide mb-2">{{ __('Airtime purchases') }}</p>
                <p class="font-display text-30 font-semibold text-grey">0</p>
            </div>
            <div class="nb-card px-6 py-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-16 opacity-[0.15]" aria-hidden="true">
                    <svg viewBox="0 0 100 60" class="w-full h-full text-warning" fill="currentColor"><path d="M0 40 Q25 10 50 35 T100 25 V60 H0 Z"/></svg>
                </div>
                <p class="text-xs font-medium text-muted uppercase tracking-wide mb-2">{{ __('Data purchases') }}</p>
                <p class="font-display text-30 font-semibold text-grey">0</p>
            </div>
        </div>

        <div class="nb-card px-6 py-8">
            <h3 class="font-display text-18 font-semibold text-grey mb-2">
                {{ __('Welcome back') }}
            </h3>
            <p class="text-sm text-section leading-relaxed max-w-2xl">
                {{ __("You're signed in. Usage summaries, ledgers, and recent bulk orders will surface here as we wire telemetry to your account.") }}
            </p>
        </div>
    </div>
</x-app-layout>
