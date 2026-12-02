@extends('admin.dashboard')
@section('admin_title', 'Users · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Users</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Users</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.user.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add User</a>
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden">
        <div class="flex flex-col md:flex-row gap-3 p-4 border-b line">
            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input data-table-search="uTbl" type="search" placeholder="Search…" class="inp !pl-9">
            </div>
            <div class="grid grid-cols-2 md:flex gap-2">
                <select class="inp md:w-40">
                    <option>All Roles</option>
                    <option>Super Admin</option>
                    <option>Editor</option>
                    <option>Sub Editor</option>
                    <option>Reporter</option>
                    <option>Contributor</option>
                    <option>Moderator</option>
                </select>
                <select class="inp md:w-40">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Suspended</option>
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
            <table id="uTbl" class="tbl min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-10">
                            <input type="checkbox" data-check-all class="accent-[#9f1d2b]">
                        </th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Posts</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="checkbox" class="accent-[#9f1d2b]">
                        </td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=10" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">A. Rahman</b>
                                    <p class="text-[11px] muted">a.@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-red">Super Admin</span>
                        </td>
                        <td>1700</td>
                        <td>
                            <span class="badge b-green">Active</span>
                        </td>
                        <td>1h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=11" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Farhana Haque</b>
                                    <p class="text-[11px] muted">farhana@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-blue">Editor</span>
                        </td>
                        <td>2375</td>
                        <td>
                            <span class="badge b-green">Active</span>
                        </td>
                        <td>2h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=12" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Imran Chowdhury</b>
                                    <p class="text-[11px] muted">imran@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-blue">Sub Editor</span>
                        </td>
                        <td>1289</td>
                        <td>
                            <span class="badge b-green">Active</span>
                        </td>
                        <td>3h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=13" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Selina Akter</b>
                                    <p class="text-[11px] muted">selina@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-gray">Reporter</span>
                        </td>
                        <td>82</td>
                        <td>
                            <span class="badge b-green">Active</span>
                        </td>
                        <td>4h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=14" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Tanvir Ahmed</b>
                                    <p class="text-[11px] muted">tanvir@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-gray">Contributor</span>
                        </td>
                        <td>1542</td>
                        <td>
                            <span class="badge b-green">Active</span>
                        </td>
                        <td>5h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=15" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Rafiq Islam</b>
                                    <p class="text-[11px] muted">rafiq@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-gray">Moderator</span>
                        </td>
                        <td>545</td>
                        <td>
                            <span class="badge b-red">Suspended</span>
                        </td>
                        <td>6h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                            <div class="flex items-center gap-3 min-w-[220px]">
                                <img src="https://i.pravatar.cc/64?img=16" class="w-9 h-9 rounded-full" alt="">
                                <div>
                                    <b class="text-sm">Nusrat Jahan</b>
                                    <p class="text-[11px] muted">nusrat@deshbarta.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge b-gray">Super Admin</span>
                        </td>
                        <td>246</td>
                        <td>
                            <span class="badge b-green">Active</span>
                        </td>
                        <td>7h ago</td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.user.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
