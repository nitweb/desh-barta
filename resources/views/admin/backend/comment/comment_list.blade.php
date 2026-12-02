@extends('admin.dashboard')
@section('admin_title', 'Comments · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Comments</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Comments</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.setting.list') }}" class="btn btn-ghost">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                </svg>Settings</a>
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden">
        <div class="flex gap-5 px-5 border-b line text-sm overflow-x-auto">
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-[var(--brand)] brand font-semibold">All <span class="text-xs">(1,248)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Approved <span class="text-xs">(1,102)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Pending <span class="text-xs">(86)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Spam <span class="text-xs">(14)</span>
            </a>
            <a href="#" class="py-3.5 border-b-2 whitespace-nowrap border-transparent muted">Reported <span class="text-xs">(32)</span>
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
                <input data-table-search="cmTbl" type="search" placeholder="Search…" class="inp !pl-9">
            </div>
            <div class="grid grid-cols-2 md:flex gap-2">
                <select class="inp md:w-40">
                    <option>All Posts</option>
                    <option>Govt unveils Tk 14,000cr plan to modernise agriculture</option>
                    <option>Dhaka metro rail extends service hours</option>
                    <option>Bangladesh, Singapore sign MoU on carbon market</option>
                    <option>Exports to EU rise 12% despite slowdown</option>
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
            <table id="cmTbl" class="tbl min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-10">
                            <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                        </th>
                        <th>Author</th>
                        <th>Comment</th>
                        <th>In Response To</th>
                        <th>Status</th>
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=20" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Rafiq</b>
                                    <p class="text-[11px] muted">user0@mail.com · 103.4.0.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Govt unveils Tk 14,000cr plan to modernise agriculture</a>
                        </td>
                        <td>
                            <span class="badge b-amber">Pending</span>
                        </td>
                        <td>
                            <span class="text-xs muted">1h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=21" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Nusrat</b>
                                    <p class="text-[11px] muted">user1@mail.com · 103.4.1.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Dhaka metro rail extends service hours</a>
                        </td>
                        <td>
                            <span class="badge b-green">Approved</span>
                        </td>
                        <td>
                            <span class="text-xs muted">2h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=22" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Tanvir</b>
                                    <p class="text-[11px] muted">user2@mail.com · 103.4.2.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Bangladesh, Singapore sign MoU on carbon market</a>
                        </td>
                        <td>
                            <span class="badge b-red">Spam</span>
                        </td>
                        <td>
                            <span class="text-xs muted">3h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=23" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Farzana</b>
                                    <p class="text-[11px] muted">user3@mail.com · 103.4.3.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Exports to EU rise 12% despite slowdown</a>
                        </td>
                        <td>
                            <span class="badge b-amber">Pending</span>
                        </td>
                        <td>
                            <span class="text-xs muted">4h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=24" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Sabbir</b>
                                    <p class="text-[11px] muted">user4@mail.com · 103.4.4.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Flash floods hit northern districts</a>
                        </td>
                        <td>
                            <span class="badge b-green">Approved</span>
                        </td>
                        <td>
                            <span class="text-xs muted">5h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=25" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Rafiq</b>
                                    <p class="text-[11px] muted">user5@mail.com · 103.4.5.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Tigers clinch thriller against New Zealand</a>
                        </td>
                        <td>
                            <span class="badge b-red">Spam</span>
                        </td>
                        <td>
                            <span class="text-xs muted">6h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=26" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Nusrat</b>
                                    <p class="text-[11px] muted">user6@mail.com · 103.4.6.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Remittance inflow hits record high</a>
                        </td>
                        <td>
                            <span class="badge b-amber">Pending</span>
                        </td>
                        <td>
                            <span class="text-xs muted">7h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/60?img=27" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Tanvir</b>
                                    <p class="text-[11px] muted">user7@mail.com · 103.4.7.12</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="max-w-xs text-sm">Great initiative. Hope implementation reaches remote char areas too.</p>
                        </td>
                        <td>
                            <a href="#" class="text-xs brand line-clamp-2 max-w-[180px]">Experts call for stronger climate finance</a>
                        </td>
                        <td>
                            <span class="badge b-green">Approved</span>
                        </td>
                        <td>
                            <span class="text-xs muted">8h ago</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.comment.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
