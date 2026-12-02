<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('admin_title', 'DeshBarta Admin')</title>
    <meta name="robots" content="noindex,nofollow">
    <!-- admin must never be indexed -->
    <meta name="theme-color" content="#9f1d2b">
    <link rel="icon" href="{{ asset('assets/admin/images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
    <script>
        try {
            if (localStorage.getItem('admin-theme') === 'dark') document.documentElement.classList.add('dark')
        } catch (e) {}
    </script>
</head>

<body class="text-[15px]">

    <div id="sideOverlay" data-side-close class="hidden fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    {{-- Sidebar Section --}}
    @include('admin.layouts.sidebar')

    <div class="lg:pl-64 min-h-screen flex flex-col">

        {{-- Header Section --}}
        @include('admin.layouts.header')

        <main id="main" class="flex-1 p-4 md:p-6 lg:p-8 max-w-[1500px] w-full mx-auto">
            @yield('admin_contents')
        </main>

        {{-- Footer Section --}}
        @include('admin.layouts.footer')

    </div>

    <script src="{{ asset('assets/admin/js/vendor/sweetalert2.min.js') }}" defer></script>
    <script src="{{ asset('assets/admin/js/admin.js') }}" defer></script>

</body>

</html>
