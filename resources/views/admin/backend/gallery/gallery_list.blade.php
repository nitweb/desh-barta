@extends('admin.dashboard')
@section('admin_title', 'Photo Galleries · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Photo Galleries</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Photo Galleries</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.gallery.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>New Gallery</a>
        </div>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        <a href="{{ route('admin.gallery.add') }}" class="drop rounded-2xl grid place-items-center text-center p-6 min-h-[240px] hover:border-[var(--brand)]">
            <div>
                <svg class="w-8 h-8 mx-auto muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <p class="font-semibold mt-2">Create Gallery</p>
            </div>
        </a>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g00/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g01/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g02/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g03/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">Flash floods 2026</p>
                <p class="text-xs muted">29 photos · 20 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g10/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g11/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g12/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g13/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">Dhaka Lit Fest</p>
                <p class="text-xs muted">25 photos · 21 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g20/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g21/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g22/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g23/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">BPL Opening</p>
                <p class="text-xs muted">40 photos · 22 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g30/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g31/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g32/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g33/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">Victory Day Prep</p>
                <p class="text-xs muted">23 photos · 23 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g40/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g41/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g42/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g43/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">Winter in Sylhet</p>
                <p class="text-xs muted">10 photos · 24 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g50/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g51/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g52/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g53/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">COP31 Moments</p>
                <p class="text-xs muted">27 photos · 25 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g60/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g61/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g62/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g63/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">Rooppur Plant</p>
                <p class="text-xs muted">8 photos · 26 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
        <div data-item class="card rounded-2xl overflow-hidden">
            <div class="grid grid-cols-2 gap-0.5 aspect-[4/3]">
                <img src="https://picsum.photos/seed/g70/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g71/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g72/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
                <img src="https://picsum.photos/seed/g73/200/150" class="w-full h-full object-cover bg-[#e7e2d8]" alt="" loading="lazy">
            </div>
            <div class="p-4">
                <p class="font-semibold">Hilsa Season</p>
                <p class="text-xs muted">12 photos · 27 Nov 2026</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.gallery.edit') }}" class="btn btn-ghost !py-1.5 flex-1">Edit</a>
                    <button data-confirm="Delete gallery?" class="btn btn-ghost !py-1.5 text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
        </div>
    </div>

@endsection
