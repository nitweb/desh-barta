@extends('admin.dashboard')
@section('admin_title', 'Advertisements · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Advertisements</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Advertisements</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.ad.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>New Ad</a>
        </div>
    </div>
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Active Campaigns</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">14</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-brand-soft brand">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="6" width="20" height="12" rx="2" />
                        <path d="M7 15l2-6 2 6m-3.5-2h3M14 9v6h2a3 3 0 0 0 0-6z" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 2 <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Impressions (30d)</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">8.4M</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-sky-500/10 text-sky-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 9% <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Avg. CTR</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">1.84%</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-amber-500/10 text-amber-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20V10m6 10V4m6 16v-7m4 7H2" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-rose-600">▼ 0.2% <span class="muted">vs last week</span>
            </p>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">New Ad</h2>
            </div>
            <div class="p-5">
                <form data-demo="Ad saved" class="space-y-4">
                    <div>
                        <label class="lbl">Ad name</label>
                        <input type="text" class="inp" placeholder="e.g. Walton AC – Winter" value="">
                    </div>
                    <div>
                        <label class="lbl">Placement</label>
                        <select class="inp">
                            <option>Header Leaderboard (728×90)</option>
                            <option>Homepage Below Hero (970×90)</option>
                            <option>Sidebar Top (300×250)</option>
                            <option>Sidebar Sticky (300×600)</option>
                            <option>In-Article (Responsive)</option>
                            <option>Mobile Sticky Footer (320×50)</option>
                            <option>Popup / Interstitial (600×400)</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Type</label>
                        <select class="inp">
                            <option>Image banner</option>
                            <option>HTML / Script (AdSense)</option>
                            <option>Video</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Banner image</label>
                        <input type="file" accept="image/*" class="inp">
                    </div>
                    <div>
                        <label class="lbl">Target URL</label>
                        <input type="text" class="inp" placeholder="https://" value="">
                    </div>
                    <div>
                        <label class="lbl">Ad code (optional)</label>
                        <textarea rows="3" class="inp" placeholder="<script>…</script>"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="lbl">Start</label>
                            <input type="date" class="inp">
                        </div>
                        <div>
                            <label class="lbl">End</label>
                            <input type="date" class="inp">
                        </div>
                    </div>
                    <div>
                        <label class="lbl">Show on</label>
                        <select class="inp">
                            <option>All devices</option>
                            <option>Desktop only</option>
                            <option>Mobile only</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-full">Save Ad</button>
                </form>
            </div>
        </section>
        <section class="card rounded-2xl xl:col-span-2 overflow-hidden">
            <div class="scroll-x">
                <table id="adTbl" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th>Ad / Placement</th>
                            <th>Size</th>
                            <th>Impr.</th>
                            <th>Clicks</th>
                            <th>Active</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <b class="text-sm">Walton AC</b>
                                <p class="text-[11px] muted">Header Leaderboard</p>
                            </td>
                            <td>728×90</td>
                            <td>685k</td>
                            <td>17k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-sm">Robi 5G</b>
                                <p class="text-[11px] muted">Homepage Below Hero</p>
                            </td>
                            <td>970×90</td>
                            <td>327k</td>
                            <td>14k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-sm">BRAC Bank</b>
                                <p class="text-[11px] muted">Sidebar Top</p>
                            </td>
                            <td>300×250</td>
                            <td>699k</td>
                            <td>8k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-sm">Daraz Sale</b>
                                <p class="text-[11px] muted">Sidebar Sticky</p>
                            </td>
                            <td>300×600</td>
                            <td>358k</td>
                            <td>14k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-sm">Grameenphone</b>
                                <p class="text-[11px] muted">In-Article</p>
                            </td>
                            <td>Responsive</td>
                            <td>314k</td>
                            <td>17k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-sm">bKash</b>
                                <p class="text-[11px] muted">Mobile Sticky Footer</p>
                            </td>
                            <td>320×50</td>
                            <td>360k</td>
                            <td>18k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-sm">AdSense</b>
                                <p class="text-[11px] muted">Popup / Interstitial</p>
                            </td>
                            <td>600×400</td>
                            <td>397k</td>
                            <td>1k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.ad.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

@endsection
