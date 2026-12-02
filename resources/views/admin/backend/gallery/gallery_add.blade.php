@extends('admin.dashboard')
@section('admin_title', 'Add New Gallery · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Gallery</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Gallery</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.gallery.list') }}" class="btn btn-ghost">Back to Photo Galleries</a>
        </div>
    </div>
    <form data-demo="Add New Gallery saved successfully" data-redirect-after="{{ route('admin.gallery.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Gallery Details</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Title *</label>
                            <input type="text" class="inp" placeholder="e.g. Flash floods 2026" value="">
                        </div>
                        <div>
                            <label class="lbl">Slug</label>
                            <input type="text" class="inp" placeholder="" value="">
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
                                <input type="text" class="inp" placeholder="" value="">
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
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.gallery.list') }}" class="btn btn-ghost">Cancel</a>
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
