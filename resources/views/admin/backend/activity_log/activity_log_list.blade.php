@extends('admin.dashboard')
@section('admin_title', 'Activity Log · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Activity Log</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Activity Log</h1>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden">
        <div class="flex flex-col md:flex-row gap-3 p-4 border-b line">
            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input data-table-search="alTbl" type="search" placeholder="Search…" class="inp !pl-9">
            </div>
            <div class="grid grid-cols-2 md:flex gap-2">
                <select class="inp md:w-40">
                    <option>All Users</option>
                    <option>A. Rahman</option>
                    <option>Online Desk</option>
                </select>
                <select class="inp md:w-40">
                    <option>All Actions</option>
                    <option>Created</option>
                    <option>Updated</option>
                    <option>Deleted</option>
                    <option>Login</option>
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
            <table id="alTbl" class="tbl min-w-[720px]">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Item</th>
                        <th>IP</th>
                        <th>Time</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <b class="text-sm">Staff Correspondent</b>
                        </td>
                        <td>
                            <span class="badge b-green">Created</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Govt unveils Tk 14,000cr plan to modernise agriculture</span>
                        </td>
                        <td>103.4.0.12</td>
                        <td>2 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Online Desk</b>
                        </td>
                        <td>
                            <span class="badge b-blue">Updated</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Dhaka metro rail extends service hours</span>
                        </td>
                        <td>103.4.1.12</td>
                        <td>9 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Sports Desk</b>
                        </td>
                        <td>
                            <span class="badge b-red">Deleted</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Bangladesh, Singapore sign MoU on carbon market</span>
                        </td>
                        <td>103.4.2.12</td>
                        <td>16 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Business Desk</b>
                        </td>
                        <td>
                            <span class="badge b-gray">Login</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Exports to EU rise 12% despite slowdown</span>
                        </td>
                        <td>103.4.3.12</td>
                        <td>23 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">A. Rahman</b>
                        </td>
                        <td>
                            <span class="badge b-green">Created</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Flash floods hit northern districts</span>
                        </td>
                        <td>103.4.4.12</td>
                        <td>30 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Staff Correspondent</b>
                        </td>
                        <td>
                            <span class="badge b-blue">Updated</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Tigers clinch thriller against New Zealand</span>
                        </td>
                        <td>103.4.5.12</td>
                        <td>37 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Online Desk</b>
                        </td>
                        <td>
                            <span class="badge b-red">Deleted</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Remittance inflow hits record high</span>
                        </td>
                        <td>103.4.6.12</td>
                        <td>44 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Sports Desk</b>
                        </td>
                        <td>
                            <span class="badge b-gray">Login</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Experts call for stronger climate finance</span>
                        </td>
                        <td>103.4.7.12</td>
                        <td>51 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">Business Desk</b>
                        </td>
                        <td>
                            <span class="badge b-green">Created</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Tech startups draw $90m investment</span>
                        </td>
                        <td>103.4.8.12</td>
                        <td>58 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="text-sm">A. Rahman</b>
                        </td>
                        <td>
                            <span class="badge b-blue">Updated</span>
                        </td>
                        <td>
                            <span class="text-sm line-clamp-1 max-w-xs">Dengue cases decline as winter sets in</span>
                        </td>
                        <td>103.4.9.12</td>
                        <td>65 min ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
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
