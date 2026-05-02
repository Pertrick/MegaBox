<footer class="border-t border-white/5 bg-darkmode relative overflow-hidden">
    <div class="pointer-events-none absolute inset-0 bg-nb-footer opacity-80" aria-hidden="true"></div>
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-12 relative z-10">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <h3 class="text-xs font-semibold text-grey tracking-[0.15em] uppercase mb-4">
                    Contact
                </h3>
                <p class="text-section text-sm mb-3 leading-relaxed">
                    <a class="text-grey hover:text-primary transition" href="https://wa.me/2348031230068" target="_blank" rel="noopener noreferrer">
                        +234 803 123 0068
                    </a><br>
                    <a class="text-grey hover:text-primary transition" href="mailto:support@northbeam.ng">
                        support@5starcompany.com.ng
                    </a>
                </p>
                <div class="flex items-center gap-3">
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"
                       class="h-9 w-9 inline-flex items-center justify-center rounded-full bg-white/5 text-muted hover:text-primary hover:bg-white/10 transition"
                       aria-label="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://x.com/" target="_blank" rel="noopener noreferrer"
                       class="h-9 w-9 inline-flex items-center justify-center rounded-full bg-white/5 text-muted hover:text-primary hover:bg-white/10 transition"
                       aria-label="X">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer"
                       class="h-9 w-9 inline-flex items-center justify-center rounded-full bg-white/5 text-muted hover:text-primary hover:bg-white/10 transition"
                       aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-semibold text-grey tracking-[0.15em] uppercase mb-4">
                    Services
                </h3>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('airtime') }}" class="text-section hover:text-primary transition">
                            Airtime
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('data') }}" class="text-section hover:text-primary transition">
                            Data
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('how-to-use') }}" class="text-section hover:text-primary transition">
                            How to use
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold text-grey tracking-[0.15em] uppercase mb-4">
                    Updates
                </h3>
                <form action="#" class="space-y-3" onsubmit="return false;">
                    <input type="email"
                           class="nb-input-dark"
                           placeholder="Work email"
                           autocomplete="email">
                    <button type="button"
                            class="nb-btn-primary w-full sm:w-auto rounded-full px-6">
                        Subscribe
                    </button>
                </form>
                <p class="text-section text-xs mt-3">
                    Product news and pricing — no spam.
                </p>
            </div>
        </div>

        <div class="mt-10 border-t border-white/5 pt-6 text-center text-xs text-section">
            <p>
                &copy; <script>document.write(new Date().getFullYear());</script>
                {{ config('app.name') }}. All rights reserved.
                <span class="mx-2 opacity-40">·</span>
                <a href="{{ url('/') }}" class="text-muted hover:text-primary transition">{{ __('Home') }}</a>
            </p>
        </div>
    </div>
</footer>

@stack('scripts')
