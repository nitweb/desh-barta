@extends('frontend.dashboard')
@section('frontend_title', 'Page Not Found – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Page Not Found</span>
    </nav>
    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Page Not Found</h1>
    <div class="text-center py-20">
        <p class="font-serif text-8xl font-black brand">404</p>
        <p class="muted mt-3">The story you are looking for has moved or no longer exists.</p>
        <a href="{{ route('home') }}" class="inline-block mt-6 bg-brand text-white rounded-lg px-6 py-2.5 font-semibold">Back to Home</a>
    </div>

@endsection
