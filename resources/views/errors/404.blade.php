@extends('frontend.dashboard')
@section('frontend_title', 'Page Not Found – DeshBarta')
@section('frontend_contents')

    <section class="np-404">
        <div class="np-404-bar">
            <span>Stop Press</span>
            <span data-date-en></span>
            <span>Error 404</span>
        </div>

        <p class="np-404-num" aria-hidden="true">404</p>
        <h1>This story has gone missing from our pages</h1>
        <p class="np-404-deck">The link may be broken, or the report may have been moved or removed. Our desk suggests the options below.</p>

        <form action="{{ route('search') }}" class="np-404-search">
            <input type="search" name="q" placeholder="Search for a story…" aria-label="Search news">
            <button>Search</button>
        </form>

        <a href="{{ route('home') }}" class="brand font-semibold">← Back to the front page</a>
    </section>

    <div class="np-404-grid">
        @include('frontend.layouts.most_read')

        <section class="np-box">
            <h2 class="sec-title">Browse Sections</h2>
            <div class="np-chips">
                @foreach (['Bangladesh', 'Politics', 'Business', 'World', 'Sports', 'Entertainment', 'Opinion', 'Tech', 'Lifestyle', 'Education'] as $section)
                    <a href="{{ route('category.details') }}">{{ $section }}</a>
                @endforeach
            </div>
            <div class="np-chips">
                <a href="{{ route('video.details') }}">Videos</a>
                <a href="{{ route('photo.details') }}">Photos</a>
                <a href="{{ route('archive') }}">Archive</a>
                <a href="{{ route('epaper.details') }}">E-Paper</a>
            </div>
        </section>
    </div>

@endsection
