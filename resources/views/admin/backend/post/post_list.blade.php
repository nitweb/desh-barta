@extends('admin.dashboard')
@section('admin_title', 'All Posts · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>All Posts</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">All Posts</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="#" class="btn btn-ghost" data-toast="Export started">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                </svg>Export CSV</a>
            <a href="{{ route('admin.post.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden">
        <div class="flex gap-5 px-5 border-b line text-sm overflow-x-auto">
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-[var(--brand)] brand font-semibold">All <span class="text-xs">(1,248)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Published <span class="text-xs">(1,102)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Drafts <span class="text-xs">(86)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Scheduled <span class="text-xs">(14)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Pending Review <span class="text-xs">(32)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Trash <span class="text-xs">(14)</span>
            </a>
        </div>
        <div class="flex flex-col md:flex-row gap-3 p-4 border-b line">
            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input data-table-search="postTbl" type="search" placeholder="Search…" class="inp !pl-9">
            </div>
            <div class="grid grid-cols-2 md:flex gap-2">
                <select class="inp md:w-40">
                    <option>All Categories</option>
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
                <select class="inp md:w-40">
                    <option>All Authors</option>
                    <option>Staff Correspondent</option>
                    <option>Online Desk</option>
                    <option>Sports Desk</option>
                    <option>Business Desk</option>
                    <option>A. Rahman</option>
                </select>
                <select class="inp md:w-40">
                    <option>All Dates</option>
                    <option>Today</option>
                    <option>This week</option>
                    <option>This month</option>
                </select>
            </div>
        </div>
        <div id="bulkBar" class="hidden flex items-center gap-3 px-4 py-2.5 bg-brand-soft text-sm">
            <b id="bulkCount">0</b> selected<select class="inp !w-auto !py-1.5">
                <option>Bulk actions</option>
                <option>Publish</option>
                <option>Move to draft</option>
                <option>Delete</option>
            </select>
            <button data-toast="Bulk action applied" class="btn btn-primary !py-1.5">Apply</button>
        </div>
        <div class="scroll-x">
            <table id="postTbl" class="tbl min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-10">
                            <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                        </th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p0/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Govt unveils Tk 14,000cr plan to modernise agriculture</a>
                                    <p class="text-[11px] muted">⭐ Featured · ID #2048</p>
                                </div>
                            </div>
                        </td>
                        <td>Bangladesh</td>
                        <td>Staff Correspondent</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>42,081</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>3:24 PM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p1/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Dhaka metro rail extends service hours</a>
                                    <p class="text-[11px] muted">🔴 Breaking · ID #2047</p>
                                </div>
                            </div>
                        </td>
                        <td>Politics</td>
                        <td>Online Desk</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>41,806</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>3:43 AM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p2/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Bangladesh, Singapore sign MoU on carbon market</a>
                                    <p class="text-[11px] muted">ID #2046</p>
                                </div>
                            </div>
                        </td>
                        <td>Business</td>
                        <td>Sports Desk</td>
                        <td>
                            <span class="badge b-blue">● Scheduled</span>
                        </td>
                        <td>25,754</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>12:10 PM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p3/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Exports to EU rise 12% despite slowdown</a>
                                    <p class="text-[11px] muted">ID #2045</p>
                                </div>
                            </div>
                        </td>
                        <td>World</td>
                        <td>Business Desk</td>
                        <td>
                            <span class="badge b-gray">● Pending</span>
                        </td>
                        <td>44,201</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>2:20 AM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p4/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Flash floods hit northern districts</a>
                                    <p class="text-[11px] muted">⭐ Featured · ID #2044</p>
                                </div>
                            </div>
                        </td>
                        <td>Sports</td>
                        <td>A. Rahman</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>38,938</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>1:29 PM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p5/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Tigers clinch thriller against New Zealand</a>
                                    <p class="text-[11px] muted">ID #2043</p>
                                </div>
                            </div>
                        </td>
                        <td>Entertainment</td>
                        <td>Staff Correspondent</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>2,232</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>5:40 AM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p6/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Remittance inflow hits record high</a>
                                    <p class="text-[11px] muted">🔴 Breaking · ID #2042</p>
                                </div>
                            </div>
                        </td>
                        <td>Opinion</td>
                        <td>Online Desk</td>
                        <td>
                            <span class="badge b-blue">● Scheduled</span>
                        </td>
                        <td>39,177</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>12:34 PM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p7/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Experts call for stronger climate finance</a>
                                    <p class="text-[11px] muted">ID #2041</p>
                                </div>
                            </div>
                        </td>
                        <td>Tech</td>
                        <td>Sports Desk</td>
                        <td>
                            <span class="badge b-gray">● Pending</span>
                        </td>
                        <td>47,001</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>7:35 AM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p8/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Tech startups draw $90m investment</a>
                                    <p class="text-[11px] muted">⭐ Featured · ID #2040</p>
                                </div>
                            </div>
                        </td>
                        <td>Lifestyle</td>
                        <td>Business Desk</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>47,918</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>10:38 PM</span>
                        </td>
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
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p9/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Dengue cases decline as winter sets in</a>
                                    <p class="text-[11px] muted">ID #2039</p>
                                </div>
                            </div>
                        </td>
                        <td>Education</td>
                        <td>A. Rahman</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>8,991</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>6:16 AM</span>
                        </td>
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
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-t line text-sm">
            <p class="muted">Showing 1–10 of 1,248</p>
            <div class="flex gap-1">
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg border line">‹</a>
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg bg-brand text-white">1</a>
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg border line">2</a>
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg border line">3</a>
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg border line">…</a>
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg border line">125</a>
                <a href="#" class="min-w-8 h-8 px-2.5 grid place-items-center rounded-lg border line">›</a>
            </div>
        </div>
    </section>

@endsection
