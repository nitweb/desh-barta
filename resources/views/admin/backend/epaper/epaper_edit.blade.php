@extends('admin.dashboard')
@section('admin_title', 'Edit E-Paper Edition · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit E-Paper Edition</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit E-Paper Edition</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.epaper.list') }}" class="btn btn-ghost">Back to E-Paper</a>
            <a href="{{ route('admin.epaper.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit E-Paper Edition saved successfully" data-redirect-after="{{ route('admin.epaper.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Edition</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Edition date *</label>
                            <input type="date" class="inp" value="2026-11-28">
                        </div>
                        <div>
                            <label class="lbl">Edition</label>
                            <select class="inp">
                                <option>Main</option>
                                <option>City</option>
                                <option>Weekend Magazine</option>
                                <option>Special Supplement</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Full PDF</label>
                                <input type="file" accept="application/pdf" class="inp">
                                <p class="text-[11px] muted mt-1">Readers can download this</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Pages <span class='muted text-xs font-normal'>(drag to reorder)</span>
                    </h2>
                </div>
                <div class="p-5">
                    <label data-upload="epPrev" class="drop rounded-xl p-6 flex flex-col items-center cursor-pointer mb-4">
                        <img id="epPrev" class="hidden max-h-32 rounded mb-2" alt="">
                        <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="text-sm font-medium mt-2">Upload page images</p>
                        <input type="file" multiple accept="image/*" class="sr-only">
                    </label>
                    <ul data-sortable class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep0/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P1</span>
                            </div>
                            <button type="button" data-confirm="Remove page 1?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep1/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P2</span>
                            </div>
                            <button type="button" data-confirm="Remove page 2?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep2/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P3</span>
                            </div>
                            <button type="button" data-confirm="Remove page 3?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep3/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P4</span>
                            </div>
                            <button type="button" data-confirm="Remove page 4?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep4/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P5</span>
                            </div>
                            <button type="button" data-confirm="Remove page 5?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep5/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P6</span>
                            </div>
                            <button type="button" data-confirm="Remove page 6?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep6/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P7</span>
                            </div>
                            <button type="button" data-confirm="Remove page 7?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                        <li draggable="true" data-item class="cursor-move">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8] relative">
                                <img src="https://picsum.photos/seed/ep7/240/320" class="w-full h-full object-cover" alt="">
                                <span class="absolute top-1 left-1 badge bg-black/60 text-white">P8</span>
                            </div>
                            <button type="button" data-confirm="Remove page 8?" class="text-xs text-rose-600 mt-1">Remove</button>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
        <div class="xl:col-span-4 space-y-6 xl:sticky xl:top-20 self-start">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Save &amp; Status</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Status</label>
                            <select class="inp">
                                <option>Published</option>
                                <option>Draft</option>
                                <option>Scheduled</option>
                            </select>
                        </div>
                        <div class="rounded-xl bg-black/[.03] dark:bg-white/5 p-3 text-xs space-y-1.5">
                            <div class="flex justify-between">
                                <span class="muted">Created</span>
                                <span>12 Nov 2026, 10:42 AM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="muted">Last updated</span>
                                <span>28 Nov 2026, 11:30 AM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="muted">Updated by</span>
                                <span>A. Rahman</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="muted">ID</span>
                                <span>#1024</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.epaper.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This e-paper edition will be permanently deleted." data-redirect="{{ route('admin.epaper.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete E-Paper Edition</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Options</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Visible to public</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Subscribers only</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
