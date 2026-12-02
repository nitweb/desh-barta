@extends('frontend.dashboard')
@section('frontend_title', 'Govt unveils Tk 14,000cr agriculture plan – DeshBarta')
@section('frontend_progress')
    <div class="fixed top-0 inset-x-0 h-1 z-[60]">
        <div id="progress" class="h-full bg-brand"></div>
    </div>
@endsection
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Business</span> / <span>Agriculture</span>
    </nav>
    <div class="grid lg:grid-cols-12 gap-10 mt-3">
        <article id="article" class="lg:col-span-8">
            <a href="{{ route('category.details') }}" class="text-xs font-bold uppercase tracking-wider brand">Business</a>
            <h1 class="font-serif text-3xl md:text-[2.6rem] font-black leading-tight mt-2">Govt unveils Tk 14,000cr plan to transform agriculture with smart irrigation</h1>
            <p class="text-lg muted mt-3 leading-relaxed">Five-year project to bring 2.5 million farmers under digital advisory and modern irrigation</p>
            <div class="flex flex-wrap items-center justify-between gap-4 mt-5 py-4 border-y line">
                <a href="{{ route('author.details') }}" class="flex items-center gap-3">
                    <img src="https://i.pravatar.cc/80?img=12" alt="" class="w-11 h-11 rounded-full">
                    <div>
                        <p class="font-semibold text-sm">Staff Correspondent</p>
                        <p class="text-xs muted">Published: 28 Nov 2026, 10:42 AM · Updated: 11:30 AM · 4 min read</p>
                    </div>
                </a>
                <div class="flex items-center gap-2 text-xs no-print">
                    <a href="#" class="w-8 h-8 rounded-full card grid place-items-center text-sm" aria-label="Share on Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full card grid place-items-center text-sm" aria-label="Share on X"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full card grid place-items-center text-sm" aria-label="Share on LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full card grid place-items-center text-sm" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
                    <button data-copy class="px-3 h-8 rounded-full card">Copy link</button>
                    <button onclick="print()" class="px-3 h-8 rounded-full card">Print</button>
                </div>
            </div>
            <figure class="mt-6">
                <div class="img-wrap aspect-[16/9]">
                    <img src="https://picsum.photos/seed/lead/1200/675" alt="">
                </div>
                <figcaption class="text-xs muted mt-2">Farmers work in a paddy field in Bogura. Photo: DeshBarta</figcaption>
            </figure>
            <div class="prose-news mt-4">
                <p class="first-letter:font-serif first-letter:text-5xl first-letter:font-black first-letter:float-left first-letter:mr-2 first-letter:leading-none first-letter:text-[var(--brand)]">The government on Saturday unveiled a Tk 14,000 crore plan to modernise agriculture, aiming to bring 2.5 million farmers under smart irrigation and digital advisory services over the next five years.</p>
                <p>Officials said the initiative would be rolled out in phases, beginning with the northern districts where irrigation costs remain highest. Farmers will receive subsidised solar pumps and access to a mobile advisory service offering weather alerts and market prices.</p>
                <h2>Focus on climate resilience</h2>
                <p>Officials said the initiative would be rolled out in phases, beginning with the northern districts where irrigation costs remain highest. Farmers will receive subsidised solar pumps and access to a mobile advisory service offering weather alerts and market prices.</p>
                <blockquote>“This is not just about productivity. It is about making our farmers resilient to a changing climate,” the agriculture minister said.</blockquote>
                <p>Officials said the initiative would be rolled out in phases, beginning with the northern districts where irrigation costs remain highest. Farmers will receive subsidised solar pumps and access to a mobile advisory service offering weather alerts and market prices.</p>
                <div class="no-print my-6">
                    <p class="text-[10px] text-center muted tracking-widest uppercase mb-1">Advertisement</p>
                    <a href="#" class="flex h-28 items-center justify-center rounded-lg border border-dashed line muted text-sm bg-black/[.02]">728 × 90 · Your Ad Here</a>
                </div>
                <p>Officials said the initiative would be rolled out in phases, beginning with the northern districts where irrigation costs remain highest. Farmers will receive subsidised solar pumps and access to a mobile advisory service offering weather alerts and market prices.</p>
                <h2>What happens next</h2>
                <p>Officials said the initiative would be rolled out in phases, beginning with the northern districts where irrigation costs remain highest. Farmers will receive subsidised solar pumps and access to a mobile advisory service offering weather alerts and market prices.</p>
            </div>
            <div class="flex flex-wrap gap-2 mt-8">
                <a href="{{ route('tag.details') }}" class="px-3 py-1 rounded-full card text-xs">#Agriculture</a>
                <a href="{{ route('tag.details') }}" class="px-3 py-1 rounded-full card text-xs">#Budget</a>
                <a href="{{ route('tag.details') }}" class="px-3 py-1 rounded-full card text-xs">#Climate</a>
                <a href="{{ route('tag.details') }}" class="px-3 py-1 rounded-full card text-xs">#Farmers</a>
            </div>
            <a href="{{ route('author.details') }}" class="flex gap-4 card rounded-2xl p-5 mt-8">
                <img src="https://i.pravatar.cc/120?img=12" alt="" class="w-16 h-16 rounded-full">
                <div>
                    <p class="font-bold">Staff Correspondent</p>
                    <p class="text-sm muted mt-1">Covers agriculture, food security and rural economy for DeshBarta.</p>
                </div>
            </a>
            <section class="mt-10">
                <h2 class="sec-title">Related News</h2>
                <div class="grid sm:grid-cols-3 gap-5">
                    <article data-reveal>
                        <a href="{{ route('news.details') }}" class="group block">
                            <div class="img-wrap aspect-[16/9]">
                                <img loading="lazy" src="https://picsum.photos/seed/rel0/800/450" alt="">
                            </div>
                            <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Environment</span>
                            <h3 class="headline text-sm font-semibold mt-1">Experts call for stronger climate finance at COP31</h3>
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
                                <img loading="lazy" src="https://picsum.photos/seed/rel1/800/450" alt="">
                            </div>
                            <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Environment</span>
                            <h3 class="headline text-sm font-semibold mt-1">Tigers clinch thriller to level series against New Zealand</h3>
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
                                <img loading="lazy" src="https://picsum.photos/seed/rel2/800/450" alt="">
                            </div>
                            <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                            <h3 class="headline text-sm font-semibold mt-1">Remittance inflow hits record high in November</h3>
                            <div class="mt-1.5">
                                <span class="inline-flex items-center gap-1 text-xs muted">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg> 9h ago</span>
                            </div>
                        </a>
                    </article>
                </div>
            </section>
            <section class="mt-10 card rounded-2xl p-5 no-print">
                <h2 class="sec-title">Comments (3)</h2>
                <form data-comment class="space-y-3">
                    <textarea name="comment" required rows="3" placeholder="Write a respectful comment…" class="w-full border line rounded-lg p-3 bg-transparent text-sm"></textarea>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input name="name" required placeholder="Name" class="border line rounded-lg px-3 py-2 bg-transparent text-sm">
                        <input type="email" name="email" required placeholder="Email" class="border line rounded-lg px-3 py-2 bg-transparent text-sm">
                    </div>
                    <button class="bg-brand text-white rounded-lg px-5 py-2 text-sm font-semibold">Post Comment</button>
                </form>
                <ul class="mt-6 space-y-5">
                    <li class="flex gap-3">
                        <img src="https://i.pravatar.cc/60?img=30" class="w-10 h-10 rounded-full" alt="">
                        <div>
                            <p class="text-sm font-semibold">Rafiq <span class="text-xs muted font-normal">· 1h ago</span>
                            </p>
                            <p class="text-sm mt-1">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <img src="https://i.pravatar.cc/60?img=31" class="w-10 h-10 rounded-full" alt="">
                        <div>
                            <p class="text-sm font-semibold">Nusrat <span class="text-xs muted font-normal">· 2h ago</span>
                            </p>
                            <p class="text-sm mt-1">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <img src="https://i.pravatar.cc/60?img=32" class="w-10 h-10 rounded-full" alt="">
                        <div>
                            <p class="text-sm font-semibold">Tanvir <span class="text-xs muted font-normal">· 3h ago</span>
                            </p>
                            <p class="text-sm mt-1">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </div>
                    </li>
                </ul>
            </section>
        </article>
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
    <section class="mt-12">
        <h2 class="sec-title">More From DeshBarta</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <article data-reveal>
                <a href="{{ route('news.details') }}" class="group block">
                    <div class="img-wrap aspect-[16/9]">
                        <img loading="lazy" src="https://picsum.photos/seed/mf0/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Entertainment</span>
                    <h3 class="headline text-sm font-semibold mt-1">Flash floods hit northern districts, thousands stranded</h3>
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
                        <img loading="lazy" src="https://picsum.photos/seed/mf1/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Bangladesh</span>
                    <h3 class="headline text-sm font-semibold mt-1">Rooppur nuclear plant begins trial power supply</h3>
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
                        <img loading="lazy" src="https://picsum.photos/seed/mf2/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Health</span>
                    <h3 class="headline text-sm font-semibold mt-1">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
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
                        <img loading="lazy" src="https://picsum.photos/seed/mf3/800/450" alt="">
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-semibold uppercase tracking-wider brand">Lifestyle</span>
                    <h3 class="headline text-sm font-semibold mt-1">New textbooks to reach students by January 1</h3>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center gap-1 text-xs muted">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg> 3h ago</span>
                    </div>
                </a>
            </article>
        </div>
    </section>

@endsection
