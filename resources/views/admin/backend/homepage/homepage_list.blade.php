@extends('admin.dashboard')
@section('admin_title', 'Homepage Layout · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Homepage Layout</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Homepage Layout</h1>
            <p class="text-sm muted mt-1">Control which sections appear on the homepage, their order and how many posts each shows.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('home') }}" class="btn btn-ghost" target="_blank">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>Preview</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Homepage Sections <span class='muted text-xs font-normal'>(drag to reorder)</span>
                    </h2>
                </div>
                <div class="p-5">
                    <ul data-sortable class="space-y-2">
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Breaking Ticker</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="4" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Trending Tags</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="4" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Hero / Lead Story</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="5" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Latest News Grid</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="8" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Bangladesh</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="6" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">News in Your Area</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="6" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Business</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="5" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">World</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="4" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Opinion & Analysis</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="6" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Politics / Sports / Entertainment / Tech</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="6" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Video Gallery</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="6" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Education / Health / Environment</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="5" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Photo Gallery</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="8" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">Lifestyle</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="8" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                        <li draggable="true" class="flex flex-wrap items-center gap-3 border line rounded-xl px-3 py-3 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="font-medium text-sm flex-1 min-w-[160px]">In Case You Missed It</span>
                            <select class="inp !w-36 !py-1.5 text-xs">
                                <option>Auto: latest</option>
                                <option>Manual pick</option>
                                <option>Most read</option>
                            </select>
                            <input type="number" value="8" class="inp !w-16 !py-1.5 text-xs" aria-label="Posts count">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
        <div class="space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Pin Lead Story</h2>
                </div>
                <div class="p-5">
                    <div>
                        <label class="lbl">Lead story</label>
                        <select class="inp">
                            <option>Govt unveils Tk 14,000cr plan to modernise agriculture</option>
                            <option>Dhaka metro rail extends service hours</option>
                            <option>Bangladesh, Singapore sign MoU on carbon market</option>
                            <option>Exports to EU rise 12% despite slowdown</option>
                            <option>Flash floods hit northern districts</option>
                            <option>Tigers clinch thriller against New Zealand</option>
                        </select>
                    </div>
                    <div class="mt-3">
                        <div>
                            <label class="lbl">Secondary stories (2)</label>
                            <select class="inp">
                                <option>Bangladesh, Singapore sign MoU on carbon market</option>
                                <option>Exports to EU rise 12% despite slowdown</option>
                                <option>Flash floods hit northern districts</option>
                                <option>Tigers clinch thriller against New Zealand</option>
                                <option>Remittance inflow hits record high</option>
                                <option>Experts call for stronger climate finance</option>
                            </select>
                        </div>
                    </div>
                    <button data-toast="Lead updated" class="btn btn-primary w-full mt-4">Update Hero</button>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Sidebar Widgets</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Latest / Most Read tabs</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Prayer Schedule</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Weather</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">E-Paper</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Live Market Prices</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">BDT Exchange Rates</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Online Poll</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Newsletter</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Archive picker</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
            </section>
            <button data-toast="Homepage layout saved" class="btn btn-primary w-full !py-3">Save Layout</button>
        </div>
    </div>

@endsection
