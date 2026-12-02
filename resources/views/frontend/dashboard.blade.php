<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>@yield('frontend_title')</title>

    <meta name="description" content="DeshBarta – Bangladesh's trusted English news portal: latest news, politics, business, sports, opinion and more.">
    <meta name="theme-color" content="#9f1d2b">
    <meta property="og:type" content="website">
    <meta property="og:title" content="DeshBarta – Latest Bangladesh & World News">
    <meta property="og:image" content="{{ asset('assets/frontend/images/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('assets/frontend/images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600&family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/tailwind.css') }}">

    <script>
        try {
            if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark')
        } catch (e) {}
    </script>

    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">

    {{-- Structured Data (built in PHP so Blade doesn't parse "@context") --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'NewsMediaOrganization',
            'name'     => 'DeshBarta',
            'url'      => url('/'),
            'logo'     => asset('assets/frontend/images/logo.svg'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <link rel="stylesheet" href="{{ asset('assets/frontend/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/news.css') }}">

    @stack('styles')

</head>

<body class="font-sans">

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] bg-brand text-white px-3 py-2 rounded">Skip to content</a>

    {{-- Reading Progress (news details) --}}
    @yield('frontend_progress')

    {{-- Header Section --}}
    @include('frontend.layouts.header')

    {{-- Main Menus --}}
    @include('frontend.layouts.menus')

    {{-- Breaking Ticker --}}
    @include('frontend.layouts.breaking_ticker')

    {{-- Mobile Menus --}}
    @include('frontend.layouts.mobile_menus')

    {{-- Search Section --}}
    @include('frontend.layouts.search')

    <main id="main" class="max-w-site mx-auto px-4">
        @yield('frontend_contents')
    </main>

    {{-- Footer Section --}}
    @include('frontend.layouts.footer')

    {{-- Back To Top --}}
    <button id="backTop" class="hidden fixed bottom-5 right-5 z-40 w-11 h-11 rounded-full bg-brand text-white shadow-lg grid place-items-center" aria-label="Back to top">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 15 6-6 6 6" />
        </svg>
    </button>

    <script src="{{ asset('assets/frontend/js/main.js') }}" defer></script>

    <script src="{{ asset('assets/frontend/js/news.js') }}" defer></script>
    <script src="{{ asset('assets/frontend/js/lightbox.js') }}" defer></script>

    <script src="{{ asset('assets/frontend/vendor/sweetalert2.all.min.js') }}" defer></script>
    <script src="{{ asset('assets/frontend/js/alerts.js') }}" defer></script>

    @stack('scripts')

</body>

</html>
