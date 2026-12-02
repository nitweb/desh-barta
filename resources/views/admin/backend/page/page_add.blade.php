@extends('admin.dashboard')
@section('admin_title', 'Add New Page · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Page</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Page</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.page.list') }}" class="btn btn-ghost">Back to Pages</a>
        </div>
    </div>
    <form data-demo="Add New Page saved successfully" data-redirect-after="{{ route('admin.page.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl p-5 space-y-4">
                <div>
                    <label class="lbl">Title *</label>
                    <input id="postTitle" class="inp !text-xl font-serif font-bold !py-3" value="" placeholder="Page title">
                </div>
                <div>
                    <label class="lbl">Slug</label>
                    <input id="postSlug" class="inp" value="">
                </div>
                <div class="border line rounded-xl overflow-hidden">
                    <div class="flex flex-wrap gap-0.5 p-1.5 border-b line bg-black/[.02] dark:bg-white/[.03]">
                        <button type="button" data-cmd="formatBlock" data-val="<p>" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Paragraph">¶</button>
                        <button type="button" data-cmd="formatBlock" data-val="<h2>" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm font-bold" title="Heading">H2</button>
                        <button type="button" data-cmd="formatBlock" data-val="<h3>" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm font-bold" title="Subheading">H3</button>
                        <button type="button" data-cmd="bold" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm font-bold" title="Bold">B</button>
                        <button type="button" data-cmd="italic" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm italic" title="Italic">I</button>
                        <button type="button" data-cmd="underline" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm underline" title="Underline">U</button>
                        <button type="button" data-cmd="strikeThrough" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm line-through" title="Strike">S</button>
                        <button type="button" data-cmd="insertUnorderedList" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Bullet list">• List</button>
                        <button type="button" data-cmd="insertOrderedList" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Numbered list">1. List</button>
                        <button type="button" data-cmd="formatBlock" data-val="<blockquote>" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Quote">❝</button>
                        <button type="button" data-cmd="justifyLeft" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Left">⇤</button>
                        <button type="button" data-cmd="justifyCenter" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Center">↔</button>
                        <button type="button" data-cmd="createLink" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Link">🔗</button>
                        <button type="button" data-cmd="insertImage" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Image">🖼</button>
                        <button type="button" data-cmd="insertHorizontalRule" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Divider">―</button>
                        <button type="button" data-cmd="undo" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Undo">↶</button>
                        <button type="button" data-cmd="redo" class="min-w-8 h-8 px-2 rounded-md hover:bg-black/5 dark:hover:bg-white/10 text-sm " title="Redo">↷</button>
                    </div>
                    <div id="editor" contenteditable="true" class="editor-area p-5" data-placeholder="Start writing…">
                    </div>
                    <div class="flex justify-between px-4 py-2 border-t line text-[11px] muted">
                        <span id="wordCount">0 words</span>
                        <span id="autosave">Autosave on</span>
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
                                <option>Private</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.page.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Page Attributes</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Template</label>
                            <select class="inp">
                                <option>Default</option>
                                <option>Full width</option>
                                <option>Contact page</option>
                                <option>Landing</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Parent page</label>
                            <select class="inp">
                                <option>None</option>
                                <option>About Us</option>
                                <option>Contact</option>
                                <option>Advertise</option>
                                <option>Privacy Policy</option>
                                <option>Terms of Use</option>
                                <option>Careers</option>
                                <option>Editorial Policy</option>
                                <option>Corrections</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Order</label>
                            <input type="number" class="inp" placeholder="0" value="">
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Show in footer</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
