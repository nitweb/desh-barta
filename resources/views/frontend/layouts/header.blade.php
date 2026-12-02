<header>

    <!-- Top bar -->
    <div class="border-b line text-xs muted">

        <div class="max-w-site mx-auto px-4 h-9 flex items-center justify-between gap-4">

            <div class="flex items-center gap-4">

                <span data-date-en></span>

                <span class="hidden sm:inline font-bn" data-date-bn></span>

                <span class="hidden md:inline-flex items-center gap-1">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 18h10a4 4 0 0 0 .5-8 6 6 0 0 0-11.5 1.5A3.3 3.3 0 0 0 7 18Z" />
                    </svg>
                    Dhaka 24°C
                </span>

            </div>

            <div class="flex items-center gap-3">

                <a href="{{ route('epaper.details') }}" class="hidden sm:inline-flex items-center gap-1 hover:text-[var(--brand)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 4h12v16H6a2 2 0 0 1-2-2V4Zm12 4h4v10a2 2 0 0 1-2 2M8 8h4M8 12h4M8 16h4" />
                    </svg>
                    E-Paper
                </a>

                <a href="{{ route('archive') }}" class="hidden sm:inline hover:text-[var(--brand)]">Archive</a>

                <a href="#" class="font-bn hover:text-[var(--brand)]">বাংলা</a>

                <span class="hidden md:flex items-center border line rounded overflow-hidden" aria-label="Text size">
                    <button data-fs="-" class="px-1.5 hover:bg-black/5">A-</button>
                    <button data-fs="0" class="px-1.5 border-x line hover:bg-black/5">A</button>
                    <button data-fs="+" class="px-1.5 hover:bg-black/5">A+</button>
                </span>

                <button data-theme-toggle aria-label="Toggle dark mode" class="p-1 rounded hover:bg-black/5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                    </svg>
                </button>

                <a href="{{ route('login') }}" class="hidden sm:inline font-semibold text-[var(--ink)]">Sign in</a>

            </div>

        </div>

    </div>

    <!-- Masthead -->
    <div class="max-w-site mx-auto px-4 py-4 md:py-5 flex items-center justify-center">

        <a href="{{ route('home') }}" class="flex flex-col items-center mx-auto">

            <img src="{{ asset('assets/frontend/images/logo.svg') }}" alt="DeshBarta" width="230" height="50" class="h-10 md:h-12 w-auto dark:invert-[.1] dark:brightness-150">

            <span class="hidden md:block text-[11px] muted tracking-[.25em] uppercase mt-1">Truth · Trust · Tomorrow</span>

        </a>

    </div>

</header>
