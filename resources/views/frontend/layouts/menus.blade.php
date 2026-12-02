<!-- Nav (sticky, outside header so it sticks for whole page) -->
<nav id="mainNav" class="sticky top-0 z-40 border-y line transition-shadow" style="background:var(--paper)" aria-label="Main">

    <div class="max-w-site mx-auto px-4 flex items-center">

        <button data-drawer-open class="lg:hidden p-2 -ml-2 mr-1" aria-label="Open menu">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <a href="{{ route('home') }}" class="px-3 py-3.5 brand shrink-0" aria-label="Home">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 3 2 12h3v8h5v-5h4v5h5v-8h3z" />
            </svg>
        </a>

        <ul class="hidden lg:flex items-center flex-1">

            <li class="has-mega relative">
                <a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">
                    Bangladesh
                    <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </a>
                <div class="mega absolute left-0 top-full z-40 w-[560px] card rounded-b-xl shadow-xl p-5 grid grid-cols-3 gap-4">
                    <ul class="text-sm space-y-2">
                        <li class="font-bold brand text-xs uppercase tracking-wider">Bangladesh</li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Latest</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Top Stories</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Analysis</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Interviews</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Photo Stories</a></li>
                    </ul>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/Bangladesh0/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">Dengue cases decline as winter sets in</p>
                    </a>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/Bangladesh1/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">Flash floods hit northern districts, thousands stranded</p>
                    </a>
                </div>
            </li>

            <li class="has-mega relative">
                <a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">
                    Politics
                    <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </a>
                <div class="mega absolute left-0 top-full z-40 w-[560px] card rounded-b-xl shadow-xl p-5 grid grid-cols-3 gap-4">
                    <ul class="text-sm space-y-2">
                        <li class="font-bold brand text-xs uppercase tracking-wider">Politics</li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Latest</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Top Stories</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Analysis</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Interviews</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Photo Stories</a></li>
                    </ul>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/Politics0/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">RMG minimum wage board to hold meeting today</p>
                    </a>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/Politics1/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">Dhaka metro rail extends service hours from next month</p>
                    </a>
                </div>
            </li>

            <li class="has-mega relative">
                <a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">
                    Business
                    <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </a>
                <div class="mega absolute left-0 top-full z-40 w-[560px] card rounded-b-xl shadow-xl p-5 grid grid-cols-3 gap-4">
                    <ul class="text-sm space-y-2">
                        <li class="font-bold brand text-xs uppercase tracking-wider">Business</li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Latest</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Top Stories</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Analysis</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Interviews</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Photo Stories</a></li>
                    </ul>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/Business0/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">Bangladesh, Singapore sign MoU on carbon market cooperation</p>
                    </a>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/Business1/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">Hilsa production rises 8% thanks to ban season</p>
                    </a>
                </div>
            </li>

            <li class="has-mega relative">
                <a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">
                    World
                    <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </a>
                <div class="mega absolute left-0 top-full z-40 w-[560px] card rounded-b-xl shadow-xl p-5 grid grid-cols-3 gap-4">
                    <ul class="text-sm space-y-2">
                        <li class="font-bold brand text-xs uppercase tracking-wider">World</li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Latest</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Top Stories</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Analysis</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Interviews</a></li>
                        <li><a href="{{ route('category.details') }}" class="hover:text-[var(--brand)]">Photo Stories</a></li>
                    </ul>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/World0/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">Exports to EU rise 12% despite global slowdown</p>
                    </a>
                    <a href="{{ route('news.details') }}" class="group">
                        <div class="img-wrap aspect-video">
                            <img loading="lazy" src="https://picsum.photos/seed/World1/300/170" alt="">
                        </div>
                        <p class="headline text-[13px] font-semibold mt-1.5 clamp-2">New textbooks to reach students by January 1</p>
                    </a>
                </div>
            </li>

            <li class="has-mega relative"><a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">Sports</a></li>

            <li class="has-mega relative"><a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">Entertainment</a></li>

            <li class="has-mega relative"><a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">Opinion</a></li>

            <li class="has-mega relative"><a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">Tech</a></li>

            <li class="has-mega relative"><a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">Lifestyle</a></li>

            <li class="has-mega relative"><a href="{{ route('category.details') }}" class="flex items-center gap-1 px-3 py-3.5 text-[13.5px] font-semibold hover:text-[var(--brand)] whitespace-nowrap">Education</a></li>

        </ul>

        <ul class="lg:hidden flex scroll-x flex-1">
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Bangladesh</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Politics</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Business</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">World</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Sports</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Entertainment</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Opinion</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Tech</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Lifestyle</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Education</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Health</a></li>
            <li><a href="{{ route('category.details') }}" class="block px-3 py-3 text-[13px] font-semibold whitespace-nowrap">Environment</a></li>
        </ul>

        <button data-search-open class="p-2 shrink-0 hover:text-[var(--brand)]" aria-label="Search (press /)">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m21 21-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
            </svg>
        </button>

    </div>

</nav>
