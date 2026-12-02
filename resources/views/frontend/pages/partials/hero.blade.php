@include('frontend.pages.partials.assets')

<section class="pg-hero">
    @isset($image)
        <img src="https://images.unsplash.com/{{ $image }}?auto=format&fit=crop&w=1600&q=75" data-fallback="https://picsum.photos/seed/{{ $image }}/1600/700" alt="">
    @endisset
    <nav class="pg-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 2 12h3v8h5v-5h4v5h5v-8h3z" /></svg>
            Home
        </a>
        <svg class="pg-sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
        <span aria-current="page">{{ $crumb }}</span>
    </nav>
    <div class="pg-hero-body">
        <p class="pg-kicker">{{ $kicker }}</p>
        <h1>{{ $title }}</h1>
        <p class="pg-lead">{{ $lead }}</p>
    </div>
</section>
