@include('partials.header')

<body class="font-sans nb-grain antialiased bg-darkmode text-grey min-h-screen overflow-x-hidden relative z-[1]">
    @include('partials.navigation')

    <main>
        {{-- No padding on main: hero mesh must sit flush under nav (same as welcome) --}}
        <section class="relative py-20 md:py-28 overflow-hidden">
            <div class="absolute inset-0 bg-nb-mesh opacity-[0.85]" aria-hidden="true"></div>
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                <div class="nb-aurora-blob absolute w-[min(85vw,38rem)] h-[min(85vw,38rem)] -top-28 -right-12 bg-primary/25 animate-nb-gradient"></div>
                <div class="nb-aurora-blob absolute w-[min(95vw,44rem)] h-[min(95vw,44rem)] -bottom-36 -left-20 bg-secondary/15 animate-nb-gradient" style="animation-delay: -6s"></div>
            </div>
            <div class="relative z-10 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
                @if (session('message'))
                    <div class="mb-6">
                        <div class="rounded-xl bg-success/15 border border-success/40 text-grey px-4 py-3 text-center text-sm">
                            {{ session('message') }}
                        </div>
                    </div>
                @endif

                <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                    <div class="text-center lg:text-left text-white">
                        <p class="nb-section-label mb-3">
                            Airtime workspace
                        </p>
                        <h1 class="font-display text-36 md:text-44 font-semibold leading-tight mb-4">
                            Top-ups at scale — one CSV, every network.
                        </h1>
                        <p class="text-muted text-base md:text-lg max-w-xl mx-auto lg:mx-0 mb-6 leading-relaxed">
                            Server-side import keeps large recipient lists reliable. Preview rows, then settle through checkout when you are ready.
                        </p>
                        <a href="{{ route('download.airtime') }}"
                           class="nb-btn-secondary rounded-full px-6 py-3 text-sm uppercase tracking-wide">
                            Download sample CSV
                        </a>
                    </div>

                    <div class="nb-card p-6 md:p-8 text-white">
                        <h2 class="font-display text-22 font-semibold mb-3 text-left">
                            Upload CSV
                        </h2>
                        <p class="text-muted text-sm mb-4 text-left leading-relaxed">
                            Columns <span class="text-grey font-mono text-xs">phone_number</span>, <span class="text-grey font-mono text-xs">service</span> or <span class="text-grey font-mono text-xs">network</span>, <span class="text-grey font-mono text-xs">amount</span> — match the sample.
                        </p>
                        <form class="space-y-4" id="airtime-upload-form">
                            <div class="flex flex-col gap-2 items-start">
                                <input id="files" type="file" accept=".csv" required
                                       class="block w-full text-sm text-grey file:mr-4 file:rounded-lg file:border-0 file:bg-primary file:px-3 file:py-2 file:text-xs file:font-semibold file:text-darkmode hover:file:bg-transparent hover:file:text-primary file:transition border border-white/10 rounded-xl bg-darkmode/80 px-3 py-2 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <input type="hidden" value="airtime" id="type">
                            </div>
                            <button id="submit-file" type="submit"
                                    class="w-full nb-btn-primary rounded-xl py-3">
                                Preview file
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 md:py-20 border-t border-white/5 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-surface/30 pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
                <div class="text-center mb-12">
                    <h2 class="font-display text-30 md:text-36 font-semibold mb-3">
                        Network coverage
                    </h2>
                    <p class="text-muted text-base max-w-md mx-auto leading-relaxed">
                        3% discount across MTN, Airtel, Glo, and 9Mobile. &#8358;50 minimum · &#8358;5,000 maximum per line.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
                    <div class="group nb-card p-6 hover:border-primary/30">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/5 ring-1 ring-white/10">
                                <img src="/images/MTN-logo.jpg" width="40" height="40" class="rounded-full object-cover" alt="MTN">
                            </div>
                            <span class="text-lg font-semibold text-white font-display">MTN</span>
                        </div>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Instant fulfilment on bulk airtime.
                        </p>
                        <div class="inline-flex items-center gap-2 rounded-lg bg-primary/15 px-3 py-1.5 text-sm font-semibold text-primary border border-primary/25">
                            <span>3%</span>
                            <span>off</span>
                        </div>
                    </div>

                    <div class="group nb-card p-6 hover:border-secondary/30">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/5 ring-1 ring-white/10">
                                <img src="/images/airtel-logo.jpg" width="40" height="40" class="rounded-full object-cover" alt="Airtel">
                            </div>
                            <span class="text-lg font-semibold text-white font-display">Airtel</span>
                        </div>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Instant fulfilment on bulk airtime.
                        </p>
                        <div class="inline-flex items-center gap-2 rounded-lg bg-secondary/15 px-3 py-1.5 text-sm font-semibold text-secondary border border-secondary/25">
                            <span>3%</span>
                            <span>off</span>
                        </div>
                    </div>

                    <div class="group nb-card p-6 hover:border-primary/30">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/5 ring-1 ring-white/10">
                                <img src="/images/glo-logo.jpg" width="40" height="40" class="rounded-full object-cover" alt="Glo">
                            </div>
                            <span class="text-lg font-semibold text-white font-display">Glo</span>
                        </div>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Instant fulfilment on bulk airtime.
                        </p>
                        <div class="inline-flex items-center gap-2 rounded-lg bg-primary/15 px-3 py-1.5 text-sm font-semibold text-primary border border-primary/25">
                            <span>3%</span>
                            <span>off</span>
                        </div>
                    </div>

                    <div class="group nb-card p-6 hover:border-secondary/30">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/5 ring-1 ring-white/10">
                                <img src="/images/9mobile-logo.jpg" width="40" height="40" class="rounded-full object-cover" alt="9Mobile">
                            </div>
                            <span class="text-lg font-semibold text-white font-display">9Mobile</span>
                        </div>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Instant fulfilment on bulk airtime.
                        </p>
                        <div class="inline-flex items-center gap-2 rounded-lg bg-secondary/15 px-3 py-1.5 text-sm font-semibold text-secondary border border-secondary/25">
                            <span>3%</span>
                            <span>off</span>
                        </div>
                    </div>
                </div>

                <p class="mt-8 text-center text-muted text-sm">
                    Same rails as data — consistent reporting and settlement.
                </p>
            </div>
        </section>
    </main>

    @include('modals.csv')
    @include('partials.scripts-csv')
    @include('partials.footer')
