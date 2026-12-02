<!-- Search overlay (AJAX live search) — endpoint set in data-endpoint; Laravel: route('search.ajax') returning same JSON -->
<div id="searchOverlay" class="hidden fixed inset-0 z-[60]" role="dialog" aria-modal="true" aria-label="Search">

    <div data-search-close class="absolute inset-0 bg-black/55 backdrop-blur-sm"></div>

    <div class="relative mx-auto w-full max-w-3xl sm:mt-[8vh] h-full sm:h-auto sm:max-h-[82vh] flex flex-col sm:rounded-2xl shadow-2xl overflow-hidden" style="background:var(--card)">

        <form id="searchForm" action="{{ route('search') }}" data-endpoint="{{ asset('assets/frontend/data/search.json') }}" class="flex items-center gap-3 px-4 sm:px-5 border-b line" autocomplete="off">

            <svg class="w-5 h-5 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m21 21-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
            </svg>

            <input id="searchInput" name="q" type="search" placeholder="Search news, topics, people…" aria-controls="searchResults" class="flex-1 min-w-0 bg-transparent text-base sm:text-lg py-4 sm:py-5 outline-none border-0 focus:outline-none focus-visible:outline-none">

            <span id="searchSpin" class="hidden w-5 h-5 border-2 border-[var(--line)] border-t-[var(--brand)] rounded-full animate-spin"></span>

            <button type="button" data-search-close class="text-[11px] muted border line rounded-md px-2 py-1 shrink-0">
                <span class="hidden sm:inline">ESC</span>
                <span class="sm:hidden">Close</span>
            </button>

        </form>

        <div class="flex gap-2 px-4 sm:px-5 py-3 border-b line scroll-x text-xs" id="searchFilters">
            <button type="button" data-filter="All" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">All</button>
            <button type="button" data-filter="Bangladesh" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">Bangladesh</button>
            <button type="button" data-filter="Politics" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">Politics</button>
            <button type="button" data-filter="Business" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">Business</button>
            <button type="button" data-filter="World" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">World</button>
            <button type="button" data-filter="Sports" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">Sports</button>
            <button type="button" data-filter="Entertainment" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">Entertainment</button>
            <button type="button" data-filter="Tech" class="sf-btn shrink-0 px-3 py-1.5 rounded-full border line font-medium">Tech</button>
        </div>

        <div id="searchResults" class="flex-1 overflow-y-auto p-4 sm:p-5" aria-live="polite">

            <div id="searchIdle">

                <div id="recentWrap" class="hidden mb-5">

                    <div class="flex justify-between items-center mb-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider muted">Recent searches</p>
                        <button type="button" id="clearRecent" class="text-xs brand">Clear</button>
                    </div>

                    <div id="recentList" class="flex flex-wrap gap-2"></div>

                </div>

                <p class="text-[11px] font-bold uppercase tracking-wider muted mb-2">Trending topics</p>

                <div class="flex flex-wrap gap-2">
                    <button type="button" data-q="Election" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 Election</button>
                    <button type="button" data-q="Budget" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 Budget</button>
                    <button type="button" data-q="Cricket" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 Cricket</button>
                    <button type="button" data-q="Dengue" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 Dengue</button>
                    <button type="button" data-q="Metro Rail" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 Metro Rail</button>
                    <button type="button" data-q="COP31" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 COP31</button>
                    <button type="button" data-q="Gold" class="px-3 py-1.5 rounded-full card text-sm hover:border-[var(--brand)] hover:text-[var(--brand)]">🔥 Gold</button>
                </div>

            </div>

            <div id="searchList" class="grid gap-3"></div>

        </div>

        <div class="hidden sm:flex items-center justify-between px-5 py-2.5 border-t line text-[11px] muted">
            <span>
                <kbd class="border line rounded px-1">↑</kbd>
                <kbd class="border line rounded px-1">↓</kbd>
                navigate ·
                <kbd class="border line rounded px-1">Enter</kbd>
                open ·
                <kbd class="border line rounded px-1">Esc</kbd>
                close
            </span>
            <a id="searchAll" href="{{ route('search') }}" class="brand font-semibold">View all results →</a>
        </div>

    </div>

</div>
