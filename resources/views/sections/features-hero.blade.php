<!-- Features Hero Start -->
<section class="relative pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
    <div
        class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-50 pointer-events-none"
        style="background-image: url('/images/home/hero-atmosphere.jpg');"
        aria-hidden="true"
    ></div>
    <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white pointer-events-none" aria-hidden="true"></div>

    <div class="container relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-10 items-center">
            <div class="max-w-xl">
                <p class="text-2xl md:text-3xl font-bold tracking-tight text-primary">{{ config('seo.site_name') }}</p>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-3">
                    What’s inside the Softtools AI Folders panel
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 mt-4">
                    A guided look at folders, the floating window, organize mode, prompts, and backup — the same tools that appear after you install.
                </p>
                <div class="flex flex-wrap items-center gap-3 mt-8">
                    @include('partials.store-badges', ['size' => 'lg'])
                </div>
                <a href="#compare" class="inline-flex items-center gap-2 mt-6 text-sm font-medium text-primary hover:underline underline-offset-4">
                    Compare Free vs Pro
                    <i data-lucide="arrow-down" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="relative">
                <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-200/80 bg-white">
                    <img
                        src="/images/product/sidebar-panel.png"
                        alt="Softtools AI Folders panel in the Claude sidebar with nested folders"
                        class="w-full h-auto max-h-[520px] object-contain object-top bg-slate-50"
                        width="599"
                        height="501"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Features Hero End -->
