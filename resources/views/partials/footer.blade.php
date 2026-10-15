@php
    $footerMenu = app(\App\Support\Navigation::class);
    $footerTagline = $footerMenu->tagline();
@endphp
<!-- Footer Start -->
<footer class="bg-[#17243A]">
    <div class="container">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 pb-16 pt-16">
            <div class="col-span-full lg:col-span-2">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3">
                        @if (config('seo.logo'))
                        <img src="{{ config('seo.logo') }}" alt="{{ config('seo.site_name') }}" class="h-10" width="40" height="40" loading="lazy">
                        @endif
                        <span class="text-xl font-bold text-white tracking-tight">{{ config('seo.site_name') }}</span>
                    </div>
                    @if ($footerTagline)
                    <p class="text-gray-300 max-w-xs mt-6">
                        {{ $footerTagline }}
                    </p>
                    @endif
                </div>
            </div>

            @foreach ($footerMenu->footerColumns() as $footerColumn)
            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100 uppercase">{{ $footerColumn['title'] }}</h4>

                <div class="mt-6 grid space-y-3">
                    @foreach ($footerColumn['links'] as $footerLink)
                    <p><a class="inline-flex gap-x-2 text-base text-gray-300 hover:text-gray-400 transition-all duration-300" href="{{ $footerLink['url'] }}"@if ($footerLink['download']) download="{{ $footerLink['download'] }}"@endif @if ($footerLink['external']) target="_blank" rel="noopener"@endif>{{ $footerLink['label'] }}</a></p>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="py-4 bg-[#1C2940]">
        <div class="container">
            <p class="text-base text-white">
                {{ date('Y') }} © {{ config('seo.publisher') }}. All rights reserved.
            </p>
        </div>
    </div>

</footer>
<!-- Footer End -->
