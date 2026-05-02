@include('partials.header')

<body class="font-sans nb-grain antialiased bg-darkmode text-grey min-h-screen overflow-x-hidden relative z-[1]">
    @include('partials.navigation')

    <main class="welcome-page">
        @if (session('message'))
            <div class="max-w-screen-xl mx-auto px-4 py-4 relative z-10">
                <div class="rounded-xl bg-success/15 border border-success/40 text-grey px-4 py-3 text-center text-sm">
                    {{ session('message') }}
                </div>
            </div>
        @endif

        <section class="relative py-20 md:py-28 overflow-hidden">
            <div class="absolute inset-0 bg-nb-mesh opacity-[0.85]" aria-hidden="true"></div>
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                <div class="nb-aurora-blob absolute w-[min(90vw,42rem)] h-[min(90vw,42rem)] -top-32 -right-16 bg-primary/30 animate-nb-gradient"></div>
                <div class="nb-aurora-blob absolute w-[min(100vw,48rem)] h-[min(100vw,48rem)] -bottom-40 -left-24 bg-secondary/25 animate-nb-gradient" style="animation-delay: -6s"></div>
            </div>

            <div class="relative z-10 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap gap-2 justify-center lg:justify-start mb-8 welcome-reveal welcome-reveal-d1">
                    <span class="welcome-chip inline-flex items-center rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-xs font-medium text-muted">CSV bulk</span>
                    <span class="welcome-chip inline-flex items-center rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-xs font-medium text-muted">Korapay checkout</span>
                    <span class="welcome-chip inline-flex items-center rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-xs font-medium text-muted">Signed status URLs</span>
                </div>

                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    <div class="text-center lg:text-left order-1 lg:order-1">
                        <p class="nb-section-label mb-4 welcome-reveal welcome-reveal-d2">
                            Bulk telecom fulfilment
                        </p>
                        <h1 class="font-display text-40 md:text-54 font-semibold text-white leading-[1.08] mb-6 welcome-reveal welcome-reveal-d3">
                            Airtime and data at the speed of your ledger.
                        </h1>
                        <p class="text-muted text-lg max-w-xl mx-auto lg:mx-0 mb-10 leading-relaxed welcome-reveal welcome-reveal-d4">
                            Upload once. We route every row through validated networks with pricing you can trace — built for resellers, finance teams, and anyone moving serious volume.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start welcome-reveal welcome-reveal-d5">
                            <a href="{{ route('data') }}" class="nb-btn-secondary welcome-btn rounded-full px-8 py-3 text-base">
                                Explore data bundles
                            </a>
                            <a href="{{ route('airtime') }}" class="nb-btn-ghost welcome-btn rounded-full px-8 py-3 text-base border-white/15">
                                Bulk airtime
                            </a>
                        </div>
                    </div>
                    <div class="order-2 lg:order-2 flex justify-center welcome-reveal welcome-reveal-d6">
                        <div class="relative w-full max-w-lg welcome-hero-visual group">
                            <div class="absolute -inset-4 rounded-3xl bg-gradient-to-br from-primary/20 via-transparent to-secondary/15 blur-2xl opacity-70 transition-opacity duration-500 group-hover:opacity-90 pointer-events-none" aria-hidden="true"></div>
                            <img src="{{ asset('images/home-banner.jpg') }}"
                                 alt="Connectivity and mobile data — bulk airtime and data for teams"
                                 class="relative w-full rounded-2xl border border-white/10 shadow-cause-shadow object-cover aspect-[4/3]"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 md:py-24 border-t border-white/5 relative overflow-hidden welcome-section-enter welcome-section-enter--a">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-surface/40 pointer-events-none" aria-hidden="true"></div>
            <div class="relative z-10 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-14">
                    <h2 class="font-display text-30 md:text-36 font-semibold text-white mb-4">
                        Two rails. One pipeline.
                    </h2>
                    <p class="text-muted text-base max-w-2xl mx-auto leading-relaxed">
                        Pick airtime or data — same upload flow, same settlement story. Network tabs and bundle codes stay visible before you commit.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-6 lg:gap-8 max-w-4xl mx-auto">
                    <article class="nb-card welcome-card-interactive group p-8 lg:p-10 flex flex-col">
                        <div class="welcome-icon-ring inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-primary/15 text-primary mb-6 ring-1 ring-primary/20">
                            <svg class="h-7 w-7 transition-transform duration-300 ease-out group-hover:rotate-[-8deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-22 font-semibold text-white mb-3">Airtime</h3>
                        <p class="text-muted text-sm mb-6 flex-1 leading-relaxed">
                            Route top-ups across MTN, Airtel, Glo, and 9mobile with predictable discounts on volume.
                        </p>
                        <p class="text-primary text-sm font-semibold mb-8">From &#8358;50 per line</p>
                        <a href="{{ route('airtime') }}" class="nb-btn-primary welcome-btn rounded-full w-full sm:w-auto self-start">
                            Configure airtime
                        </a>
                    </article>

                    <article class="nb-card welcome-card-interactive group p-8 lg:p-10 flex flex-col">
                        <div class="welcome-icon-ring inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary/15 text-secondary mb-6 ring-1 ring-secondary/25">
                            <svg class="h-7 w-7 transition-transform duration-300 ease-out group-hover:rotate-[8deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-22 font-semibold text-white mb-3">Data</h3>
                        <p class="text-muted text-sm mb-6 flex-1 leading-relaxed">
                            Tabbed catalogue per network. Validate rows against live bundle codes before you pay.
                        </p>
                        <p class="text-secondary text-sm font-semibold mb-8">From 100&nbsp;MB bundles</p>
                        <a href="{{ route('data') }}" class="nb-btn-secondary welcome-btn rounded-full w-full sm:w-auto self-start">
                            Open data workspace
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <section class="py-20 md:py-24 border-t border-white/5 relative welcome-section-enter welcome-section-enter--b">
            <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-50" aria-hidden="true">
                <div class="nb-aurora-blob absolute w-[36rem] h-[36rem] -bottom-32 -left-20 bg-tealGreen/40"></div>
            </div>

            <div class="relative z-10 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-2 items-start">
                    <div>
                        <p class="nb-section-label mb-3">
                            Why teams choose {{ config('app.name') }}
                        </p>
                        <h2 class="font-display text-30 md:text-36 font-semibold text-white mb-5 leading-tight">
                            Throughput you can measure. Support you can reach.
                        </h2>
                        <p class="text-muted text-sm md:text-base mb-8 leading-relaxed">
                            We optimise for queue depth and settlement clarity — whether you are topping up a sales fleet or fuelling a reseller storefront.
                        </p>
                        <ul class="space-y-2 text-sm text-grey">
                            <li class="welcome-list-item flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary/15 text-primary text-xs ring-1 ring-primary/25 transition-transform duration-300 hover:scale-110">✓</span>
                                <span>Automated fulfilment paths — fewer stuck rows, faster reconciliation.</span>
                            </li>
                            <li class="welcome-list-item flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-secondary/15 text-secondary text-xs ring-1 ring-secondary/25 transition-transform duration-300 hover:scale-110">✓</span>
                                <span>Bulk pricing surfaced before checkout — margins stay predictable.</span>
                            </li>
                            <li class="welcome-list-item flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-warning/15 text-warning text-xs ring-1 ring-warning/25 transition-transform duration-300 hover:scale-110">✓</span>
                                <span>Dashboard sign-in for balances and history as we expand telemetry.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="nb-card welcome-card-interactive p-6">
                            <p class="font-display text-30 font-semibold text-primary mb-1">99.9%</p>
                            <p class="text-grey text-sm mb-2">Target uptime</p>
                            <p class="text-muted text-xs leading-relaxed">
                                Redundant paths for routing — built for peak trading windows.
                            </p>
                        </div>
                        <div class="nb-card welcome-card-interactive p-6">
                            <p class="font-display text-30 font-semibold text-secondary mb-1">Live</p>
                            <p class="text-grey text-sm mb-2">Queue depth</p>
                            <p class="text-muted text-xs leading-relaxed">
                                Processing tuned for burst uploads — preview before you settle.
                            </p>
                        </div>
                        <div class="nb-card welcome-card-interactive p-6 sm:col-span-2">
                            <p class="font-display text-lg font-semibold text-white mb-2">Human escalation</p>
                            <p class="text-muted text-xs mb-5 leading-relaxed">
                                Edge cases happen. Reach us on WhatsApp or email with your reference.
                            </p>
                            <a href="https://wa.me/2348031230068" target="_blank" rel="noopener noreferrer"
                               class="nb-btn-primary welcome-btn rounded-full text-xs px-5 py-2 inline-flex">
                                WhatsApp support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
