@extends('admin.dashboard')
@section('admin_title', 'Edit Video · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Video</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Video</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.video.list') }}" class="btn btn-ghost">Back to Videos</a>
            <a href="{{ route('admin.video.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit Video saved successfully" data-redirect-after="{{ route('admin.video.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Video Details</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Title *</label>
                            <input type="text" class="inp" placeholder="" value="Flash floods hit northern districts">
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Source</label>
                                <select class="inp">
                                    <option>YouTube</option>
                                    <option>Facebook</option>
                                    <option>Upload (MP4)</option>
                                    <option>Vimeo</option>
                                </select>
                            </div>
                            <div>
                                <label class="lbl">Video URL / ID</label>
                                <input type="text" class="inp" placeholder="https://youtube.com/watch?v=" value="https://youtube.com/watch?v=dQw4">
                            </div>
                        </div>
                        <div class="aspect-video rounded-xl overflow-hidden bg-black grid place-items-center text-white/70 text-sm">▶ Video preview</div>
                        <div>
                            <label class="lbl">Description</label>
                            <textarea rows="4" class="inp" placeholder=""></textarea>
                        </div>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="lbl">Duration</label>
                                <input type="text" class="inp" placeholder="03:45" value="04:12">
                            </div>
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
                                <label class="lbl">Related post</label>
                                <select class="inp">
                                    <option>None</option>
                                    <option>Govt unveils Tk 14,000cr plan to modernise agriculture</option>
                                    <option>Dhaka metro rail extends service hours</option>
                                    <option>Bangladesh, Singapore sign MoU on carbon market</option>
                                    <option>Exports to EU rise 12% despite slowdown</option>
                                    <option>Flash floods hit northern districts</option>
                                </select>
                            </div>
                        </div>
                    </div>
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
                            <a href="{{ route('admin.video.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This video will be permanently deleted." data-redirect="{{ route('admin.video.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete Video</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Thumbnail</h2>
                </div>
                <div class="p-5">
                    <label data-upload="vThumb" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                        <img id="vThumb" src="https://picsum.photos/seed/v4/640/360" class="w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview" data-set=1>
                        <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="text-sm font-medium mt-2">Thumbnail</p>
                        <p class="text-[11px] muted">1280×720</p>
                        <input type="file" accept="image/*" class="sr-only">
                    </label>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Options</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Featured on homepage</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show in video gallery</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Autoplay (muted)</p>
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
