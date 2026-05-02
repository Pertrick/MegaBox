@include('partials.header')

<body class="font-sans nb-grain antialiased bg-darkmode text-grey min-h-screen overflow-x-hidden relative z-[1]">
    @include('partials.navigation')

    <main>
        <section class="relative py-16 md:py-24 overflow-hidden">
            <div class="absolute inset-0 bg-nb-mesh opacity-[0.85]" aria-hidden="true"></div>
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                <div class="nb-aurora-blob absolute w-[min(90vw,36rem)] h-[min(90vw,36rem)] -top-24 right-0 bg-primary/20 animate-nb-gradient"></div>
            </div>

            <div class="relative z-10 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 min-w-0">
                <div class="text-center mb-14">
                    <p class="nb-section-label mb-3">
                        Operator guide
                    </p>
                    <h1 class="font-display text-36 md:text-44 font-semibold text-white leading-tight mb-4">
                        How {{ config('app.name') }} works
                    </h1>
                    <p class="text-muted text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                        From CSV upload to Korapay checkout — four steps to move bulk airtime or data without guesswork.
                    </p>
                </div>

                <div class="max-w-3xl mx-auto space-y-6 min-w-0 overflow-x-hidden">
                    <div class="nb-card p-6 md:p-8 text-white min-w-0 break-words">
                        <h2 class="font-display text-22 font-semibold mb-3 flex items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-primary/15 text-primary text-sm font-bold ring-1 ring-primary/25">1</span>
                            Choose your rail
                        </h2>
                        <p class="text-muted text-sm mb-4 break-words leading-relaxed">
                            Open <a href="{{ route('airtime') }}" class="text-primary hover:underline">Airtime</a> for voice credit (&#8358;50 – &#8358;5,000 per recipient) or <a href="{{ route('data') }}" class="text-secondary hover:underline">Data</a> for bundles across MTN, Airtel, Glo, and 9Mobile.
                        </p>
                    </div>

                    <div class="nb-card p-6 md:p-8 text-white min-w-0 break-words">
                        <h2 class="font-display text-22 font-semibold mb-3 flex items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-secondary/15 text-secondary text-sm font-bold ring-1 ring-secondary/25">2</span>
                            Align to the sample file
                        </h2>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Download the sample CSV from the Airtime or Data page. Keep column headers unchanged — that keeps imports deterministic.
                        </p>
                        <ul class="text-sm text-grey space-y-2 mb-4">
                            <li><strong class="text-white">Airtime:</strong> phone numbers and amount per recipient.</li>
                            <li><strong class="text-white">Data:</strong> phone numbers, network, plan or code, and amount.</li>
                        </ul>
                        <p class="text-muted text-xs leading-relaxed">
                            Save as CSV; avoid enormous files if your connection is slow — the server still accepts large uploads.
                        </p>
                    </div>

                    <div class="nb-card p-6 md:p-8 text-white min-w-0 break-words">
                        <h2 class="font-display text-22 font-semibold mb-3 flex items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-primary/15 text-primary text-sm font-bold ring-1 ring-primary/25">3</span>
                            Preview (and validate data rows)
                        </h2>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Choose your file and run <strong class="text-white">Preview File</strong> — we render the grid so you can sanity-check every row.
                        </p>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            <strong class="text-white">Data only:</strong> run <strong class="text-white">Validate</strong> to match bundles to live codes, then adjust the table if needed before paying.
                        </p>
                    </div>

                    <div class="nb-card p-6 md:p-8 text-white min-w-0 break-words">
                        <h2 class="font-display text-22 font-semibold mb-3 flex items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-secondary/15 text-secondary text-sm font-bold ring-1 ring-secondary/25">4</span>
                            Pay and track
                        </h2>
                        <p class="text-muted text-sm mb-4 leading-relaxed">
                            Use <strong class="text-white">Proceed to payment</strong> — Korapay handles the checkout flow. On success, fulfilment continues automatically; signed URLs exist for bulk retries when needed.
                        </p>
                        <p class="text-muted text-xs leading-relaxed">
                            If verification sends you back to the site, follow the link we surface — references appear on your receipt email when configured.
                        </p>
                    </div>

                    <div class="nb-card p-6 md:p-8 text-white min-w-0 break-words">
                        <h2 class="font-display text-22 font-semibold mb-3">Need a human?</h2>
                        <p class="text-muted text-sm mb-5 leading-relaxed">
                            Wrong numbers, stuck payments, or bundle mapping questions — ping us with your reference.
                        </p>
                        <a href="https://wa.me/2348031230068" target="_blank" rel="noopener noreferrer"
                           class="nb-btn-primary rounded-full text-sm px-6 py-2.5">
                            WhatsApp support
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
