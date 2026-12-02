@extends('admin.dashboard')
@section('admin_title', 'Analytics · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Analytics</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Analytics</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <select class="inp !w-auto">
                <option>Last 30 days</option>
                <option>Last 7 days</option>
                <option>This year</option>
            </select>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Users (30d)</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">1.24M</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-brand-soft brand">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21a7 7 0 0 1 14 0M17 4a4 4 0 0 1 0 8m5 9a7 7 0 0 0-4-6.3" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 8.2% <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Page Views</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">4.81M</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-sky-500/10 text-sky-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 11% <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Avg. Session</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">3m 42s</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-emerald-500/10 text-emerald-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 8v4l3 3" />
                        <circle cx="12" cy="12" r="9" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 12s <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Bounce Rate</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">41.2%</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-amber-500/10 text-amber-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20V10m6 10V4m6 16v-7m4 7H2" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-rose-600">▼ 1.4% <span class="muted">vs last week</span>
            </p>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6 mt-6">
        <section class="card rounded-2xl xl:col-span-2">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Page Views (30 days)</h2>
            </div>
            <div class="p-5">
                <svg viewBox="0 0 600 200" class="w-full h-56" preserveAspectRatio="none" role="img" aria-label="Traffic chart">
                    <defs>
                        <linearGradient id="g" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#9f1d2b" stop-opacity=".25" />
                            <stop offset="1" stop-color="#9f1d2b" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <line x1="0" x2="600" y1="50.0" y2="50.0" stroke="var(--line)" stroke-dasharray="4 4" />
                    <line x1="0" x2="600" y1="100.0" y2="100.0" stroke="var(--line)" stroke-dasharray="4 4" />
                    <line x1="0" x2="600" y1="150.0" y2="150.0" stroke="var(--line)" stroke-dasharray="4 4" />
                    <polygon points="0,200 0.0,18.2 20.7,67.5 41.4,45.5 62.1,63.6 82.8,63.6 103.4,22.1 124.1,76.6 144.8,41.6 165.5,119.5 186.2,24.7 206.9,113.0 227.6,119.5 248.3,61.0 269.0,80.5 289.7,18.2 310.3,46.8 331.0,72.7 351.7,24.7 372.4,23.4 393.1,70.1 413.8,93.5 434.5,62.3 455.2,92.2 475.9,70.1 496.6,61.0 517.2,23.4 537.9,79.2 558.6,72.7 579.3,59.7 600.0,105.2 600,200" fill="url(#g)" />
                    <polyline points="0.0,18.2 20.7,67.5 41.4,45.5 62.1,63.6 82.8,63.6 103.4,22.1 124.1,76.6 144.8,41.6 165.5,119.5 186.2,24.7 206.9,113.0 227.6,119.5 248.3,61.0 269.0,80.5 289.7,18.2 310.3,46.8 331.0,72.7 351.7,24.7 372.4,23.4 393.1,70.1 413.8,93.5 434.5,62.3 455.2,92.2 475.9,70.1 496.6,61.0 517.2,23.4 537.9,79.2 558.6,72.7 579.3,59.7 600.0,105.2" fill="none" stroke="var(--brand)" stroke-width="2.5" vector-effect="non-scaling-stroke" stroke-linejoin="round" />
                </svg>
            </div>
        </section>
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Devices</h2>
            </div>
            <div class="p-5">
                <div class="mb-4">
                    <div class="flex justify-between text-sm">
                        <span>📱 Mobile</span>
                        <b>78%</b>
                    </div>
                    <div class="h-2.5 rounded-full bg-black/5 dark:bg-white/10 mt-1.5">
                        <div class="h-full rounded-full bg-brand" style="width:78%">
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex justify-between text-sm">
                        <span>💻 Desktop</span>
                        <b>19%</b>
                    </div>
                    <div class="h-2.5 rounded-full bg-black/5 dark:bg-white/10 mt-1.5">
                        <div class="h-full rounded-full bg-brand" style="width:19%">
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex justify-between text-sm">
                        <span>📟 Tablet</span>
                        <b>3%</b>
                    </div>
                    <div class="h-2.5 rounded-full bg-black/5 dark:bg-white/10 mt-1.5">
                        <div class="h-full rounded-full bg-brand" style="width:3%">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="grid xl:grid-cols-2 gap-6 mt-6">
        <section class="card rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b line font-semibold">Top Posts</div>
            <div class="scroll-x">
                <table id="tp" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Views</th>
                            <th>Avg. time</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="text-sm font-medium line-clamp-1 max-w-sm">Govt unveils Tk 14,000cr plan to modernise agriculture</span>
                            </td>
                            <td>26k</td>
                            <td>5m 53s</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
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
                                <span class="text-sm font-medium line-clamp-1 max-w-sm">Dhaka metro rail extends service hours</span>
                            </td>
                            <td>53k</td>
                            <td>3m 42s</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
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
                                <span class="text-sm font-medium line-clamp-1 max-w-sm">Bangladesh, Singapore sign MoU on carbon market</span>
                            </td>
                            <td>76k</td>
                            <td>3m 25s</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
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
                                <span class="text-sm font-medium line-clamp-1 max-w-sm">Exports to EU rise 12% despite slowdown</span>
                            </td>
                            <td>103k</td>
                            <td>2m 53s</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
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
                                <span class="text-sm font-medium line-clamp-1 max-w-sm">Flash floods hit northern districts</span>
                            </td>
                            <td>131k</td>
                            <td>1m 16s</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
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
                                <span class="text-sm font-medium line-clamp-1 max-w-sm">Tigers clinch thriller against New Zealand</span>
                            </td>
                            <td>173k</td>
                            <td>3m 31s</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4L19 9l-4-4L4 16z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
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
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Top Locations</h2>
            </div>
            <div class="p-5">
                <div class="flex justify-between py-2.5 border-b line last:border-0 text-sm">
                    <span>🇧🇩 Dhaka</span>
                    <b class="tabular-nums">48%</b>
                </div>
                <div class="flex justify-between py-2.5 border-b line last:border-0 text-sm">
                    <span>🇧🇩 Chattogram</span>
                    <b class="tabular-nums">14%</b>
                </div>
                <div class="flex justify-between py-2.5 border-b line last:border-0 text-sm">
                    <span>🇺🇸 United States</span>
                    <b class="tabular-nums">7%</b>
                </div>
                <div class="flex justify-between py-2.5 border-b line last:border-0 text-sm">
                    <span>🇬🇧 United Kingdom</span>
                    <b class="tabular-nums">5%</b>
                </div>
                <div class="flex justify-between py-2.5 border-b line last:border-0 text-sm">
                    <span>🇸🇦 Saudi Arabia</span>
                    <b class="tabular-nums">4%</b>
                </div>
                <div class="flex justify-between py-2.5 border-b line last:border-0 text-sm">
                    <span>🇦🇪 UAE</span>
                    <b class="tabular-nums">3%</b>
                </div>
            </div>
        </section>
    </div>

@endsection
