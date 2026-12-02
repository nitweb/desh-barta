@extends('admin.dashboard')
@section('admin_title', 'E-Paper · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>E-Paper</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">E-Paper</h1>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Upload Edition</h2>
            </div>
            <div class="p-5">
                <form data-demo="Edition uploaded" class="space-y-4">
                    <div>
                        <label class="lbl">Edition date</label>
                        <input type="date" class="inp">
                    </div>
                    <div>
                        <label class="lbl">Edition</label>
                        <select class="inp">
                            <option>Main</option>
                            <option>City</option>
                            <option>Weekend Magazine</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Full PDF</label>
                        <input type="file" accept="application/pdf" class="inp">
                    </div>
                    <div>
                        <label class="lbl">Page images (multiple)</label>
                        <input type="file" multiple accept="image/*" class="inp">
                        <p class="text-[11px] muted mt-1">Pages auto-numbered in upload order</p>
                    </div>
                    <button class="btn btn-primary w-full">Publish Edition</button>
                </form>
            </div>
        </section>
        <div class="xl:col-span-2">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Recent Editions</h2>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep0/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">28 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep1/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">27 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep2/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">26 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep3/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">25 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep4/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">24 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep5/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">23 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep6/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">22 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                        <div data-item>
                            <div class="aspect-[3/4] rounded-lg overflow-hidden shadow bg-[#e7e2d8]">
                                <img src="https://picsum.photos/seed/ep7/240/320" class="w-full h-full object-cover" alt="" loading="lazy">
                            </div>
                            <p class="text-sm font-semibold mt-2">21 Nov 2026</p>
                            <p class="text-[11px] muted">16 pages · Main</p>
                            <div class="flex gap-3 mt-1 text-xs font-semibold">
                                <a href="{{ route('admin.epaper.edit') }}" class="brand">Edit</a>
                                <button data-confirm="Delete this edition?" class="text-rose-600">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection
