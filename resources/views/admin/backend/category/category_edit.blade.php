@extends('admin.dashboard')
@section('admin_title', 'Edit Category · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Category</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Category</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.category.list') }}" class="btn btn-ghost">Back to Categories</a>
            <a href="{{ route('admin.category.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit Category saved successfully" data-redirect-after="{{ route('admin.category.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Category Details</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Name *</label>
                            <input type="text" class="inp" placeholder="e.g. Sports" value="Sports">
                        </div>
                        <div>
                            <label class="lbl">Slug</label>
                            <input type="text" class="inp" placeholder="sports" value="sports">
                            <p class="text-[11px] muted mt-1">Used in URL: /sports</p>
                        </div>
                        <div>
                            <label class="lbl">Parent category</label>
                            <select class="inp">
                                <option>None (top level)</option>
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
                            <label class="lbl">Display order</label>
                            <input type="number" class="inp" placeholder="0" value="5">
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Description</label>
                                <textarea rows="3" class="inp" placeholder="Shown on category page header">Latest sports news from Bangladesh and around the world.</textarea>
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Accent color</label>
                            <input type="color" value="#9f1d2b" class="inp !p-1 h-10">
                        </div>
                        <div>
                            <label class="lbl">Layout</label>
                            <select class="inp">
                                <option>Grid (default)</option>
                                <option>List</option>
                                <option>Magazine</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Cover Image</h2>
                </div>
                <div class="p-5">
                    <label data-upload="catImg" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                        <img id="catImg" src="https://picsum.photos/seed/cat/800/200" class="w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview" data-set=1>
                        <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="text-sm font-medium mt-2">Category banner</p>
                        <p class="text-[11px] muted">1600×400 recommended</p>
                        <input type="file" accept="image/*" class="sr-only">
                    </label>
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
                            <input type="text" class="inp" placeholder="Defaults to title" value="Sports News – DeshBarta">
                        </div>
                        <div>
                            <label class="lbl">Meta description</label>
                            <textarea rows="2" class="inp" placeholder="Defaults to excerpt">Cricket, football and more sports news.</textarea>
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
                            <a href="{{ route('admin.category.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This category will be permanently deleted." data-redirect="{{ route('admin.category.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete Category</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Visibility</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Active</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show in main menu</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show on homepage</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show in footer</p>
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
