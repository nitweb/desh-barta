@extends('frontend.dashboard')
@section('frontend_title', 'Search Results – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Search Results</span>
    </nav>
    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Search Results</h1>
    <form id="pageSearch" data-endpoint="{{ asset('assets/frontend/data/search.json') }}" class="flex gap-2 mt-6 max-w-2xl card rounded-xl p-1.5">
        <input id="pageQ" name="q" type="search" placeholder="Search news…" class="flex-1 min-w-0 px-3 py-2.5 bg-transparent outline-none">
        <button class="bg-brand text-white rounded-lg px-5 font-semibold">Search</button>
    </form>
    <p id="pageCount" class="mt-4 text-sm muted">
    </p>
    <div class="grid lg:grid-cols-12 gap-8 mt-4">
        <div class="lg:col-span-8">
            <div id="pageResults" class="grid gap-3">
            </div>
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
