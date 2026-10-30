@extends('layouts.base')

@section('title', 'Extension uninstalled')
@section('meta_description', 'Softtools AI Folders has been removed from your browser. Thanks for trying it.')
@section('robots', 'noindex,nofollow')

@section('content')
    @include('partials.nav-dark')

    <section class="relative pt-32 pb-24 md:pt-40 md:pb-32 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div class="container relative">
            <div class="max-w-xl mx-auto">
                <div class="text-center">
                    <h1 class="text-3xl md:text-4xl font-bold text-black">Sorry to see you go</h1>
                    <p class="text-lg text-muted mt-5">
                        Softtools AI Folders has been uninstalled. Thanks for giving it a try.
                    </p>
                </div>

                @if (session('feedback_sent'))
                    <p class="mt-10 text-center text-base text-black font-medium">
                        Thanks for the feedback — it helps us improve.
                    </p>
                @elseif ($deviceId)
                    <form
                        method="post"
                        action="{{ route('extension.uninstall.feedback') }}"
                        class="mt-10 text-left"
                    >
                        @csrf
                        <input type="hidden" name="device_id" value="{{ $deviceId }}">

                        <p class="text-sm font-semibold text-black mb-4">
                            Optional: why did you uninstall? (pick any that apply)
                        </p>

                        <ul class="space-y-3">
                            @foreach ($reasons as $key => $label)
                                <li>
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            name="reasons[]"
                                            value="{{ $key }}"
                                            class="mt-1 rounded border-gray-300 text-primary focus:ring-primary"
                                            @checked(in_array($key, old('reasons', []), true))
                                        >
                                        <span class="text-sm text-muted">{{ $label }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-6">
                            <label for="uninstall-feedback" class="block text-sm font-semibold text-black mb-2">
                                Anything else? (optional)
                            </label>
                            <textarea
                                id="uninstall-feedback"
                                name="feedback"
                                rows="4"
                                maxlength="2000"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-black placeholder:text-gray-400 focus:border-primary focus:ring-primary"
                                placeholder="Tell us more if you want…"
                            >{{ old('feedback') }}</textarea>
                            @error('feedback')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90 transition"
                            >
                                Send feedback
                            </button>
                        </div>
                    </form>
                @endif

                <p class="text-sm text-muted mt-10 text-center">
                    Changed your mind?
                    <a href="{{ route('download') }}" class="text-primary font-medium hover:underline">Reinstall from the store</a>
                    or browse the
                    <a href="{{ route('home') }}" class="text-primary font-medium hover:underline">homepage</a>.
                </p>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
