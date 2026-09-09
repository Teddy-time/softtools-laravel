<!-- Pricing Teaser Start -->
<section id="pricing" class="py-20">
    <div class="container">
        <div class="max-w-2xl mx-auto text-center">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Pricing</span>
            <h2 class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">
                Start free. Upgrade when you outgrow three folders.
            </h2>
            <p class="text-base font-medium mt-4 text-muted">
                Breadth on Free. Depth on Pro. Full comparison on the pricing page.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mt-14 max-w-4xl mx-auto">
            {{-- Free --}}
            <div class="flex flex-col rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
                <div class="px-8 pt-10 pb-6">
                    <h3 class="text-2xl font-semibold text-black">Free</h3>
                    <p class="text-muted text-sm mt-1">Prove the workflow on every platform</p>
                    <div class="mt-6 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-black">$0</span>
                    </div>
                </div>
                <div class="px-8 pb-8 flex-1">
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">ChatGPT, Claude &amp; Gemini</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Up to 3 folders, 1 sub-folder</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">5 saved prompts</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Title search</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Export &amp; import backup</span>
                        </li>
                    </ul>
                </div>
                <div class="px-8 pb-10">
                    <a href="{{ config('extension.chrome_store_url', '#') }}"
                       @if(config('extension.chrome_store_url', '#') !== '#') target="_blank" rel="noopener" @endif
                       class="py-2.5 px-6 inline-flex rounded-md text-base items-center justify-center border border-primary text-primary hover:bg-primary hover:text-white transition-all duration-500 font-medium w-full">
                        Add to Chrome — Free
                    </a>
                </div>
            </div>

            {{-- Pro --}}
            <div class="flex flex-col rounded-2xl border-2 border-primary bg-white shadow-xl overflow-hidden relative">
                <div class="absolute top-0 right-0 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-bl-lg">Most popular</div>
                <div class="px-8 pt-10 pb-6">
                    <h3 class="text-2xl font-semibold text-black">Pro</h3>
                    <p class="text-muted text-sm mt-1">Unlimited structure for daily power users</p>
                    <div class="mt-6 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-black">$6.99</span>
                        <span class="text-base font-medium text-muted">/ month</span>
                    </div>
                </div>
                <div class="px-8 pb-8 flex-1">
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Everything in Free</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Unlimited folders &amp; sub-folders</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Unlimited prompts + dynamic variables</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-dark">Priority access to future platforms</span>
                        </li>
                    </ul>
                </div>
                <div class="px-8 pb-10">
                    <a href="{{ route('pages', 'pricing') }}" class="py-2.5 px-6 inline-flex rounded-md text-base items-center justify-center border border-primary text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium w-full">
                        See full pricing
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Pricing Teaser End -->
