@extends('admin.dashboard')
@section('admin_title', 'Tags · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Tags</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Tags</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.tag.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Tag</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Add Tag</h2>
            </div>
            <div class="p-5">
                <form data-demo="Tag saved" class="space-y-4">
                    <div>
                        <label class="lbl">Name</label>
                        <input type="text" class="inp" placeholder="" value="">
                    </div>
                    <div>
                        <label class="lbl">Slug</label>
                        <input type="text" class="inp" placeholder="" value="">
                    </div>
                    <div>
                        <label class="lbl">Description</label>
                        <textarea rows="3" class="inp" placeholder=""></textarea>
                    </div>
                    <button class="btn btn-primary w-full">Save Tag</button>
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
                    <input data-table-search="tagTbl" type="search" placeholder="Search…" class="inp !pl-9">
                </div>
                <div class="grid grid-cols-2 md:flex gap-2">
                    <select class="inp md:w-40">
                        <option>Sort: Most used</option>
                        <option>A–Z</option>
                        <option>Newest</option>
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
                <table id="tagTbl" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                            </th>
                            <th>Tag</th>
                            <th>Slug</th>
                            <th>Posts</th>
                            <th>Trending</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <b>#Election</b>
                            </td>
                            <td>
                                <code class="text-xs">election</code>
                            </td>
                            <td>422</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Budget 2027</b>
                            </td>
                            <td>
                                <code class="text-xs">budget-2027</code>
                            </td>
                            <td>242</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Cricket</b>
                            </td>
                            <td>
                                <code class="text-xs">cricket</code>
                            </td>
                            <td>349</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Dengue</b>
                            </td>
                            <td>
                                <code class="text-xs">dengue</code>
                            </td>
                            <td>34</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Metro Rail</b>
                            </td>
                            <td>
                                <code class="text-xs">metro-rail</code>
                            </td>
                            <td>291</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#COP31</b>
                            </td>
                            <td>
                                <code class="text-xs">cop31</code>
                            </td>
                            <td>172</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Rohingya</b>
                            </td>
                            <td>
                                <code class="text-xs">rohingya</code>
                            </td>
                            <td>339</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Gold Price</b>
                            </td>
                            <td>
                                <code class="text-xs">gold-price</code>
                            </td>
                            <td>559</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Padma Bridge</b>
                            </td>
                            <td>
                                <code class="text-xs">padma-bridge</code>
                            </td>
                            <td>590</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Remittance</b>
                            </td>
                            <td>
                                <code class="text-xs">remittance</code>
                            </td>
                            <td>587</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Climate</b>
                            </td>
                            <td>
                                <code class="text-xs">climate</code>
                            </td>
                            <td>111</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>#Startups</b>
                            </td>
                            <td>
                                <code class="text-xs">startups</code>
                            </td>
                            <td>221</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.tag.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
