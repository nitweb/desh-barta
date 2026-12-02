@extends('admin.dashboard')
@section('admin_title', 'Videos · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Videos</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Videos</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.video.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Video</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Add Video</h2>
            </div>
            <div class="p-5">
                <form data-demo="Video saved" class="space-y-4">
                    <div>
                        <label class="lbl">Title</label>
                        <input type="text" class="inp" placeholder="" value="">
                    </div>
                    <div>
                        <label class="lbl">YouTube / Facebook URL</label>
                        <input type="text" class="inp" placeholder="https://" value="">
                    </div>
                    <div>
                        <label class="lbl">Category</label>
                        <select class="inp">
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
                    </div>
                    <div>
                        <label class="lbl">Duration</label>
                        <input type="text" class="inp" placeholder="03:45" value="">
                    </div>
                    <div>
                        <label class="lbl">Thumbnail</label>
                        <input type="file" class="inp">
                    </div>
                    <div>
                        <label class="lbl">Description</label>
                        <textarea rows="3" class="inp" placeholder=""></textarea>
                    </div>
                    <div class="rounded-xl border line px-4">
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Featured on homepage</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    <button class="btn btn-primary w-full">Save Video</button>
                </form>
            </div>
        </section>
        <section class="card rounded-2xl xl:col-span-2 overflow-hidden">
            <div class="flex flex-col md:flex-row gap-3 p-4 border-b line">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input data-table-search="vTbl" type="search" placeholder="Search…" class="inp !pl-9">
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
                <table id="vTbl" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                            </th>
                            <th>Video</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Featured</th>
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
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v0/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Govt unveils Tk 14,000cr plan to modernise agriculture</b>
                                </div>
                            </td>
                            <td>Bangladesh</td>
                            <td>54k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v1/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Dhaka metro rail extends service hours</b>
                                </div>
                            </td>
                            <td>Politics</td>
                            <td>16k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v2/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Bangladesh, Singapore sign MoU on carbon market</b>
                                </div>
                            </td>
                            <td>Business</td>
                            <td>6k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v3/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Exports to EU rise 12% despite slowdown</b>
                                </div>
                            </td>
                            <td>World</td>
                            <td>78k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v4/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Flash floods hit northern districts</b>
                                </div>
                            </td>
                            <td>Sports</td>
                            <td>79k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v5/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Tigers clinch thriller against New Zealand</b>
                                </div>
                            </td>
                            <td>Entertainment</td>
                            <td>6k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[240px]">
                                    <div class="relative">
                                        <img src="https://picsum.photos/seed/v6/120/68" class="w-20 h-12 rounded-md object-cover bg-[#e7e2d8]" alt="">
                                        <span class="absolute inset-0 grid place-items-center text-white text-xs">▶</span>
                                    </div>
                                    <b class="text-sm line-clamp-2">Remittance inflow hits record high</b>
                                </div>
                            </td>
                            <td>Bangladesh</td>
                            <td>49k</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.video.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
