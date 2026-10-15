<!-- Footer Start -->
<footer class="bg-[#17243A]">
    <div class="container">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 pb-16 pt-16">
            <div class="col-span-full lg:col-span-2">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3">
                        <img src="/images/logo.png" alt="AI Folders" class="h-10" width="40" height="40" loading="lazy">
                        <span class="text-xl font-bold text-white tracking-tight">AI Folders</span>
                    </div>
                    <p class="text-gray-300 max-w-xs mt-6">
                        Organize ChatGPT, Gemini, and Claude conversations into folders — without leaving the sites you already use.
                    </p>
                </div>
            </div>

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100 uppercase">Product</h4>

                <div class="mt-6 grid space-y-3">
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('features') }}">Features</a></p>
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('pricing') }}">Pricing</a></p>
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('reviews') }}">Reviews</a></p>
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('download') }}">Download</a></p>
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('faq') }}">FAQ</a></p>
                    @if (config('blog.enabled') && Route::has('blog.index'))
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('blog.index') }}">Blog</a></p>
                    @endif
                    @if (config('affiliates.enabled'))
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('affiliate-program') }}">Affiliates</a></p>
                    @endif
                </div>
            </div>

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100 uppercase">Platforms</h4>

                <div class="mt-6 grid space-y-3">
                    @foreach (config('platforms', []) as $platformKey => $platformData)
                        <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('platform', $platformKey) }}">{{ $platformData['name'] }} Folders</a></p>
                    @endforeach
                </div>
            </div>

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100 uppercase">Legal</h4>

                <div class="mt-6 grid space-y-3">
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('privacy-policy') }}">Privacy Policy</a></p>
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('terms-and-conditions') }}">Terms & Conditions</a></p>
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ route('refund-policy') }}">Refund Policy</a></p>
                </div>
            </div>
        </div>
    </div>

    <div class="py-4 bg-[#1C2940]">
        <div class="container">
            <p class="text-base text-white">
                {{ date('Y') }} © SoftTools. All rights reserved.
            </p>
        </div>
    </div>

</footer>
<!-- Footer End -->