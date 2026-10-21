@extends('layouts.base')

@section('title', $platform['title'])
@section('meta_description', $platform['meta_description'])
@section('breadcrumb', $platform['name'].' Folders')

@push('structured-data')
    @include('partials.schema.software-application')
    @include('partials.schema.faq', ['items' => $platform['faqs']])
@endpush

@section('content')
    @include('partials.nav-dark')

    <section class="relative pt-32 pb-20 md:pt-40 md:pb-24 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-50 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-10 items-center">
                <div class="max-w-xl">
                    <p class="text-sm text-primary uppercase font-semibold tracking-wider">Softtools AI Folders for {{ $platform['name'] }}</p>
                    <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-3">
                        {{ $platform['h1'] }}
                    </h1>
                    <p class="text-base md:text-lg font-medium text-muted leading-7 mt-4">
                        {{ $platform['intro'] }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3 mt-8">
                        @include('partials.store-badges', ['size' => 'lg'])
                    </div>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 mt-6 text-sm font-medium text-primary hover:underline underline-offset-4">
                        Free to start. See Pro pricing
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>

                <div class="relative">
                    <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-200/80 bg-white">
                        <img
                            src="{{ $platform['image']['src'] }}"
                            alt="{{ $platform['image']['alt'] }}"
                            class="w-full h-auto max-h-[520px] object-contain object-top bg-slate-50"
                            width="{{ $platform['image']['width'] }}"
                            height="{{ $platform['image']['height'] }}"
                            fetchpriority="high"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">Why folders</span>
                <h2 class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">
                    What Softtools AI Folders adds to {{ $platform['name'] }}
                </h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mt-14 max-w-5xl mx-auto">
                @foreach ($platform['benefits'] as $benefit)
                    <div class="p-6 rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-center h-12 w-12 rounded-full bg-primary/10 border border-primary/20">
                            <i data-lucide="{{ $benefit['icon'] }}" class="h-6 w-6 text-primary"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-black mt-4">{{ $benefit['title'] }}</h3>
                        <p class="text-base text-muted mt-2">{{ $benefit['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50/80">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">How it works</span>
                <h2 class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">
                    How to organize {{ $platform['name'] }} chats into folders
                </h2>
            </div>

            <div class="grid lg:grid-cols-3 grid-cols-1 gap-10 mt-14 max-w-5xl mx-auto">
                @foreach ($platform['steps'] as $step)
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center justify-center bg-primary/10 rounded-full h-16 w-16 border border-primary/20">
                            <span class="text-xl font-bold text-primary">{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="text-xl font-semibold pt-5 text-black">{{ $step['title'] }}</h3>
                        <p class="text-base text-muted mt-2">{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap justify-center gap-3 mt-12">
                @include('partials.store-badges')
            </div>
        </div>
    </section>

    @include('sections.free-vs-pro')

    @include('sections.faq', [
        'items' => $platform['faqs'],
        'heading' => $platform['name'].' folders FAQ',
        'intro' => 'Common questions about using Softtools AI Folders on '.$platform['host'].'.',
    ])

    <section class="py-16">
        <div class="container text-center max-w-2xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-semibold text-black">One extension, three AI sites</h2>
            <p class="text-muted mt-4">
                The same install adds folders to
                @foreach ($otherPlatforms as $otherKey => $other)
                    <a href="{{ route('platform', $otherKey) }}" class="text-primary font-medium hover:underline underline-offset-4">{{ $other['name'] }}</a>@if (! $loop->last) and @endif
                @endforeach
                too. Each site keeps its own folders.
            </p>
            <div class="flex flex-wrap justify-center gap-3 mt-8">
                <a href="{{ route('features') }}" class="py-2.5 px-6 rounded-md text-base text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium inline-flex items-center gap-2">
                    See all features <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="{{ route('download') }}" class="py-2.5 px-6 rounded-md text-base text-primary border border-primary hover:bg-primary hover:text-white transition-all duration-500 font-medium inline-flex items-center gap-2">
                    Install guide
                </a>
            </div>
        </div>
    </section>

    @include('sections.cta-banner')

    @include('partials.footer')
@endsection
