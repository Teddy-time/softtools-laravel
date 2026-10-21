@extends('layouts.base')

@section('title', 'Features: Folders, Prompts, Search & Backup')
@section('meta_description', 'See every Softtools AI Folders feature: nested folders, a floating panel, drag-and-drop organizing, saved prompts, title search, and backup for ChatGPT, Claude, and Gemini.')
@section('breadcrumb', 'Features')

@section('content')
    @include('partials.nav-dark')

    @include('sections.features-hero')
    @include('sections.features-deep-dive')
    @include('sections.free-vs-pro')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection
