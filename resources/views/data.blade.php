
@include('partials.header')

<body class="font-sans nb-grain antialiased bg-darkmode text-grey min-h-screen overflow-x-hidden relative z-[1]">
    @include('partials.navigation')

    <main>
        {{-- No padding on main: hero mesh must sit flush under nav (same as welcome) --}}
        <section class="relative py-20 md:py-28 overflow-hidden">
            <div class="absolute inset-0 bg-nb-mesh opacity-[0.85]" aria-hidden="true"></div>
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                <div class="nb-aurora-blob absolute w-[min(85vw,38rem)] h-[min(85vw,38rem)] -top-28 -right-12 bg-secondary/25 animate-nb-gradient"></div>
                <div class="nb-aurora-blob absolute w-[min(95vw,44rem)] h-[min(95vw,44rem)] -bottom-36 -left-20 bg-primary/20 animate-nb-gradient" style="animation-delay: -5s"></div>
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
                            Data workspace
                        </p>
                        <h1 class="font-display text-36 md:text-44 font-semibold leading-tight mb-4">
                            Bulk bundles, validated before you pay.
                        </h1>
                        <p class="text-muted text-base md:text-lg max-w-xl mx-auto lg:mx-0 mb-6 leading-relaxed">
                            Upload your CSV — we import server-side for heavy files, then let you validate codes against this catalogue.
                        </p>
                        <a href="{{ route('download.data') }}"
                           class="nb-btn-secondary rounded-full px-6 py-3 text-sm uppercase tracking-wide">
                            Download sample CSV
                        </a>
                    </div>

                    <div class="nb-card p-6 md:p-8 text-white">
                        <h2 class="font-display text-22 font-semibold mb-3 text-left">
                            Upload CSV
                        </h2>
                        <p class="text-muted text-sm mb-4 text-left leading-relaxed">
                            Columns <span class="text-grey font-mono text-xs">phone_number</span>, <span class="text-grey font-mono text-xs">code</span> — match the sample. Server-side import for large lists.
                        </p>
                        <form class="space-y-4" id="data-upload-form">
                            <div class="flex flex-col gap-2 items-start">
                                <input id="files" type="file" accept=".csv" required
                                       class="block w-full text-sm text-grey file:mr-4 file:rounded-lg file:border-0 file:bg-primary file:px-3 file:py-2 file:text-xs file:font-semibold file:text-darkmode hover:file:bg-transparent hover:file:text-primary file:transition border border-white/10 rounded-xl bg-darkmode/80 px-3 py-2 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <input type="hidden" value="data" id="type">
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
                <div class="text-center mb-10">
                    <h2 class="font-display text-30 md:text-36 font-semibold mb-4">
                        Network catalogue
                    </h2>
                    <p class="text-muted text-sm max-w-xl mx-auto mb-6">
                        Browse our discounted data bundles by network. Switch tabs to see pricing for each provider.
                    </p>

                    @php
                        $catalogNetworkEnabled = $catalogNetworkEnabled ?? ['mtn' => true, 'airtel' => true, 'glo' => true, 'etisalat' => true];
                        if (! isset($firstCatalogTab)) {
                            $firstCatalogTab = null;
                            foreach (['mtn', 'airtel', 'glo', 'etisalat'] as $tabKey) {
                                if ($catalogNetworkEnabled[$tabKey] ?? false) {
                                    $firstCatalogTab = $tabKey;
                                    break;
                                }
                            }
                        }
                    @endphp

                    @if ($firstCatalogTab === null)
                        <p class="text-muted text-sm text-center max-w-lg mx-auto">
                            No networks are enabled for the catalogue. Set <span class="font-mono text-xs text-grey">PLAN_CATALOG_NETWORKS</span> in your environment.
                        </p>
                    @else
                    <div class="flex flex-wrap items-center justify-center gap-3 text-sm">
                        @if ($catalogNetworkEnabled['mtn'] ?? true)
                        <button type="button"
                                class="provider-tab inline-flex items-center gap-2 rounded-full px-4 py-2 border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $firstCatalogTab === 'mtn' ? 'bg-primary text-darkmode border-primary shadow-cause-shadow focus-visible:ring-offset-2 focus-visible:ring-offset-darkmode focus-visible:ring-primary' : 'bg-white/5 text-muted border-white/10 hover:border-secondary/50 hover:text-secondary' }}"
                                data-provider-tab="mtn">
                            <img src="/images/MTN-logo.jpg" alt="MTN" class="h-6 w-6 rounded-full object-cover">
                            <span class="font-semibold">MTN</span>
                        </button>
                        @endif
                        @if ($catalogNetworkEnabled['airtel'] ?? true)
                        <button type="button"
                                class="provider-tab inline-flex items-center gap-2 rounded-full px-4 py-2 border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $firstCatalogTab === 'airtel' ? 'bg-primary text-darkmode border-primary shadow-cause-shadow focus-visible:ring-offset-2 focus-visible:ring-offset-darkmode focus-visible:ring-primary' : 'bg-white/5 text-muted border-white/10 hover:border-secondary/50 hover:text-secondary' }}"
                                data-provider-tab="airtel">
                            <img src="/images/airtel-logo.jpg" alt="Airtel" class="h-6 w-6 rounded-full object-cover">
                            <span class="font-semibold">Airtel</span>
                        </button>
                        @endif
                        @if ($catalogNetworkEnabled['glo'] ?? true)
                        <button type="button"
                                class="provider-tab inline-flex items-center gap-2 rounded-full px-4 py-2 border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $firstCatalogTab === 'glo' ? 'bg-primary text-darkmode border-primary shadow-cause-shadow focus-visible:ring-offset-2 focus-visible:ring-offset-darkmode focus-visible:ring-primary' : 'bg-white/5 text-muted border-white/10 hover:border-secondary/50 hover:text-secondary' }}"
                                data-provider-tab="glo">
                            <img src="/images/glo-logo.jpg" alt="Glo" class="h-6 w-6 rounded-full object-cover">
                            <span class="font-semibold">Glo</span>
                        </button>
                        @endif
                        @if ($catalogNetworkEnabled['etisalat'] ?? true)
                        <button type="button"
                                class="provider-tab inline-flex items-center gap-2 rounded-full px-4 py-2 border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $firstCatalogTab === 'etisalat' ? 'bg-primary text-darkmode border-primary shadow-cause-shadow focus-visible:ring-offset-2 focus-visible:ring-offset-darkmode focus-visible:ring-primary' : 'bg-white/5 text-muted border-white/10 hover:border-secondary/50 hover:text-secondary' }}"
                                data-provider-tab="etisalat">
                            <img src="/images/9mobile-logo.jpg" alt="9Mobile" class="h-6 w-6 rounded-full object-cover">
                            <span class="font-semibold">9Mobile</span>
                        </button>
                        @endif
                    </div>
                    @endif
                </div>

                @if ($firstCatalogTab !== null)
                {{-- MTN tab --}}
                @if ($catalogNetworkEnabled['mtn'] ?? true)
                <div class="provider-panel nb-card p-6 md:p-8 {{ $firstCatalogTab === 'mtn' ? '' : 'hidden' }}" data-provider-panel="mtn">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm text-white border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-muted border-b border-dark_border/60">
                                    <th class="pb-2 font-semibold"></th>
                                    <th class="pb-2 font-semibold">Product / Service</th>
                                    <th class="pb-2 font-semibold">Code</th>
                                    <th class="pb-2 font-semibold">Amount</th>
                                    <th class="pb-2 font-semibold">Regular Discount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mtn as $value)
                                    <tr class="align-middle hover:bg-white/[0.03] transition-colors">
                                        <td class="py-2">
                                            <img src="/images/MTN-logo.jpg" width="40" height="40" class="rounded-full inline-block" alt="MTN">
                                        </td>
                                        <td class="py-2">{{ $value['name'] }}</td>
                                        <td class="py-2">{{ $value['coded'] }}</td>
                                        <td class="py-2">&#8358;{{ $value['price'] }}</td>
                                        <td class="py-2 text-primary font-semibold">3%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-xs text-muted">
                        <span data-page-info>Showing 1–10 of 0</span>
                        <div class="flex items-center gap-2">
                            <button type="button" class="page-prev px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Prev
                            </button>
                            <button type="button" class="page-next px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Next
                            </button>
                        </div>
                    </div>

                    <p class="mt-6 text-muted text-sm">
                        Fast and reliable bulk data subscription on MTN.
                    </p>
                </div>
                @endif

                {{-- Airtel tab --}}
                @if ($catalogNetworkEnabled['airtel'] ?? true)
                <div class="provider-panel nb-card p-6 md:p-8 {{ $firstCatalogTab === 'airtel' ? '' : 'hidden' }}" data-provider-panel="airtel">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm text-white border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-muted border-b border-dark_border/60">
                                    <th class="pb-2 font-semibold"></th>
                                    <th class="pb-2 font-semibold">Product / Service</th>
                                    <th class="pb-2 font-semibold">Code</th>
                                    <th class="pb-2 font-semibold">Amount</th>
                                    <th class="pb-2 font-semibold">Regular Discount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($airtel as $value)
                                    <tr class="align-middle hover:bg-white/[0.03] transition-colors">
                                        <td class="py-2">
                                            <img src="/images/airtel-logo.jpg" width="40" height="40" class="rounded-full inline-block" alt="Airtel">
                                        </td>
                                        <td class="py-2">{{ $value['name'] }}</td>
                                        <td class="py-2">{{ $value['coded'] }}</td>
                                        <td class="py-2">&#8358;{{ $value['price'] }}</td>
                                        <td class="py-2 text-primary font-semibold">3%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-xs text-muted">
                        <span data-page-info>Showing 1–10 of 0</span>
                        <div class="flex items-center gap-2">
                            <button type="button" class="page-prev px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Prev
                            </button>
                            <button type="button" class="page-next px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Next
                            </button>
                        </div>
                    </div>

                    <p class="mt-6 text-muted text-sm">
                        Affordable bulk data subscription on Airtel.
                    </p>
                </div>
                @endif

                {{-- Glo tab --}}
                @if ($catalogNetworkEnabled['glo'] ?? true)
                <div class="provider-panel nb-card p-6 md:p-8 {{ $firstCatalogTab === 'glo' ? '' : 'hidden' }}" data-provider-panel="glo">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm text-white border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-muted border-b border-dark_border/60">
                                    <th class="pb-2 font-semibold"></th>
                                    <th class="pb-2 font-semibold">Product / Service</th>
                                    <th class="pb-2 font-semibold">Code</th>
                                    <th class="pb-2 font-semibold">Amount</th>
                                    <th class="pb-2 font-semibold">Regular Discount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($glo as $value)
                                    <tr class="align-middle hover:bg-white/[0.03] transition-colors">
                                        <td class="py-2">
                                            <img src="/images/glo-logo.jpg" width="40" height="40" class="rounded-full inline-block" alt="Glo">
                                        </td>
                                        <td class="py-2">{{ $value['name'] }}</td>
                                        <td class="py-2">{{ $value['coded'] }}</td>
                                        <td class="py-2">&#8358;{{ $value['price'] }}</td>
                                        <td class="py-2 text-primary font-semibold">3%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-xs text-muted">
                        <span data-page-info>Showing 1–10 of 0</span>
                        <div class="flex items-center gap-2">
                            <button type="button" class="page-prev px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Prev
                            </button>
                            <button type="button" class="page-next px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Next
                            </button>
                        </div>
                    </div>

                    <p class="mt-6 text-muted text-sm">
                        Competitive bulk data plans on Glo.
                    </p>
                </div>
                @endif

                {{-- 9Mobile tab --}}
                @if ($catalogNetworkEnabled['etisalat'] ?? true)
                <div class="provider-panel nb-card p-6 md:p-8 {{ $firstCatalogTab === 'etisalat' ? '' : 'hidden' }}" data-provider-panel="etisalat">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm text-white border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-muted border-b border-dark_border/60">
                                    <th class="pb-2 font-semibold"></th>
                                    <th class="pb-2 font-semibold">Product / Service</th>
                                    <th class="pb-2 font-semibold">Code</th>
                                    <th class="pb-2 font-semibold">Amount</th>
                                    <th class="pb-2 font-semibold">Regular Discount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($etisalat as $value)
                                    <tr class="align-middle hover:bg-white/[0.03] transition-colors">
                                        <td class="py-2">
                                            <img src="/images/9mobile-logo.jpg" width="40" height="40" class="rounded-full inline-block" alt="9Mobile">
                                        </td>
                                        <td class="py-2">{{ $value['name'] }}</td>
                                        <td class="py-2">{{ $value['coded'] }}</td>
                                        <td class="py-2">&#8358;{{ $value['price'] }}</td>
                                        <td class="py-2 text-primary font-semibold">3%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-xs text-muted">
                        <span data-page-info>Showing 1–10 of 0</span>
                        <div class="flex items-center gap-2">
                            <button type="button" class="page-prev px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Prev
                            </button>
                            <button type="button" class="page-next px-3 py-1 rounded-full bg-dark_grey/60 border border-dark_border text-grey disabled:opacity-40">
                                Next
                            </button>
                        </div>
                    </div>

                    <p class="mt-6 text-muted text-sm">
                        Reliable bulk data subscription on 9Mobile.
                    </p>
                </div>
                @endif
                @endif
            </div>
        </section>
    </main>

    @include('modals.csv')
    {{-- Load CSV/upload JS here (not via @stack): standalone views can miss stack output; ensures main.js is always requested --}}
    @include('partials.scripts-csv')
    <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tabButtons = document.querySelectorAll('.provider-tab');
                const panels = document.querySelectorAll('.provider-panel');
                const pageSize = 10;
                const panelRenderers = {};

                // Setup simple client-side pagination for each provider panel
                panels.forEach((panel) => {
                    const providerKey = panel.getAttribute('data-provider-panel');
                    const rows = Array.from(panel.querySelectorAll('tbody tr'));
                    const info = panel.querySelector('[data-page-info]');
                    const prevBtn = panel.querySelector('.page-prev');
                    const nextBtn = panel.querySelector('.page-next');

                    const total = rows.length;
                    const totalPages = Math.max(1, Math.ceil(total / pageSize));
                    let currentPage = 1;

                    function renderPage(page) {
                        if (!total) {
                            if (info) info.textContent = 'No records';
                            if (prevBtn) prevBtn.disabled = true;
                            if (nextBtn) nextBtn.disabled = true;
                            return;
                        }

                        const safePage = Math.min(Math.max(page, 1), totalPages);
                        const start = (safePage - 1) * pageSize;
                        const end = start + pageSize;

                        rows.forEach((row, idx) => {
                            if (idx >= start && idx < end) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        });

                        if (info) {
                            const from = start + 1;
                            const to = Math.min(end, total);
                            info.textContent = `Showing ${from}–${to} of ${total}`;
                        }

                        if (prevBtn) prevBtn.disabled = safePage <= 1;
                        if (nextBtn) nextBtn.disabled = safePage >= totalPages;

                        currentPage = safePage;
                    }

                    if (prevBtn) {
                        prevBtn.addEventListener('click', function () {
                            renderPage(currentPage - 1);
                        });
                    }

                    if (nextBtn) {
                        nextBtn.addEventListener('click', function () {
                            renderPage(currentPage + 1);
                        });
                    }

                    // Initialize first page for each panel
                    renderPage(1);
                    if (providerKey) {
                        panelRenderers[providerKey] = renderPage;
                    }
                });

                tabButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        const target = button.getAttribute('data-provider-tab');

                        tabButtons.forEach((btn) => {
                            btn.classList.remove('bg-primary', 'text-darkmode', 'border-primary', 'shadow-cause-shadow');
                            btn.classList.add('bg-white/5', 'text-muted', 'border-white/10');
                        });

                        button.classList.remove('bg-white/5', 'text-muted', 'border-white/10');
                        button.classList.add('bg-primary', 'text-darkmode', 'border-primary', 'shadow-cause-shadow');

                        panels.forEach((panel) => {
                            if (panel.getAttribute('data-provider-panel') === target) {
                                panel.classList.remove('hidden');
                            } else {
                                panel.classList.add('hidden');
                            }
                        });

                        // Reset visible panel to its first page when switching tabs
                        if (panelRenderers[target]) {
                            panelRenderers[target](1);
                        }
                    });
                });
            });
        </script>
    @include('partials.footer')
 