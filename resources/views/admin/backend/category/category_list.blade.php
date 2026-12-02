@extends('admin.dashboard')
@section('admin_title', 'Categories · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Categories</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Categories</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.category.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Category</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Quick Add Category</h2>
            </div>
            <div class="p-5">
                <form data-demo="Category saved" class="space-y-4">
                    <div>
                        <label class="lbl">Name *</label>
                        <input type="text" class="inp" placeholder="e.g. Sports" value="">
                    </div>
                    <div>
                        <label class="lbl">Slug</label>
                        <input type="text" class="inp" placeholder="sports" value="">
                    </div>
                    <div>
                        <label class="lbl">Parent Category</label>
                        <select class="inp">
                            <option>None</option>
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
                        <label class="lbl">Description</label>
                        <textarea rows="3" class="inp" placeholder=""></textarea>
                    </div>
                    <div>
                        <label class="lbl">Color</label>
                        <input type="color" value="#9f1d2b" class="inp !p-1 h-10">
                    </div>
                    <div>
                        <label class="lbl">Meta Title</label>
                        <input type="text" class="inp" placeholder="" value="">
                    </div>
                    <div>
                        <label class="lbl">Meta Description</label>
                        <textarea rows="2" class="inp" placeholder=""></textarea>
                    </div>
                    <div class="rounded-xl border line px-4">
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Show in main menu</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Show on homepage</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    <button class="btn btn-primary w-full">Save Category</button>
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
                    <input data-table-search="catTbl" type="search" placeholder="Search…" class="inp !pl-9">
                </div>
                <div class="grid grid-cols-2 md:flex gap-2">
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
                <table id="catTbl" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                            </th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Parent</th>
                            <th>Posts</th>
                            <th>Active</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>
                                <b>Bangladesh</b>
                                <p class="text-[11px] muted">— Dhaka, Chattogram</p>
                            </td>
                            <td>
                                <code class="text-xs">/bangladesh</code>
                            </td>
                            <td>—</td>
                            <td>667</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Politics</b>
                            </td>
                            <td>
                                <code class="text-xs">/politics</code>
                            </td>
                            <td>—</td>
                            <td>2,307</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Business</b>
                            </td>
                            <td>
                                <code class="text-xs">/business</code>
                            </td>
                            <td>—</td>
                            <td>8,188</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>World</b>
                            </td>
                            <td>
                                <code class="text-xs">/world</code>
                            </td>
                            <td>—</td>
                            <td>3,635</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Sports</b>
                            </td>
                            <td>
                                <code class="text-xs">/sports</code>
                            </td>
                            <td>—</td>
                            <td>4,306</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Entertainment</b>
                            </td>
                            <td>
                                <code class="text-xs">/entertainment</code>
                            </td>
                            <td>—</td>
                            <td>7,226</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Opinion</b>
                            </td>
                            <td>
                                <code class="text-xs">/opinion</code>
                            </td>
                            <td>—</td>
                            <td>5,012</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Tech</b>
                            </td>
                            <td>
                                <code class="text-xs">/tech</code>
                            </td>
                            <td>—</td>
                            <td>6,980</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Lifestyle</b>
                            </td>
                            <td>
                                <code class="text-xs">/lifestyle</code>
                            </td>
                            <td>Bangladesh</td>
                            <td>8,390</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Education</b>
                            </td>
                            <td>
                                <code class="text-xs">/education</code>
                            </td>
                            <td>Bangladesh</td>
                            <td>6,402</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Health</b>
                            </td>
                            <td>
                                <code class="text-xs">/health</code>
                            </td>
                            <td>Bangladesh</td>
                            <td>5,829</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b>Environment</b>
                            </td>
                            <td>
                                <code class="text-xs">/environment</code>
                            </td>
                            <td>Bangladesh</td>
                            <td>8,830</td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.category.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
