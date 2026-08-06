@extends('layouts.base')

@section('title', 'Download')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="pt-32 pb-20 overflow-x-hidden from-slate-500/10 bg-[url(/public/images/home/bg-1.png)] bg-no-repeat bg-cover">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">Get Started Free</span>
                <h1 class="text-4xl md:text-6xl/tight font-bold text-black mt-6">Install in Seconds</h1>
                <p class="text-lg text-muted mt-5">Add the extension to your browser and start organizing your AI chats immediately. No signup required.</p>

                <div class="flex flex-wrap items-center justify-center gap-4 mt-9">
                    <a href="https://chromewebstore.google.com" target="_blank" rel="noopener">
                        <img src="/images/store.png" class="h-14" alt="chrome web store">
                    </a>
                    <a href="https://microsoftedge.microsoft.com/addons" target="_blank" rel="noopener">
                        <img src="/images/google.png" class="h-14" alt="edge addons">
                    </a>
                </div>

                <div class="mt-6">
                    <a href="{{ route('pages', 'pricing') }}" class="text-sm font-medium text-primary hover:underline">Or view paid plans →</a>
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
                    <p class="text-muted mt-2">Click the Chrome Web Store or Edge Add-ons button above.</p>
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
                    <p class="text-muted mt-2">Open ChatGPT, Gemini, Claude, or Grok and start organizing.</p>
                </div>
            </div>
        </div>
    </section>

    @include('sections.cta-banner')

    @include('partials.footer')
@endsection
