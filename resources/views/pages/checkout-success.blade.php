@extends('layouts.base')

@section('title', 'Purchase Complete')

@section('content')
    @include('partials.nav-dark')

    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-70 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-white/15 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">You're Pro</span>
                <h1 class="text-4xl md:text-6xl/tight font-bold text-black mt-6">Thanks for upgrading</h1>
                <p class="text-lg text-muted mt-5">
                    Your payment went through. Install the extension (or reopen it) to unlock unlimited folders and prompts.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4 mt-9">
                    <a href="{{ route('download') }}"
                       class="py-2.5 px-6 inline-flex rounded-md text-sm items-center justify-center border-2 border-primary text-white bg-primary hover:bg-primaryDark hover:border-primaryDark transition-all duration-500 font-semibold">
                        Get the extension
                    </a>
                    <a href="{{ route('home') }}"
                       class="py-2.5 px-6 inline-flex rounded-md text-sm items-center justify-center border-2 border-primary text-primary bg-white hover:bg-primary hover:text-white transition-all duration-500 font-semibold">
                        Back to home
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
