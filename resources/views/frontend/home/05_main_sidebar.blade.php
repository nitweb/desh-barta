<div class="grid lg:grid-cols-12 gap-8 mt-12">

    <div class="lg:col-span-8 space-y-12">

        <section data-reveal>

            <h2 class="sec-title">
                <a href="{{ route('category.details') }}">Bangladesh</a>
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/bd0/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Lifestyle</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Universities launch joint AI research centre</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                                6h ago
                            </span>
                        </div>
                    </a>
                </article>

                <div>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-32 h-20 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/bd1/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Govt to award laptops to 1,500 top SSC achievers</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        5h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-32 h-20 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/bd2/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Air quality worsens as dry season begins</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        2h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-32 h-20 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/bd3/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Exports to EU rise 12% despite global slowdown</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        9h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-32 h-20 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/bd4/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Bangla film wins award at Busan festival</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        3h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                </div>

            </div>

            <a href="{{ route('category.details') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold brand hover:gap-2.5 transition-all">
                More news
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>

        </section>

        <!-- News in your area -->
        <section class="card rounded-2xl p-5 flex flex-col md:flex-row md:items-center gap-3">

            <h2 class="font-serif font-bold text-lg flex items-center gap-2 shrink-0">
                <svg class="w-5 h-5 brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                News in Your Area
            </h2>

            <select id="division" class="flex-1 border line rounded-lg px-3 py-2 bg-transparent text-sm">
                <option>Select Division</option>
                <option>Dhaka</option>
                <option>Chattogram</option>
                <option>Rajshahi</option>
                <option>Khulna</option>
                <option>Barishal</option>
                <option>Sylhet</option>
                <option>Rangpur</option>
                <option>Mymensingh</option>
            </select>

            <select id="district" class="flex-1 border line rounded-lg px-3 py-2 bg-transparent text-sm">
                <option>Select District</option>
            </select>

            <a href="{{ route('category.details') }}" class="bg-brand text-white rounded-lg px-5 py-2 text-sm font-semibold text-center">Search</a>

        </section>

        <section data-reveal>

            <h2 class="sec-title">
                <a href="{{ route('category.details') }}">Business</a>
            </h2>

            <div class="grid md:grid-cols-3 gap-5">

                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/bz0/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Business</span>
                        <h3 class="headline text-sm font-semibold mt-1">Dengue cases decline as winter sets in</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                                3h ago
                            </span>
                        </div>
                    </a>
                </article>

                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/bz1/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Business</span>
                        <h3 class="headline text-sm font-semibold mt-1">Universities launch joint AI research centre</h3>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                                7h ago
                            </span>
                        </div>
                    </a>
                </article>

                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/bz2/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Business</span>
                        <h3 class="headline text-sm font-semibold mt-1">Dhaka metro rail extends service hours from next month</h3>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                                11h ago
                            </span>
                        </div>
                    </a>
                </article>

            </div>

            <div class="grid md:grid-cols-2 gap-x-6 mt-3">

                <article class="py-3 border-b line last:border-0">
                    <a href="{{ route('news.details') }}" class="flex gap-3 group">
                        <div class="img-wrap w-24 h-16 shrink-0">
                            <img loading="lazy" src="https://picsum.photos/seed/bzr0/240/160" alt="">
                        </div>
                        <div>
                            <h3 class="headline text-sm font-semibold clamp-3">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
                            <div class="mt-1">
                                <span class="inline-flex items-center gap-1 text-xs muted">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    9h ago
                                </span>
                            </div>
                        </div>
                    </a>
                </article>

                <article class="py-3 border-b line last:border-0">
                    <a href="{{ route('news.details') }}" class="flex gap-3 group">
                        <div class="img-wrap w-24 h-16 shrink-0">
                            <img loading="lazy" src="https://picsum.photos/seed/bzr1/240/160" alt="">
                        </div>
                        <div>
                            <h3 class="headline text-sm font-semibold clamp-3">Chattogram port handles record container volume</h3>
                            <div class="mt-1">
                                <span class="inline-flex items-center gap-1 text-xs muted">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    6h ago
                                </span>
                            </div>
                        </div>
                    </a>
                </article>

                <article class="py-3 border-b line last:border-0">
                    <a href="{{ route('news.details') }}" class="flex gap-3 group">
                        <div class="img-wrap w-24 h-16 shrink-0">
                            <img loading="lazy" src="https://picsum.photos/seed/bzr2/240/160" alt="">
                        </div>
                        <div>
                            <h3 class="headline text-sm font-semibold clamp-3">Dengue cases decline as winter sets in</h3>
                            <div class="mt-1">
                                <span class="inline-flex items-center gap-1 text-xs muted">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    6h ago
                                </span>
                            </div>
                        </div>
                    </a>
                </article>

                <article class="py-3 border-b line last:border-0">
                    <a href="{{ route('news.details') }}" class="flex gap-3 group">
                        <div class="img-wrap w-24 h-16 shrink-0">
                            <img loading="lazy" src="https://picsum.photos/seed/bzr3/240/160" alt="">
                        </div>
                        <div>
                            <h3 class="headline text-sm font-semibold clamp-3">Air quality worsens as dry season begins</h3>
                            <div class="mt-1">
                                <span class="inline-flex items-center gap-1 text-xs muted">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    8h ago
                                </span>
                            </div>
                        </div>
                    </a>
                </article>

            </div>

            <a href="{{ route('category.details') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold brand hover:gap-2.5 transition-all">
                More news
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>

        </section>

        <section data-reveal>

            <h2 class="sec-title">
                <a href="{{ route('category.details') }}">World</a>
            </h2>

            <div class="grid md:grid-cols-5 gap-6">

                <div class="md:col-span-3">

                    <article data-reveal>
                        <a href="{{ route('news.details') }}" class="group block">
                            <div class="img-wrap aspect-[16/9]">
                                <img loading="lazy" src="https://picsum.photos/seed/w0/800/450" alt="">
                            </div>
                            <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">World</span>
                            <h3 class="headline text-[1.05rem] font-bold mt-1">Chattogram port handles record container volume</h3>
                            <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                            <div class="mt-1.5">
                                <span class="inline-flex items-center gap-1 text-xs muted">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    8h ago
                                </span>
                            </div>
                        </a>
                    </article>

                </div>

                <div class="md:col-span-2">

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-24 h-16 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/w1/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        2h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-24 h-16 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/w2/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Experts call for stronger climate finance at COP31</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        8h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-24 h-16 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/w3/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        1h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                    <article class="py-3 border-b line last:border-0">
                        <a href="{{ route('news.details') }}" class="flex gap-3 group">
                            <div class="img-wrap w-24 h-16 shrink-0">
                                <img loading="lazy" src="https://picsum.photos/seed/w4/240/160" alt="">
                            </div>
                            <div>
                                <h3 class="headline text-sm font-semibold clamp-3">Tech startups draw $90m in fresh investment this year</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs muted">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        11h ago
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>

                </div>

            </div>

            <a href="{{ route('category.details') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold brand hover:gap-2.5 transition-all">
                More news
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>

        </section>

    </div>

    <aside class="lg:col-span-4 space-y-6">

        <section class="prayer-card rounded-2xl overflow-hidden text-white shadow-lg" aria-label="Prayer schedule">

            <div class="flex items-center justify-between px-5 py-4 bg-emerald-800/60">

                <h3 class="font-serif font-bold">Prayer Schedule</h3>

                <select id="prayerCity" class="bg-white/10 border border-white/20 rounded-full text-xs px-3 py-1.5 text-amber-100 outline-none">
                    <option class="text-black">Dhaka</option>
                    <option class="text-black">Chattogram</option>
                    <option class="text-black">Sylhet</option>
                    <option class="text-black">Rajshahi</option>
                    <option class="text-black">Khulna</option>
                    <option class="text-black">Barishal</option>
                    <option class="text-black">Rangpur</option>
                    <option class="text-black">Mymensingh</option>
                </select>

            </div>

            <ul>

                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌅</span>
                    <span class="flex-1 font-semibold">Fajr</span>
                    <span class="p-time text-sm text-gray-300" data-pt="fajr"></span>
                </li>

                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">☀️</span>
                    <span class="flex-1 font-semibold">Dhuhr</span>
                    <span class="p-time text-sm text-gray-300" data-pt="dhuhr"></span>
                </li>

                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌤</span>
                    <span class="flex-1 font-semibold">Asr</span>
                    <span class="p-time text-sm text-gray-300" data-pt="asr"></span>
                </li>

                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌇</span>
                    <span class="flex-1 font-semibold">Maghrib</span>
                    <span class="p-time text-sm text-gray-300" data-pt="maghrib"></span>
                </li>

                <li data-prow class="flex items-center gap-3 px-5 py-3 border-b border-white/5">
                    <span class="p-ico w-9 h-9 rounded-lg bg-white/5 grid place-items-center text-amber-400">🌙</span>
                    <span class="flex-1 font-semibold">Isha</span>
                    <span class="p-time text-sm text-gray-300" data-pt="isha"></span>
                </li>

            </ul>

            <div class="grid grid-cols-2 divide-x divide-white/10 py-4 text-center bg-black/20">
                <div>
                    <p class="text-xs text-gray-400">Sahri End</p>
                    <p class="font-bold text-amber-300" data-pt="sahri"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Iftar Start</p>
                    <p class="font-bold text-amber-300" data-pt="iftar"></p>
                </div>
            </div>

        </section>

        <section class="card rounded-2xl overflow-hidden shadow-sm" aria-label="Weather">

            <div class="weather-head text-white px-5 pt-5 pb-12 relative">
                <h3 class="font-serif text-2xl font-bold">Today's Weather</h3>
                <p class="text-sm text-white/80 mt-1">Updated 10:16 AM · Winter</p>
                <span class="absolute right-5 top-4 text-5xl">⛅</span>
            </div>

            <div class="mx-4 -mt-8 relative card rounded-xl grid grid-cols-3 text-center py-3 shadow">

                <div class="">
                    <p class="font-bold ">24°</p>
                    <p class="text-[11px] muted">Avg Temp</p>
                </div>

                <div class="border-x line">
                    <p class="font-bold text-rose-600">29°</p>
                    <p class="text-[11px] muted">Max Temp</p>
                </div>

                <div class="">
                    <p class="font-bold ">0%</p>
                    <p class="text-[11px] muted">Rain</p>
                </div>

            </div>

            <div class="grid grid-cols-2 gap-2.5 p-4">

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Dhaka</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">24°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Rajshahi</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">22°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Rangpur</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">20°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Mymensingh</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">22°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Sylhet</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">23°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Chattogram</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">26°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Khulna</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">24°C</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl p-2.5 bg-black/[.03] dark:bg-white/5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/40 grid place-items-center text-sky-600">☁</span>
                    <div>
                        <p class="text-[13px] font-semibold">Barishal</p>
                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">25°C</p>
                    </div>
                </div>

            </div>

            <div class="flex justify-between px-4 py-3 border-t line text-xs">
                <span class="muted">Source: BMD</span>
                <a href="{{ route('weather.details') }}" class="font-semibold">See All →</a>
            </div>

        </section>

        <section class="card rounded-2xl p-5 text-center">

            <h3 class="sec-title !text-base">Today's E-Paper</h3>

            <a href="{{ route('epaper.details') }}" class="block img-wrap aspect-[3/4] max-w-[200px] mx-auto shadow">
                <img loading="lazy" src="https://picsum.photos/seed/epaper/300/400" alt="E-paper front page">
            </a>

            <a href="{{ route('epaper.details') }}" class="mt-3 inline-block text-sm font-semibold brand">Read E-Paper →</a>

        </section>

    </aside>

</div>
