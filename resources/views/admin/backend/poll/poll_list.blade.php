@extends('admin.dashboard')
@section('admin_title', 'Polls · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Polls</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Polls</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.poll.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>New Poll</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Create Poll</h2>
            </div>
            <div class="p-5">
                <form data-demo="Poll created" class="space-y-4">
                    <div>
                        <label class="lbl">Question</label>
                        <textarea rows="2" class="inp" placeholder=""></textarea>
                    </div>
                    <div>
                        <label class="lbl">Options</label>
                        <div id="pollOpts" class="space-y-2">
                            <div data-tpl class="hidden flex gap-2">
                                <input class="inp" placeholder="Option">
                                <button type="button" data-confirm="Remove?" class="text-rose-600">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                            <div class="flex gap-2">
                                <input class="inp" value="Yes">
                            </div>
                            <div class="flex gap-2">
                                <input class="inp" value="No">
                            </div>
                            <div class="flex gap-2">
                                <input class="inp" value="No opinion">
                            </div>
                        </div>
                        <button type="button" data-add-row="pollOpts" class="text-xs brand font-semibold mt-2">+ Add option</button>
                    </div>
                    <div>
                        <label class="lbl">Ends on</label>
                        <input type="date" class="inp">
                    </div>
                    <div class="rounded-xl border line px-4">
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Show results before voting</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox">
                                <span></span>
                            </label>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">One vote per IP</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    <button class="btn btn-primary w-full">Create Poll</button>
                </form>
            </div>
        </section>
        <section class="card rounded-2xl xl:col-span-2 overflow-hidden">
            <div class="scroll-x">
                <table id="plTbl" class="tbl min-w-[720px]">
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Votes</th>
                            <th>Status</th>
                            <th>Ends</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <b class="text-sm">Should metro rail run till midnight?</b>
                            </td>
                            <td>17,941</td>
                            <td>
                                <span class="badge b-green">Active</span>
                            </td>
                            <td>30 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.poll.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b class="text-sm">Is the new budget farmer-friendly?</b>
                            </td>
                            <td>13,554</td>
                            <td>
                                <span class="badge b-gray">Closed</span>
                            </td>
                            <td>25 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.poll.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b class="text-sm">Will Tigers win the series?</b>
                            </td>
                            <td>19,225</td>
                            <td>
                                <span class="badge b-gray">Closed</span>
                            </td>
                            <td>20 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.poll.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
                                <b class="text-sm">Should plastic bags be fully banned?</b>
                            </td>
                            <td>4,261</td>
                            <td>
                                <span class="badge b-gray">Closed</span>
                            </td>
                            <td>15 Nov 2026</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('admin.poll.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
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
