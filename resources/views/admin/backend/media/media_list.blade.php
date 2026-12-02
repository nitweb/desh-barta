@extends('admin.dashboard')
@section('admin_title', 'Media Library · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Media Library</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Media Library</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <span class="text-sm muted self-center">Storage: 12.4 GB / 50 GB</span>
            <a href="{{ route('admin.media.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                </svg>Upload</a>
        </div>
    </div>
    <label data-upload="upPrev" class="drop rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer card mb-6">
        <svg class="w-10 h-10 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
        </svg>
        <p class="font-semibold mt-2">Drag & drop files here or click to browse</p>
        <p class="text-xs muted">Images, video, PDF · max 20MB · auto WebP conversion</p>
        <img id="upPrev" class="hidden mt-4 max-h-40 rounded-lg" alt="">
        <input type="file" multiple class="sr-only">
    </label>
    <section class="card rounded-2xl overflow-hidden">
        <div class="flex flex-col md:flex-row gap-3 p-4 border-b line">
            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input data-table-search="x" type="search" placeholder="Search…" class="inp !pl-9">
            </div>
            <div class="grid grid-cols-2 md:flex gap-2">
                <select class="inp md:w-40">
                    <option>All media</option>
                    <option>Images</option>
                    <option>Videos</option>
                    <option>Documents</option>
                </select>
                <select class="inp md:w-40">
                    <option>All dates</option>
                    <option>November 2026</option>
                    <option>October 2026</option>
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
        <div class="p-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-4">
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md0/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-1.webp · 728KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md1/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-2.webp · 667KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md2/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-3.webp · 353KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md3/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-4.webp · 371KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md4/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-5.webp · 207KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md5/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-6.webp · 144KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md6/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-7.webp · 573KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md7/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-8.webp · 734KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md8/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-9.webp · 575KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md9/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-10.webp · 170KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md10/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-11.webp · 432KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md11/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-12.webp · 899KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md12/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-13.webp · 148KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md13/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-14.webp · 500KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md14/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-15.webp · 234KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md15/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-16.webp · 100KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md16/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-17.webp · 380KB</p>
            </div>
            <div data-item class="group relative rounded-xl overflow-hidden border line">
                <div class="aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/md17/300/300" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button data-toast="URL copied" class="w-9 h-9 rounded-full bg-white/90 text-gray-800 grid place-items-center" aria-label="Copy URL">🔗</button>
                    <button data-confirm="Delete file?" class="w-9 h-9 rounded-full bg-white/90 text-rose-600 grid place-items-center" aria-label="Delete">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
                <a href="{{ route('admin.media.edit') }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 badge bg-white/90 text-gray-800">Edit</a>
                <p class="text-[11px] px-2 py-1.5 truncate">image-18.webp · 517KB</p>
            </div>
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
