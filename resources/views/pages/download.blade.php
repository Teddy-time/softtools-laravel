@extends('layouts.base')

@section('title', 'Download for Chrome & Edge')
@section('meta_description', 'Install Softtools AI Folders free from the Chrome Web Store or Edge Add-ons. No signup needed: open ChatGPT, Claude, or Gemini and start organizing your chats into folders.')
@section('breadcrumb', 'Download')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-70 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-white/15 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">Get Started Free</span>
                <h1 class="text-4xl md:text-6xl/tight font-bold text-black mt-6">Install in Seconds</h1>
                <p class="text-lg text-muted mt-5">Add the extension to your browser and start organizing your AI chats immediately. No signup required.</p>

                <div class="flex flex-wrap items-center justify-center gap-4 mt-9">
                    @include('partials.store-badges', ['size' => 'lg'])
                </div>

                <div class="mt-6">
                    <a href="{{ route('pricing') }}" class="text-sm font-medium text-primary hover:underline">Or view paid plans →</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="container">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-xl border border-gray-200">
                    <div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                        <span class="text-xl font-bold text-primary">1</span>
                    </div>
                    <h3 class="text-xl font-semibold text-black">Click Install</h3>
                    @if(config('extension.show_edge_store', true))
                        <p class="text-muted mt-2">Click the Chrome Web Store or Edge Add-ons button above.</p>
                    @else
                        <p class="text-muted mt-2">Click the Chrome Web Store button above.</p>
                    @endif
                </div>
                <div class="text-center p-6 rounded-xl border border-gray-200">
                    <div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                        <span class="text-xl font-bold text-primary">2</span>
                    </div>
                    <h3 class="text-xl font-semibold text-black">Confirm Permissions</h3>
                    <p class="text-muted mt-2">Approve the extension permissions in your browser.</p>
                </div>
                <div class="text-center p-6 rounded-xl border border-gray-200">
                    <div class="h-14 w-14 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                        <span class="text-xl font-bold text-primary">3</span>
                    </div>
                    <h3 class="text-xl font-semibold text-black">Start Using</h3>
                    <p class="text-muted mt-2">Open ChatGPT, Gemini, or Claude and start organizing.</p>
                </div>
            </div>
        </div>
    </section>

    @include('sections.cta-banner')

    @include('partials.footer')
@endsection
