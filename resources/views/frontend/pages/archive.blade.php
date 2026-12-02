@extends('frontend.dashboard')
@section('frontend_title', 'Archive – DeshBarta')
@section('frontend_contents')

    @include('frontend.layouts.page_masthead', ['crumb' => 'Archive', 'label' => 'Past editions', 'heading' => 'Archive'])
    <form class="flex flex-wrap gap-2 mt-6">
        <input type="date" class="border line rounded-lg px-3 py-2 bg-transparent">
        <select class="border line rounded-lg px-3 py-2 bg-transparent">
            <option>All sections</option>
            <option>Bangladesh</option>
            <option>Politics</option>
            <option>Business</option>
            <option>World</option>
            <option>Sports</option>
            <option>Entertainment</option>
            <option>Opinion</option>
            <option>Tech</option>
            <option>Lifestyle</option>
            <option>Education</option>
            <option>Health</option>
            <option>Environment</option>
        </select>
        <button class="bg-brand text-white rounded-lg px-4 font-semibold">Filter</button>
    </form>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 np-lead" data-infinite>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/ar0/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Sports</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Remittance inflow hits record high in November</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/ar1/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Lifestyle</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Padma bridge toll collection crosses Tk 2,500cr</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/ar2/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Entertainment</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Experts call for stronger climate finance at COP31</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 9h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/ar3/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Opinion</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Flash floods hit northern districts, thousands stranded</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 1h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/ar4/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Environment</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">New textbooks to reach students by January 1</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/ar5/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Health</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Chattogram port handles record container volume</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 9h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/ar6/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Opinion</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Rooppur nuclear plant begins trial power supply</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/ar7/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Lifestyle</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Flash floods hit northern districts, thousands stranded</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 9h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/ar8/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Lifestyle</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Govt unveils Tk 14,000cr plan to modernise agriculture</h3>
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
    </div>
    @include('frontend.layouts.load_more')

@endsection
