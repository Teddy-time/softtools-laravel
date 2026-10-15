@php
    $navMenu = app(\App\Support\Navigation::class);
    $navCta = $navMenu->cta();
@endphp
<!-- Navbar Start -->
<nav class="navbar fixed top-0 start-0 end-0 z-999 transition-all duration-500 py-5 items-center shadow-md lg:shadow-none [&.is-sticky]:bg-white group [&.is-sticky]:shadow-md bg-white" id="navbar">
    <div class="container">
        
        <div class="flex lg:flex-nowrap flex-wrap items-center">

            <a href="{{ route('home') }}" class="flex items-center gap-2">
                @if (config('seo.logo'))
                <img src="{{ config('seo.logo') }}" class="h-9 flex" alt="{{ config('seo.site_name') }}" width="36" height="36">
                @endif
                <span class="text-lg font-bold text-dark tracking-tight hidden sm:inline">{{ config('seo.site_name') }}</span>
            </a>

            <div class="lg:hidden flex items-center ms-auto px-2.5">
                <button class="hs-collapse-toggle" type="button" id="hs-unstyled-collapse" data-hs-collapse="#navbarCollapse">
                    <i data-lucide="menu" class="h-8 w-8 text-black"></i>
                </button>
            </div>

            <div class="navigation hs-collapse transition-all duration-300 lg:basis-auto basis-full grow hidden items-center justify-center lg:flex mx-auto overflow-hidden mt-6 lg:mt-0 nav-light" id="navbarCollapse">
                <ul class="navbar-nav flex-col lg:flex-row gap-y-2 flex lg:items-center justify-center" id="navbar-navlist">
                    @foreach ($navMenu->header() as $navLink)
                    <li class="nav-item mx-1.5 transition-all text-dark lg:text-black group-[&.is-sticky]:text-dark duration-300 hover:text-primary [&.active]:!text-primary group-[&.is-sticky]:[&.active]:text-primary">
                        <a class="nav-link inline-flex items-center text-sm lg:text-base font-medium py-0.5 px-2 capitalize" href="{{ $navLink['url'] }}"@if ($navLink['external']) target="_blank" rel="noopener"@endif>{{ $navLink['label'] }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            @if ($navCta)
            <div class="ms-auto shrink hidden lg:inline-flex gap-2">
                <a href="{{ $navCta['url'] }}"@if ($navCta['download']) download="{{ $navCta['download'] }}"@endif @if ($navCta['external']) target="_blank" rel="noopener"@endif class="py-2 px-6 inline-flex items-center gap-2 rounded-md text-base text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium">
                    <i data-lucide="{{ $navCta['download'] ? 'download-cloud' : 'arrow-right' }}" class="h-4 w-4 fill-white/40"></i>
                    <span class="hidden sm:block">{{ $navCta['label'] }}</span>
                </a>
            </div>
            @endif
        </div>
    </div>
</nav>

