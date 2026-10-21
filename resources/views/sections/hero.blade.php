<!-- Hero Start -->
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white" id="home">
    <div
        class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-70 pointer-events-none"
        style="background-image: url('/images/home/hero-atmosphere.jpg');"
        aria-hidden="true"
    ></div>
    <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-white/15 to-white pointer-events-none" aria-hidden="true"></div>

    <div class="container relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-10 items-center">
            <div class="max-w-xl">
                <p class="text-2xl md:text-3xl font-bold tracking-tight text-primary">{{ config('seo.site_name') }}</p>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-3">
                    The folders ChatGPT, Gemini, and Claude forgot to build
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 mt-4">
                    Stop scrolling through hundreds of chats. Organize conversations into folders inside the AI sites you already use — free to install.
                </p>
                <p class="text-sm font-medium text-dark/70 mt-4">
                    Trusted by 4,000+ installs with happy users
                </p>
                <div class="flex flex-wrap items-center gap-3 mt-8">
                    @include('partials.store-badges', ['size' => 'lg'])
                </div>
            </div>

            <div class="relative">
                <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-200/80 bg-white">
                    <img
                        src="/images/home/workspace-mood.jpg"
                        alt="Working at a desk with chats organized in a sidebar on an ultrawide monitor"
                        class="w-full h-auto max-h-[560px] object-cover object-center"
                        width="1456"
                        height="815"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero End -->
