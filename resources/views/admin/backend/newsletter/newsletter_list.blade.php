@extends('admin.dashboard')
@section('admin_title', 'Newsletter · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Newsletter</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Newsletter</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="#" class="btn btn-ghost" data-toast="Export started">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                </svg>Export</a>
            <a href="{{ route('admin.subscriber.add') }}" class="btn btn-ghost">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Subscriber</a>
            <a href="{{ route('admin.campaign.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>New Campaign</a>
        </div>
    </div>
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Subscribers</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">48,210</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-brand-soft brand">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21a7 7 0 0 1 14 0M17 4a4 4 0 0 1 0 8m5 9a7 7 0 0 0-4-6.3" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 1,204 <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Open Rate</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">38.6%</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-emerald-500/10 text-emerald-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="m3 7 9 6 9-6" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-emerald-600">▲ 2.1% <span class="muted">vs last week</span>
            </p>
        </div>
        <div class="card rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs muted font-medium">Unsubscribes (30d)</p>
                    <p class="text-2xl font-bold mt-1.5 tabular-nums">312</p>
                </div>
                <span class="w-11 h-11 rounded-xl grid place-items-center bg-rose-500/10 text-rose-600">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 17l-5-5 5-5M5 12h11" />
                    </svg></span>
            </div>
            <p class="text-xs mt-3 text-rose-600">▼ 40 <span class="muted">vs last week</span>
            </p>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Send Campaign</h2>
            </div>
            <div class="p-5">
                <form data-demo="Campaign scheduled" class="space-y-4">
                    <div>
                        <label class="lbl">Subject</label>
                        <input type="text" class="inp" placeholder="Morning Briefing – 28 Nov" value="">
                    </div>
                    <div>
                        <label class="lbl">Template</label>
                        <select class="inp">
                            <option>Morning Briefing (auto top 10)</option>
                            <option>Breaking Alert</option>
                            <option>Weekly Digest</option>
                            <option>Custom</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Audience</label>
                        <select class="inp">
                            <option>All subscribers</option>
                            <option>Business list</option>
                            <option>Sports list</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Send at</label>
                        <input type="datetime-local" class="inp">
                    </div>
                    <button class="btn btn-primary w-full">Schedule</button>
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
                    <input data-table-search="nlTbl" type="search" placeholder="Search…" class="inp !pl-9">
                </div>
                <div class="grid grid-cols-2 md:flex gap-2">
                    <select class="inp md:w-40">
                        <option>All</option>
                        <option>Active</option>
                        <option>Unsubscribed</option>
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
                <table id="nlTbl" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                            </th>
                            <th>Email</th>
                            <th>Lists</th>
                            <th>Status</th>
                            <th>Subscribed</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="checkbox" class="accent-[#9f1d2b]">
                            </td>
                            <td>reader0@gmail.com</td>
                            <td>Morning</td>
                            <td>
                                <span class="badge b-gray">Unsubscribed</span>
                            </td>
                            <td>20 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader1@gmail.com</td>
                            <td>Morning, Sports</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>21 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader2@gmail.com</td>
                            <td>Morning</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>22 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader3@gmail.com</td>
                            <td>Morning, Sports</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>23 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader4@gmail.com</td>
                            <td>Morning</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>24 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader5@gmail.com</td>
                            <td>Morning, Sports</td>
                            <td>
                                <span class="badge b-gray">Unsubscribed</span>
                            </td>
                            <td>25 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader6@gmail.com</td>
                            <td>Morning</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>26 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <td>reader7@gmail.com</td>
                            <td>Morning, Sports</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>27 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.subscriber.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
    </div>

@endsection
