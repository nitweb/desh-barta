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

<body class="min-h-screen grid lg:grid-cols-2">

    <div class="hidden lg:flex flex-col justify-between p-12 text-white relative overflow-hidden" style="background:linear-gradient(150deg,#9f1d2b,#5c0f18 60%,#16181d)">
        <img src="{{ asset('assets/admin/images/logo.svg') }}" alt="DeshBarta" class="h-10 w-max brightness-[3] grayscale">
        <div>
            <p class="font-serif text-4xl font-black leading-tight max-w-md">Run your newsroom from one calm, fast dashboard.</p>
            <p class="mt-4 text-white/70 max-w-md">Publish breaking stories in seconds, manage your homepage, widgets, ads and team — all in one place.</p>
        </div>
        <p class="text-xs text-white/50">© 2026 DeshBarta Media Ltd.</p>
    </div>

    <main class="flex items-center justify-center p-6">
        <div class="w-full max-w-sm">
            <img src="{{ asset('assets/admin/images/logo.svg') }}" alt="DeshBarta" class="h-10 mb-8 lg:hidden mx-auto">

            @yield('admin_auth')

        </div>
    </main>

    <script src="{{ asset('assets/admin/js/vendor/sweetalert2.min.js') }}" defer></script>
    <script src="{{ asset('assets/admin/js/admin.js') }}" defer></script>

</body>

</html>
