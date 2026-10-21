<!-- CTA Banner Start -->
<section class="relative py-20 bg-cover bg-no-repeat bg-center bg-[url(/images/home/parallax.webp)]" data-jarallax data-speed="0.20">
    <div class="absolute inset-0 w-full h-full bg-gray-900/75"></div>

    <div class="container relative">
        <div class="pb-4 lg:pb-0 flex flex-col items-center justify-center">
            <h2 class="text-3xl md:text-4xl/tight font-semibold text-white text-center max-w-2xl">
                Ready to stop scrolling through AI chats?
            </h2>
            <p class="text-base font-normal max-w-xl text-center mx-auto text-white/90 mt-5">
                Join 4,000+ installs organizing ChatGPT, Gemini, and Claude with Softtools AI Folders. Free to try — upgrade when you need unlimited folders and chats.
            </p>
            <div class="flex flex-wrap items-center justify-center mt-8 gap-3">
                @include('partials.store-badges')
            </div>
            <a href="{{ route('features') }}#compare" class="mt-6 text-sm font-medium text-white/80 hover:text-white underline underline-offset-4 transition-colors">
                Compare Free vs Pro
            </a>
        </div>
    </div>
</section>
<!-- CTA Banner End -->
