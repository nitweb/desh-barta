@extends('admin.dashboard')
@section('admin_title', 'Edit Media · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Media</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Media</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.media.list') }}" class="btn btn-ghost">Back to Media Library</a>
            <a href="{{ route('admin.media.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit Media saved successfully" data-redirect-after="{{ route('admin.media.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl overflow-hidden">
                <div class="bg-[#e7e2d8] grid place-items-center">
                    <img src="https://picsum.photos/seed/md3/1200/700" alt="" class="max-h-[460px] w-full object-contain">
                </div>
                <div class="p-4 flex flex-wrap gap-2">
                    <button type="button" data-toast="Image rotated" class="btn btn-ghost">↻ Rotate</button>
                    <button type="button" data-toast="Crop tool opened" class="btn btn-ghost">✂ Crop</button>
                    <label class="btn btn-ghost cursor-pointer">Replace file<input type="file" class="sr-only">
                    </label>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Details</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Title</label>
                            <input type="text" class="inp" placeholder="" value="flood-bogura">
                        </div>
                        <div>
                            <label class="lbl">Alt text (SEO)</label>
                            <input type="text" class="inp" placeholder="" value="Flooded village in Bogura">
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Caption</label>
                                <input type="text" class="inp" placeholder="" value="Villagers wade through floodwater in Bogura. Photo: DeshBarta">
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Description</label>
                                <textarea rows="3" class="inp" placeholder=""></textarea>
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Folder</label>
                            <select class="inp">
                                <option>News 2026</option>
                                <option>Sports</option>
                                <option>Events</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Credit</label>
                            <input type="text" class="inp" placeholder="" value="DeshBarta">
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="xl:col-span-4 space-y-6 xl:sticky xl:top-20 self-start">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Save</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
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
                            <a href="{{ route('admin.media.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This file will be permanently deleted." data-redirect="{{ route('admin.media.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete File</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">File Info</h2>
                </div>
                <div class="p-5">
                    <div class="text-xs space-y-2">
                        <div class="flex justify-between">
                            <span class="muted">File name</span>
                            <span>image-4.webp</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="muted">Type</span>
                            <span>image/webp</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="muted">Size</span>
                            <span>412 KB</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="muted">Dimensions</span>
                            <span>1200 × 700</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="muted">Uploaded by</span>
                            <span>Sports Desk</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="muted">Used in</span>
                            <span>3 posts</span>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <input class="inp !text-xs" readonly value="https://cdn.deshbarta.com/2026/11/image-4.webp">
                        <button type="button" data-toast="URL copied" class="btn btn-ghost">Copy</button>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
