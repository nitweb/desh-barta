@extends('admin.dashboard')
@section('admin_title', 'Edit Gallery · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Gallery</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Gallery</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.gallery.list') }}" class="btn btn-ghost">Back to Photo Galleries</a>
            <a href="{{ route('admin.gallery.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit Gallery saved successfully" data-redirect-after="{{ route('admin.gallery.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Gallery Details</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Title *</label>
                            <input type="text" class="inp" placeholder="e.g. Flash floods 2026" value="Flash floods 2026">
                        </div>
                        <div>
                            <label class="lbl">Slug</label>
                            <input type="text" class="inp" placeholder="" value="flash-floods-2026">
                        </div>
                        <div>
                            <label class="lbl">Description</label>
                            <textarea rows="3" class="inp" placeholder=""></textarea>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Category</label>
                                <select class="inp">
                                    <option>Bangladesh</option>
                                    <option>Politics</option>
                                    <option>Business</option>
                                    <option>World</option>
                                    <option>Sports</option>
                                    <option>Entertainment</option>
                                    <option>Opinion</option>
                                    <option>Tech</option>
                                    <option>Lifestyle</option>
                                    <option>Education</option>
                                    <option>Health</option>
                                    <option>Environment</option>
                                </select>
                            </div>
                            <div>
                                <label class="lbl">Photographer</label>
                                <input type="text" class="inp" placeholder="" value="Staff Photographer">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Photos <span class='muted text-xs font-normal'>(drag to reorder)</span>
                    </h2>
                </div>
                <div class="p-5">
                    <label data-upload="gPrev" class="drop rounded-xl p-6 flex flex-col items-center text-center cursor-pointer mb-4">
                        <img id="gPrev" class="hidden max-h-32 rounded mb-2" alt="">
                        <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="text-sm font-medium mt-2">Add photos (multiple)</p>
                        <input type="file" multiple accept="image/*" class="sr-only">
                    </label>
                    <ul data-sortable class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <li draggable="true" data-item class="card rounded-xl overflow-hidden cursor-move">
                            <img src="https://picsum.photos/seed/g00/300/200" class="w-full aspect-[3/2] object-cover bg-[#e7e2d8]" alt="">
                            <div class="p-2 space-y-2">
                                <input class="inp !py-1.5 !text-xs" placeholder="Caption" value="Photo 1 caption">
                                <div class="flex justify-between text-xs">
                                    <label class="flex gap-1 items-center">
                                        <input type="radio" name="cover" checked class="accent-[#9f1d2b]"> Cover</label>
                                    <button type="button" data-confirm="Remove this photo from gallery?" class="text-rose-600">Remove</button>
                                </div>
                            </div>
                        </li>
                        <li draggable="true" data-item class="card rounded-xl overflow-hidden cursor-move">
                            <img src="https://picsum.photos/seed/g01/300/200" class="w-full aspect-[3/2] object-cover bg-[#e7e2d8]" alt="">
                            <div class="p-2 space-y-2">
                                <input class="inp !py-1.5 !text-xs" placeholder="Caption" value="Photo 2 caption">
                                <div class="flex justify-between text-xs">
                                    <label class="flex gap-1 items-center">
                                        <input type="radio" name="cover" class="accent-[#9f1d2b]"> Cover</label>
                                    <button type="button" data-confirm="Remove this photo from gallery?" class="text-rose-600">Remove</button>
                                </div>
                            </div>
                        </li>
                        <li draggable="true" data-item class="card rounded-xl overflow-hidden cursor-move">
                            <img src="https://picsum.photos/seed/g02/300/200" class="w-full aspect-[3/2] object-cover bg-[#e7e2d8]" alt="">
                            <div class="p-2 space-y-2">
                                <input class="inp !py-1.5 !text-xs" placeholder="Caption" value="Photo 3 caption">
                                <div class="flex justify-between text-xs">
                                    <label class="flex gap-1 items-center">
                                        <input type="radio" name="cover" class="accent-[#9f1d2b]"> Cover</label>
                                    <button type="button" data-confirm="Remove this photo from gallery?" class="text-rose-600">Remove</button>
                                </div>
                            </div>
                        </li>
                        <li draggable="true" data-item class="card rounded-xl overflow-hidden cursor-move">
                            <img src="https://picsum.photos/seed/g03/300/200" class="w-full aspect-[3/2] object-cover bg-[#e7e2d8]" alt="">
                            <div class="p-2 space-y-2">
                                <input class="inp !py-1.5 !text-xs" placeholder="Caption" value="Photo 4 caption">
                                <div class="flex justify-between text-xs">
                                    <label class="flex gap-1 items-center">
                                        <input type="radio" name="cover" class="accent-[#9f1d2b]"> Cover</label>
                                    <button type="button" data-confirm="Remove this photo from gallery?" class="text-rose-600">Remove</button>
                                </div>
                            </div>
                        </li>
                        <li draggable="true" data-item class="card rounded-xl overflow-hidden cursor-move">
                            <img src="https://picsum.photos/seed/g04/300/200" class="w-full aspect-[3/2] object-cover bg-[#e7e2d8]" alt="">
                            <div class="p-2 space-y-2">
                                <input class="inp !py-1.5 !text-xs" placeholder="Caption" value="Photo 5 caption">
                                <div class="flex justify-between text-xs">
                                    <label class="flex gap-1 items-center">
                                        <input type="radio" name="cover" class="accent-[#9f1d2b]"> Cover</label>
                                    <button type="button" data-confirm="Remove this photo from gallery?" class="text-rose-600">Remove</button>
                                </div>
                            </div>
                        </li>
                        <li draggable="true" data-item class="card rounded-xl overflow-hidden cursor-move">
                            <img src="https://picsum.photos/seed/g05/300/200" class="w-full aspect-[3/2] object-cover bg-[#e7e2d8]" alt="">
                            <div class="p-2 space-y-2">
                                <input class="inp !py-1.5 !text-xs" placeholder="Caption" value="Photo 6 caption">
                                <div class="flex justify-between text-xs">
                                    <label class="flex gap-1 items-center">
                                        <input type="radio" name="cover" class="accent-[#9f1d2b]"> Cover</label>
                                    <button type="button" data-confirm="Remove this photo from gallery?" class="text-rose-600">Remove</button>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">SEO</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Meta title</label>
                            <input type="text" class="inp" placeholder="Defaults to title" value="">
                        </div>
                        <div>
                            <label class="lbl">Meta description</label>
                            <textarea rows="2" class="inp" placeholder="Defaults to excerpt"></textarea>
                        </div>
                        <div>
                            <label class="lbl">Meta robots</label>
                            <select class="inp">
                                <option>index, follow</option>
                                <option>noindex, follow</option>
                            </select>
                        </div>
                    </div>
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
                            <a href="{{ route('admin.gallery.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This gallery will be permanently deleted." data-redirect="{{ route('admin.gallery.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete Gallery</button>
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
                            <p class="text-sm font-medium">Show on homepage slider</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Allow downloads</p>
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
