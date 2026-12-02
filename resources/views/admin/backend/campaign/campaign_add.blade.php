@extends('admin.dashboard')
@section('admin_title', 'Add New Campaign · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Campaign</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Campaign</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.newsletter.list') }}" class="btn btn-ghost">Back to Newsletter</a>
        </div>
    </div>
    <form data-demo="Add New Campaign saved successfully" data-redirect-after="{{ route('admin.newsletter.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Campaign</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Subject *</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Preview text</label>
                            <input type="text" class="inp" placeholder="Shown after subject in inbox" value="">
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Template</label>
                                <select class="inp">
                                    <option>Morning Briefing (auto top 10)</option>
                                    <option>Breaking Alert</option>
                                    <option>Weekly Digest</option>
                                    <option>Custom</option>
                                </select>
                            </div>
                            <div>
                                <label class="lbl">Audience</label>
                                <select class="inp">
                                    <option>All subscribers</option>
                                    <option>Morning Briefing</option>
                                    <option>Sports</option>
                                    <option>Business</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Content</label>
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
                                <option>Draft</option>
                                <option>Scheduled</option>
                                <option>Sent</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.newsletter.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Send</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Send at</label>
                            <input type="datetime-local" class="inp">
                        </div>
                        <button type="button" data-toast="Test email sent" class="btn btn-ghost w-full">Send test email</button>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
