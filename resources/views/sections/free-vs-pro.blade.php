<!-- Free vs Pro Start -->
<section id="compare" class="py-20 bg-slate-50/80">
    <div class="container">
        <div class="max-w-2xl mx-auto text-center">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Compare</span>
            <h2 class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">
                Free vs Pro
            </h2>
            <p class="text-base font-medium mt-4 text-muted">
                Breadth on Free — every platform. Depth on Pro — unlimited folders, chats, and prompts when you outgrow the limits.
            </p>
        </div>

        <div class="mt-12 max-w-4xl mx-auto overflow-x-auto">
            <table class="w-full text-left border-collapse bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/80">
                        <th class="px-6 py-4 text-sm font-semibold text-muted w-[36%]">Feature</th>
                        <th class="px-6 py-4 text-sm font-semibold text-black">Free</th>
                        <th class="px-6 py-4 text-sm font-semibold text-primary">Pro — {{ \App\Support\PlanPrices::format('monthly') }}/mo · {{ \App\Support\PlanPrices::format('yearly') }}/yr · {{ \App\Support\PlanPrices::format('lifetime') }} one-time</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="border-b border-slate-100">
                        <td class="px-6 py-4 font-medium text-dark">Supported platforms</td>
                        <td class="px-6 py-4 text-muted">ChatGPT, Claude &amp; Gemini</td>
                        <td class="px-6 py-4 text-muted">All Free platforms + priority access to Grok &amp; future models</td>
                    </tr>
                    <tr class="border-b border-slate-100 bg-slate-50/40">
                        <td class="px-6 py-4 font-medium text-dark">Folders &amp; structure</td>
                        <td class="px-6 py-4 text-muted">Up to 3 folders, 1 sub-folder</td>
                        <td class="px-6 py-4 text-muted">Unlimited folders &amp; sub-folders</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="px-6 py-4 font-medium text-dark">Chats in folders</td>
                        <td class="px-6 py-4 text-muted">Up to 25 chats assigned across all folders</td>
                        <td class="px-6 py-4 text-muted">Unlimited</td>
                    </tr>
                    <tr class="border-b border-slate-100 bg-slate-50/40">
                        <td class="px-6 py-4 font-medium text-dark">Prompt management</td>
                        <td class="px-6 py-4 text-muted">5 saved prompts (harvest &amp; reuse)</td>
                        <td class="px-6 py-4 text-muted">Unlimited prompts (harvest &amp; reuse)</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="px-6 py-4 font-medium text-dark">Search</td>
                        <td class="px-6 py-4 text-muted">Title search</td>
                        <td class="px-6 py-4 text-muted">Title search</td>
                    </tr>
                    <tr class="border-b border-slate-100 bg-slate-50/40">
                        <td class="px-6 py-4 font-medium text-dark">Backup</td>
                        <td class="px-6 py-4 text-muted">Export &amp; import (same platform, computer to computer)</td>
                        <td class="px-6 py-4 text-muted">Export &amp; import (same platform, computer to computer)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 mt-10">
            @if (config('extension.under_verification'))
                <button type="button"
                        class="py-2.5 px-6 inline-flex rounded-md text-base items-center justify-center border border-primary text-primary hover:bg-primary hover:text-white transition-all duration-500 font-medium"
                        data-verification-modal-open>
                    Add to Chrome — Free
                </button>
            @else
                <a href="{{ config('extension.chrome_store_url', '#') }}"
                   @if(config('extension.chrome_store_url', '#') !== '#') target="_blank" rel="noopener" @endif
                   class="py-2.5 px-6 inline-flex rounded-md text-base items-center justify-center border border-primary text-primary hover:bg-primary hover:text-white transition-all duration-500 font-medium">
                    Add to Chrome — Free
                </a>
            @endif
            <a href="{{ route('pricing') }}"
               class="py-2.5 px-6 inline-flex rounded-md text-base items-center justify-center border border-primary text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium">
                See Pro pricing
            </a>
        </div>
    </div>
</section>
<!-- Free vs Pro End -->
