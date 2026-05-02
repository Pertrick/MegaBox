{{-- File content preview modal --}}
<div id="exampleModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="exampleModalLongTitle" tabindex="-1" data-keyboard="false" data-backdrop="static">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" data-dismiss="backdrop"></div>
    <div class="relative w-full max-w-7xl h-[90vh] flex flex-col rounded-2xl border border-white/10 bg-surface-elevated shadow-2xl overflow-hidden ring-1 ring-white/[0.04]">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h5 class="text-lg font-semibold text-white flex flex-wrap items-baseline gap-x-2 gap-y-1 font-display" id="exampleModalLongTitle">
                <span>File content</span>
                <span id="csvPreviewRowCount" class="text-sm font-normal text-muted tabular-nums font-sans" aria-live="polite"></span>
            </h5>
            <button type="button" class="p-2 rounded-lg text-muted hover:text-white hover:bg-white/10 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-dismiss="modal" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 overflow-auto px-6 py-4 flex flex-col min-h-0">
            <div class="table-responsive table-modal overflow-x-auto text-grey text-sm flex-1 min-h-0"></div>
            <div id="bulk-preview-pagination" class="hidden shrink-0 mt-4 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3">
                <button type="button" id="bulk-preview-prev" disabled
                        class="px-4 py-2 rounded-xl border border-white/10 text-sm font-medium text-muted hover:text-white hover:bg-white/5 transition disabled:opacity-40 disabled:pointer-events-none focus-visible:ring-2 focus-visible:ring-primary">
                    Previous
                </button>
                <span id="bulk-preview-page-label" class="text-sm text-muted text-center flex-1 min-w-[12rem]"></span>
                <button type="button" id="bulk-preview-next" disabled
                        class="px-4 py-2 rounded-xl border border-white/10 text-sm font-medium text-muted hover:text-white hover:bg-white/5 transition disabled:opacity-40 disabled:pointer-events-none focus-visible:ring-2 focus-visible:ring-primary">
                    Next
                </button>
            </div>
        </div>
        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-white/10">
            <button type="button" class="px-4 py-2 rounded-xl border border-white/10 text-muted hover:text-white hover:bg-white/5 transition" data-dismiss="modal">Cancel</button>
            <button type="button" id="collect-user-email" class="nb-btn-primary rounded-xl px-5">Confirm</button>
        </div>
    </div>
</div>

{{-- Payment modal: existing wallet (email + PIN) or new user (email only). name="planetf_account" kept for main.js --}}
<div id="paymentModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4" role="dialog" aria-modal="true" tabindex="-1" data-keyboard="false" data-backdrop="static">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" data-dismiss="backdrop"></div>
    <div class="relative w-full max-w-md rounded-2xl border border-white/10 bg-surface-elevated shadow-2xl px-6 py-8 ring-1 ring-white/[0.04]">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-white font-display">Proceed to payment</h2>
            <button type="button" class="p-2 rounded-lg text-muted hover:text-white hover:bg-white/10 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-dismiss="modal" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <p class="text-sm text-muted mb-3">Already have a {{ config('app.name') }} wallet?</p>
        <div class="flex gap-2 mb-6" role="radiogroup" aria-label="Existing wallet">
            <label class="flex-1 cursor-pointer account-choice-label">
                <input type="radio" name="planetf_account" value="yes" class="sr-only" id="account-yes" autocomplete="off">
                <span class="account-choice-card block rounded-xl border border-white/10 bg-darkmode/50 py-3 text-center text-sm text-grey transition hover:border-primary/40 hover:bg-primary/5 hover:text-white">
                    Yes
                </span>
            </label>
            <label class="flex-1 cursor-pointer account-choice-label">
                <input type="radio" name="planetf_account" value="no" class="sr-only" id="account-no" checked autocomplete="off">
                <span class="account-choice-card block rounded-xl border border-white/10 bg-darkmode/50 py-3 text-center text-sm text-grey transition hover:border-primary/40 hover:bg-primary/5 hover:text-white">
                    No
                </span>
            </label>
        </div>

        <div id="payment-forms-wrap" class="min-h-[8rem]">
            <div id="payment-form-existing" class="hidden space-y-4" aria-hidden="true">
                <div>
                    <label for="email-existing" class="block text-sm text-muted mb-2">Email</label>
                    <input type="email" id="email-existing" autocomplete="email" placeholder="Email"
                           class="nb-input-dark rounded-xl px-4 py-3">
                </div>
                <div>
                    <label for="pin" class="block text-sm text-muted mb-2">PIN</label>
                    <input type="password" id="pin" autocomplete="off" inputmode="numeric" maxlength="10" placeholder="PIN"
                           class="nb-input-dark rounded-xl px-4 py-3">
                </div>
            </div>

            <div id="payment-form-new" class="space-y-4" aria-hidden="false">
                <div>
                    <label for="email" class="block text-sm text-muted mb-2">Email</label>
                    <input type="email" id="email" required autocomplete="email" placeholder="Email"
                           class="nb-input-dark rounded-xl px-4 py-3">
                </div>
            </div>
        </div>

        <button type="button" id="proceed-to-pay" class="mt-6 w-full py-3 rounded-xl nb-btn-primary disabled:opacity-60 disabled:cursor-not-allowed">
            Make payment
        </button>
    </div>
</div>

{{-- Update table modal (data flow) --}}
<div id="updateTableModal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4" role="dialog" aria-modal="true" tabindex="-1" data-keyboard="false" data-backdrop="static">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" data-dismiss="backdrop"></div>
    <div class="relative w-full max-w-7xl h-[90vh] flex flex-col rounded-2xl border border-white/10 bg-surface-elevated shadow-2xl overflow-hidden ring-1 ring-white/[0.04]">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h5 class="text-lg font-semibold text-white flex flex-wrap items-baseline gap-x-2 gap-y-1 font-display">
                <span>File content</span>
                <span id="updateTableRowCount" class="text-sm font-normal text-muted tabular-nums font-sans" aria-live="polite"></span>
            </h5>
            <button type="button" class="p-2 rounded-lg text-muted hover:text-white hover:bg-white/10 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-dismiss="modal" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 overflow-auto px-6 py-4">
            <div class="table-responsive update-table-modal overflow-x-auto text-grey text-sm"></div>
        </div>
        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-white/10">
            <button type="button" class="px-4 py-2 rounded-xl border border-white/10 text-muted hover:text-white hover:bg-white/5 transition" data-dismiss="modal">Cancel</button>
            <button type="button" id="accept" class="nb-btn-primary rounded-xl px-5">Accept</button>
        </div>
    </div>
</div>
