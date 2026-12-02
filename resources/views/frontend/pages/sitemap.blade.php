@extends('frontend.dashboard')
@section('frontend_title', 'Sitemap – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'Sitemap',
        'kicker' => 'Explore',
        'title' => 'Sitemap',
        'lead' => 'Every page of DeshBarta in one place.',
    ])

    <section class="pg-section pg-grid pg-3">
        @foreach ([
            'Main' => ['Home' => route('home'), 'Sign in' => route('login'), 'Register' => route('register')],
            'Company' => ['About Us' => route('about.us'), 'Contact Us' => route('contact.us'), 'Advertise' => route('advertise'), 'Careers' => route('careers')],
            'Legal' => ['Privacy Policy' => route('privacy.policy'), 'Terms of Use' => route('terms.of.use'), 'Sitemap' => route('sitemap')],
        ] as $group => $links)
            <div class="pg-card pg-links">
                <span class="pg-num">0{{ $loop->iteration }}</span>
                <h3>{{ $group }}</h3>
                <ul>
                    @foreach ($links as $label => $url)
                        <li><a href="{{ $url }}">{{ $label }}<span>→</span></a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Coming soon', 'title' => 'News sections'])
        <ul class="pg-chips">
            @foreach (['Bangladesh', 'Politics', 'Business', 'World', 'Sports', 'Entertainment', 'Opinion', 'Technology', 'Lifestyle', 'Video', 'Photo', 'E-Paper', 'Archive'] as $name)
                <li>{{ $name }}</li>
            @endforeach
        </ul>
    </section>

@endsection
