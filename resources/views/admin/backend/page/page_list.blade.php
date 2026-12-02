@extends('admin.dashboard')
@section('admin_title', 'Pages · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Pages</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Pages</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.page.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Page</a>
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden">
        <div class="flex flex-col md:flex-row gap-3 p-4 border-b line">
            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input data-table-search="pgTbl" type="search" placeholder="Search…" class="inp !pl-9">
            </div>
            <div class="grid grid-cols-2 md:flex gap-2">
                <select class="inp md:w-40">
                    <option>All Status</option>
                    <option>Published</option>
                    <option>Draft</option>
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
            <table id="pgTbl" class="tbl min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-10">
                            <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                        </th>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Template</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <b>About Us</b>
                        </td>
                        <td>
                            <code class="text-xs">/about-us</code>
                        </td>
                        <td>Full width</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Contact</b>
                        </td>
                        <td>
                            <code class="text-xs">/contact</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Advertise</b>
                        </td>
                        <td>
                            <code class="text-xs">/advertise</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Privacy Policy</b>
                        </td>
                        <td>
                            <code class="text-xs">/privacy-policy</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Terms of Use</b>
                        </td>
                        <td>
                            <code class="text-xs">/terms-of-use</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Careers</b>
                        </td>
                        <td>
                            <code class="text-xs">/careers</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Editorial Policy</b>
                        </td>
                        <td>
                            <code class="text-xs">/editorial-policy</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <b>Corrections</b>
                        </td>
                        <td>
                            <code class="text-xs">/corrections</code>
                        </td>
                        <td>Default</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>20 Nov 2026</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.page.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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

@endsection
