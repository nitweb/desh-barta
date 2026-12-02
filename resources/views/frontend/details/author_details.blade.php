@extends('frontend.dashboard')
@section('frontend_title', 'Staff Correspondent – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Staff Correspondent</span>
    </nav>
    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Staff Correspondent</h1>
    <div class="flex gap-5 items-center mt-6 card rounded-2xl p-6">
        <img src="https://i.pravatar.cc/160?img=12" class="w-24 h-24 rounded-full" alt="">
        <p class="muted">Covers agriculture, food security and rural economy. 1,240 articles.</p>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/au0/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Tech</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">New textbooks to reach students by January 1</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/au1/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Politics</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Padma bridge toll collection crosses Tk 2,500cr</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/au2/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">World</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Universities launch joint AI research centre</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 4h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/au3/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Entertainment</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Remittance inflow hits record high in November</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/au4/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Education</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Air quality worsens as dry season begins</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/au5/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Tech</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">New textbooks to reach students by January 1</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 11h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/au6/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Politics</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Exports to EU rise 12% despite global slowdown</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 7h ago</span>
                </div>
            </a>
        </article>
        <article data-reveal>
            <a href="{{ route('news.details') }}" class="group block">
                <div class="img-wrap aspect-[16/9]">
                    <img loading="lazy" src="https://picsum.photos/seed/au7/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Environment</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Remittance inflow hits record high in November</h3>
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
                    <img loading="lazy" src="https://picsum.photos/seed/au8/800/450" alt="">
                </div>
                <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Business</span>
                <h3 class="headline text-[1.05rem] font-bold mt-1">Bangla film wins award at Busan festival</h3>
                <p class="text-sm muted mt-1.5 clamp-2">The decision is expected to benefit millions across the country, officials said on Saturday while briefing reporters.</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1 text-xs muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg> 11h ago</span>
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

@endsection
