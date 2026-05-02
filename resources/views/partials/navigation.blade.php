<header x-data="{ open: false }" class="relative z-40">
    <nav class="w-full border-b border-white/5 bg-darkmode/85 backdrop-blur-xl">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-8 lg:px-10 h-[4.25rem] flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-9 w-9 shrink-0" width="36" height="36">
                <span class="font-display text-xl font-semibold text-white tracking-tight">{{ config('app.name') }}</span>
            </a>

            <div class="hidden md:flex items-center gap-1">
                <a href="{{ url('/') }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request()->is('/') ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-muted hover:text-grey' }}">
                    Home
                </a>
                <a href="{{ route('airtime') }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request()->is('airtime*') ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-muted hover:text-grey' }}">
                    Airtime
                </a>
                <a href="{{ route('data') }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request()->is('data*') ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-muted hover:text-grey' }}">
                    Data
                </a>
                <a href="{{ route('how-to-use') }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request()->is('how-to-use') ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-muted hover:text-grey' }}">
                    How to use
                </a>
            </div>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-medium text-muted hover:text-grey transition">
                        Dashboard
                    </a>
                @else
                    @if(config('app.show_auth_nav'))
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-muted hover:text-grey transition">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}"
                           class="nb-btn-primary text-sm px-4 py-2 rounded-full">
                            Sign Up
                        </a>
                    @endif
                @endauth
            </div>

            <div class="md:hidden">
                <button type="button"
                        @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-lg text-grey hover:text-primary hover:bg-white/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>
    <div
        x-cloak
        :class="{'block': open, 'hidden': !open}"
        class="md:hidden hidden bg-darkmode border-b border-white/5">
        <div class="px-4 pt-4 pb-6 space-y-1">
            <a href="{{ url('/') }}"
               @click="open = false"
               class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->is('/') ? 'bg-white/10 text-white' : 'text-grey hover:bg-white/5' }}">
                Home
            </a>
            <a href="{{ route('airtime') }}"
               @click="open = false"
               class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->is('airtime*') ? 'bg-white/10 text-white' : 'text-grey hover:bg-white/5' }}">
                Airtime
            </a>
            <a href="{{ route('data') }}"
               @click="open = false"
               class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->is('data*') ? 'bg-white/10 text-white' : 'text-grey hover:bg-white/5' }}">
                Data
            </a>
            <a href="{{ route('how-to-use') }}"
               @click="open = false"
               class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->is('how-to-use') ? 'bg-white/10 text-white' : 'text-grey hover:bg-white/5' }}">
                How to use
            </a>

            <div class="mt-4 border-t border-white/5 pt-4 space-y-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                       @click="open = false"
                       class="block rounded-lg px-3 py-2 text-base font-medium text-grey hover:bg-white/5">
                        Dashboard
                    </a>
                @else
                    @if(config('app.show_auth_nav'))
                        <a href="{{ route('login') }}"
                           @click="open = false"
                           class="block rounded-lg px-3 py-2 text-base font-medium text-grey hover:bg-white/5">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}"
                           @click="open = false"
                           class="block text-center mt-2 nb-btn-primary rounded-full py-3">
                            Sign Up
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</header>
