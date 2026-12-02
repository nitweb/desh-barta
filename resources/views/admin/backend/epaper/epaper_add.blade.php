@extends('admin.dashboard')
@section('admin_title', 'Add New E-Paper Edition · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New E-Paper Edition</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New E-Paper Edition</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.epaper.list') }}" class="btn btn-ghost">Back to E-Paper</a>
        </div>
    </div>
    <form data-demo="Add New E-Paper Edition saved successfully" data-redirect-after="{{ route('admin.epaper.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Edition</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Edition date *</label>
                            <input type="date" class="inp" value="">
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
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.epaper.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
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
