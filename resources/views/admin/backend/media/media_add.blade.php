@extends('admin.dashboard')
@section('admin_title', 'Upload Media · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Upload Media</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Upload Media</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.media.list') }}" class="btn btn-ghost">Back to Media Library</a>
        </div>
    </div>
    <form data-demo="Upload Media saved successfully" data-redirect-after="{{ route('admin.media.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Upload Files</h2>
                </div>
                <div class="p-5">
                    <label data-upload="mPrev" class="drop rounded-2xl p-10 flex flex-col items-center text-center cursor-pointer">
                        <img id="mPrev" class="hidden max-h-56 rounded-lg mb-4" alt="">
                        <svg class="w-12 h-12 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="font-semibold mt-3">Drag & drop files here or click to browse</p>
                        <p class="text-xs muted">Images, video, PDF · max 20MB each · images auto-converted to WebP</p>
                        <input type="file" multiple class="sr-only">
                    </label>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Default details for this batch</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Credit / Photographer</label>
                            <input type="text" class="inp" placeholder="Photo: DeshBarta" value="">
                        </div>
                        <div>
                            <label class="lbl">Folder</label>
                            <select class="inp">
                                <option>Uncategorized</option>
                                <option>News 2026</option>
                                <option>Sports</option>
                                <option>Events</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Default alt text</label>
                                <input type="text" class="inp" placeholder="Describe the image (SEO)" value="">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="xl:col-span-4 space-y-6 xl:sticky xl:top-20 self-start">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Processing</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Convert to WebP</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Generate thumbnails (300, 800, 1200)</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Add watermark</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Strip EXIF / GPS data</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <button class="btn btn-primary w-full mt-4">Start Upload</button>
                </div>
            </section>
        </div>
    </form>

@endsection
