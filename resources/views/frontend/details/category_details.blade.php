@extends('frontend.dashboard')
@section('frontend_title', 'Bangladesh – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Bangladesh</span>
    </nav>
    <div class="flex flex-wrap items-end justify-between gap-3 mt-2 pb-4 border-b line">
        <h1 class="font-serif text-3xl font-black">Bangladesh</h1>
        <div class="flex gap-2 text-xs scroll-x">
            <a href="{{ route('category.details') }}" class="px-3 py-1.5 rounded-full bg-brand text-white">All</a>
            <a href="{{ route('category.details') }}" class="px-3 py-1.5 rounded-full card">Dhaka</a>
            <a href="{{ route('category.details') }}" class="px-3 py-1.5 rounded-full card">Chattogram</a>
            <a href="{{ route('category.details') }}" class="px-3 py-1.5 rounded-full card">Rajshahi</a>
            <a href="{{ route('category.details') }}" class="px-3 py-1.5 rounded-full card">Khulna</a>
            <a href="{{ route('category.details') }}" class="px-3 py-1.5 rounded-full card">Sylhet</a>
        </div>
    </div>
    <section class="grid lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-2">
            <article data-reveal>
                <a href="{{ route('news.details') }}" class="group block">
                    <div class="img-wrap aspect-[16/9]">
                        <img loading="lazy" src="https://picsum.photos/seed/c0/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                    <h3 class="headline text-2xl md:text-3xl font-bold mt-1">Hilsa production rises 8% thanks to ban season</h3>
                    <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center gap-1 text-xs muted">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg> 2h ago</span>
                    </div>
                </a>
            </article>
        </div>
        <div class="space-y-5">
            <article data-reveal>
                <a href="{{ route('news.details') }}" class="group block">
                    <div class="img-wrap aspect-[16/9]">
                        <img loading="lazy" src="https://picsum.photos/seed/c1/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                    <h3 class="headline text-sm font-semibold mt-1">New textbooks to reach students by January 1</h3>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center gap-1 text-xs muted">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg> 10h ago</span>
                    </div>
                </a>
            </article>
            <article data-reveal>
                <a href="{{ route('news.details') }}" class="group block">
                    <div class="img-wrap aspect-[16/9]">
                        <img loading="lazy" src="https://picsum.photos/seed/c2/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                    <h3 class="headline text-sm font-semibold mt-1">Govt unveils Tk 14,000cr plan to modernise agriculture</h3>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center gap-1 text-xs muted">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg> 2h ago</span>
                    </div>
                </a>
            </article>
        </div>
    </section>
    <div class="no-print my-6">
        <p class="text-[10px] text-center muted tracking-widest uppercase mb-1">Advertisement</p>
        <a href="#" class="flex h-24 items-center justify-center rounded-lg border border-dashed line muted text-sm bg-black/[.02]">728 × 90 · Your Ad Here</a>
    </div>
    <div class="grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8">
            <div class="grid sm:grid-cols-2 gap-6">
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg0/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Remittance inflow hits record high in November</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 10h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg1/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">RMG minimum wage board to hold meeting today</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 3h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg2/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Experts call for stronger climate finance at COP31</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 6h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg3/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Air quality worsens as dry season begins</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 6h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg4/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Universities launch joint AI research centre</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 2h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg5/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Exports to EU rise 12% despite global slowdown</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 8h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg6/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Govt to award laptops to 1,500 top SSC achievers</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 8h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg7/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Universities launch joint AI research centre</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 5h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg8/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 3h ago</span>
                        </div>
                    </a>
                </article>
                <article data-reveal>
                    <a href="{{ route('news.details') }}" class="group block">
                        <div class="img-wrap aspect-[16/9]">
                            <img loading="lazy" src="https://picsum.photos/seed/cg9/800/450" alt="">
                        </div>
                        <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                        <h3 class="headline text-[1.05rem] font-bold mt-1">Exports to EU rise 12% despite global slowdown</h3>
                        <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center gap-1 text-xs muted">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg> 6h ago</span>
                        </div>
                    </a>
                </article>
            </div>
            <nav class="flex justify-center gap-1.5 mt-10 text-sm" aria-label="Pagination">
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg card">‹</a>
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg bg-brand text-white">1</a>
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg card">2</a>
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg card">3</a>
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg card">…</a>
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg card">24</a>
                <a href="#" class="min-w-9 h-9 px-3 grid place-items-center rounded-lg card">›</a>
            </nav>
        </div>
        <div class="lg:col-span-4">
            <aside class="space-y-6 lg:sticky lg:top-20 self-start">
                <div class="no-print my-6">
                    <p class="text-[10px] text-center muted tracking-widest uppercase mb-1">Advertisement</p>
                    <a href="#" class="flex h-60 items-center justify-center rounded-lg border border-dashed line muted text-sm bg-black/[.02]">728 × 90 · Your Ad Here</a>
                </div>
                <section class="rounded-2xl p-5 bg-brand text-white">
                    <h3 class="font-serif font-bold text-lg">Morning Briefing</h3>
                    <p class="text-sm text-white/80 mt-1">Top stories delivered to your inbox every day at 7 AM.</p>
                    <form data-newsletter class="mt-4 space-y-2">
                        <input type="email" required placeholder="you@email.com" class="w-full rounded-lg px-3 py-2 text-gray-900 outline-none">
                        <button class="w-full bg-black/30 hover:bg-black/40 rounded-lg py-2 font-semibold">Subscribe</button>
                    </form>
                </section>
                <section class="card rounded-2xl p-5" data-poll>
                    <h3 class="sec-title !text-base">Online Poll</h3>
                    <p class="font-semibold text-sm">Should the government extend metro rail hours to midnight?</p>
                    <form class="mt-3 space-y-2 text-sm">
                        <label class="flex items-center gap-2 border line rounded-lg px-3 py-2 cursor-pointer hover:border-[var(--brand)]">
                            <input type="radio" name="p" required class="accent-[#9f1d2b]"> Yes</label>
                        <label class="flex items-center gap-2 border line rounded-lg px-3 py-2 cursor-pointer hover:border-[var(--brand)]">
                            <input type="radio" name="p" required class="accent-[#9f1d2b]"> No</label>
                        <label class="flex items-center gap-2 border line rounded-lg px-3 py-2 cursor-pointer hover:border-[var(--brand)]">
                            <input type="radio" name="p" required class="accent-[#9f1d2b]"> No opinion</label>
                        <button class="w-full bg-brand text-white rounded-lg py-2 font-semibold">Vote</button>
                    </form>
                    <div data-poll-result class="hidden mt-3 space-y-2 text-sm">
                        <div>
                            <div class="flex justify-between">
                                <span>Yes</span>
                                <b>72%</b>
                            </div>
                            <div class="h-2 rounded bg-black/5 mt-1">
                                <div class="h-2 rounded bg-brand" style="width:72%">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between">
                                <span>No</span>
                                <b>21%</b>
                            </div>
                            <div class="h-2 rounded bg-black/5 mt-1">
                                <div class="h-2 rounded bg-brand" style="width:21%">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between">
                                <span>No opinion</span>
                                <b>7%</b>
                            </div>
                            <div class="h-2 rounded bg-black/5 mt-1">
                                <div class="h-2 rounded bg-brand" style="width:7%">
                                </div>
                            </div>
                        </div>
                        <p class="text-xs muted">Total votes: 12,481</p>
                    </div>
                </section>
                <section class="card rounded-2xl p-5">
                    <h3 class="sec-title !text-base">News Archive</h3>
                    <form action="{{ route('archive') }}" class="flex gap-2">
                        <input type="date" name="d" class="flex-1 border line rounded-lg px-3 py-2 bg-transparent text-sm">
                        <button class="bg-brand text-white rounded-lg px-4 text-sm font-semibold">Go</button>
                    </form>
                </section>
            </aside>
        </div>
    </div>

@endsection
