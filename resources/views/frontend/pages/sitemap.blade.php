@extends('frontend.dashboard')
@section('frontend_title', 'Sitemap – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="index.html">Home</a> / <span>Sitemap</span>
    </nav>

    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Sitemap</h1>

    <ul class="grid sm:grid-cols-3 gap-3 mt-6">
        <li><a class="brand" href="index.html">index.html</a></li>
        <li><a class="brand" href="category.html">category.html</a></li>
        <li><a class="brand" href="single.html">single.html</a></li>
        <li><a class="brand" href="video.html">video.html</a></li>
        <li><a class="brand" href="photo.html">photo.html</a></li>
        <li><a class="brand" href="epaper.html">epaper.html</a></li>
        <li><a class="brand" href="search.html">search.html</a></li>
        <li><a class="brand" href="tag.html">tag.html</a></li>
        <li><a class="brand" href="author.html">author.html</a></li>
        <li><a class="brand" href="archive.html">archive.html</a></li>
        <li><a class="brand" href="weather.html">weather.html</a></li>
        <li><a class="brand" href="markets.html">markets.html</a></li>
        <li><a class="brand" href="about.html">about.html</a></li>
        <li><a class="brand" href="contact.html">contact.html</a></li>
        <li><a class="brand" href="advertise.html">advertise.html</a></li>
        <li><a class="brand" href="privacy.html">privacy.html</a></li>
        <li><a class="brand" href="terms.html">terms.html</a></li>
        <li><a class="brand" href="login.html">login.html</a></li>
        <li><a class="brand" href="404.html">404.html</a></li>
    </ul>

@endsection
