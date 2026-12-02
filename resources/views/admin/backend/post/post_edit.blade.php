@extends('admin.dashboard')
@section('admin_title', 'Edit Post · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Post</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Post</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.post.list') }}" class="btn btn-ghost">All Posts</a>
            <a href="{{ route('admin.post.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Post saved successfully" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl p-5 space-y-4">
                <div>
                    <div class="flex justify-between">
                        <label class="lbl" for="postTitle">Headline *</label>
                        <span id="tCount" class="text-[11px] muted">0/110</span>
                    </div>
                    <input id="postTitle" required class="inp !text-xl font-serif font-bold !py-3" placeholder="Enter headline" value="Govt unveils Tk 14,000cr plan to transform agriculture">
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="lbl">Sub-headline / Shoulder</label>
                        <input type="text" class="inp" placeholder="Optional shoulder text" value="">
                    </div>
                    <div>
                        <label class="lbl">Slug (URL)</label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 line text-xs muted bg-black/[.02]">/news/</span>
                            <input id="postSlug" class="inp !rounded-l-none" placeholder="post-slug">
                        </div>
                    </div>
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
                    <div id="editor" contenteditable="true" class="editor-area p-5" data-placeholder="Start writing your story…">
                        <p>The government on Saturday unveiled a Tk 14,000 crore plan to modernise agriculture, aiming to bring 2.5 million farmers under smart irrigation and digital advisory services.</p>
                    </div>
                    <div class="flex justify-between px-4 py-2 border-t line text-[11px] muted">
                        <span id="wordCount">0 words</span>
                        <span id="autosave">Autosave on</span>
                    </div>
                </div>
                <div>
                    <label class="lbl">Excerpt / Summary</label>
                    <textarea rows="3" class="inp" placeholder="Short summary shown on listing cards"></textarea>
                    <p class="text-[11px] muted mt-1">Recommended 140–200 characters.</p>
                </div>
            </section>
            <section class="card rounded-2xl" data-tabs>
                <div class="flex gap-5 px-5 border-b line text-sm overflow-x-auto" role="tablist">
                    <button type="button" role="tab" aria-selected="true" aria-controls="tSeo" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">SEO</button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="tOg" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Social (OG)</button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="tMedia" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Media & Embed</button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="tAdv" class="tab py-3.5 border-b-2 border-transparent font-semibold whitespace-nowrap">Advanced</button>
                </div>
                <div id="tSeo" class="p-5 space-y-4">
                    <div class="flex items-center gap-4 p-4 rounded-xl bg-black/[.02] dark:bg-white/[.03]">
                        <div class="w-14 h-14 rounded-full grid place-items-center font-bold text-white bg-rose-600">
                            <span id="seoScore">0</span>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-sm">SEO Score</p>
                            <ul id="seoChecks" class="text-xs grid sm:grid-cols-2 gap-x-4 gap-y-1 mt-1.5">
                            </ul>
                        </div>
                    </div>
                    <div>
                        <label class="lbl">Focus Keyword</label>
                        <input type="text" id="focusKw" class="inp" placeholder="e.g. agriculture" value="agriculture">
                    </div>
                    <div>
                        <div class="flex justify-between">
                            <label class="lbl">Meta Title</label>
                            <span id="mtCount" class="text-[11px] muted">0/60</span>
                        </div>
                        <input type="text" id="metaTitle" class="inp" placeholder="Defaults to headline" value="">
                    </div>
                    <div>
                        <div class="flex justify-between">
                            <label class="lbl">Meta Description</label>
                            <span id="mdCount" class="text-[11px] muted">0/160</span>
                        </div>
                        <textarea id="metaDesc" rows="3" class="inp" placeholder="Defaults to excerpt"></textarea>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Canonical URL</label>
                            <input type="text" class="inp" placeholder="https://" value="">
                        </div>
                        <div>
                            <label class="lbl">Meta Robots</label>
                            <select class="inp">
                                <option>index, follow</option>
                                <option>noindex, follow</option>
                                <option>noindex, nofollow</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <p class="lbl">Google Preview</p>
                        <div class="border line rounded-xl p-4 bg-white dark:bg-[#202124]">
                            <p id="serpUrl" class="text-xs text-[#4d5156] dark:text-gray-400">deshbarta.com › post-slug</p>
                            <p id="serpTitle" class="text-[#1a0dab] dark:text-[#8ab4f8] text-lg leading-snug mt-0.5 truncate">Post title</p>
                            <p id="serpDesc" class="text-sm text-[#4d5156] dark:text-gray-400 line-clamp-2">Meta description…</p>
                        </div>
                    </div>
                </div>
                <div id="tOg" class="hidden p-5 grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="lbl">OG Title</label>
                        <input type="text" class="inp" placeholder="" value="">
                    </div>
                    <div>
                        <label class="lbl">Twitter Card</label>
                        <select class="inp">
                            <option>summary_large_image</option>
                            <option>summary</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <div>
                            <label class="lbl">OG Description</label>
                            <textarea rows="3" class="inp" placeholder=""></textarea>
                        </div>
                    </div>
                    <div>
                        <label class="lbl">OG Image</label>
                        <input type="file" accept="image/*" class="inp">
                        <p class="text-[11px] muted mt-1">1200×630 recommended</p>
                    </div>
                </div>
                <div id="tMedia" class="hidden p-5 space-y-4">
                    <div>
                        <label class="lbl">Video Embed (YouTube / Facebook URL)</label>
                        <input type="text" class="inp" placeholder="https://youtube.com/watch?v=" value="">
                    </div>
                    <div>
                        <label class="lbl">Attach Photo Gallery</label>
                        <select class="inp">
                            <option>None</option>
                            <option>Flood 2026</option>
                            <option>Dhaka Lit Fest</option>
                            <option>BPL Opening</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Source / Credit</label>
                        <input type="text" class="inp" placeholder="e.g. Reuters, BSS" value="">
                    </div>
                </div>
                <div id="tAdv" class="hidden p-5 space-y-1">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Allow comments</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show in Latest feed</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Sponsored content</p>
                            <p class="text-xs muted">Adds 'Sponsored' label</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Exclude from Google News sitemap</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Send push notification on publish</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                </div>
            </section>
        </div>
        <div class="xl:col-span-4 space-y-6">
            <div class="card rounded-2xl p-4 flex items-center gap-3">
                <span class="badge b-green">● Published</span>
                <span class="text-xs muted flex-1">Live since 28 Nov, 10:42 AM</span>
                <a href="{{ route('news.details') }}" target="_blank" class="text-xs brand font-semibold">View →</a>
            </div>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Publish</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Status</label>
                            <select id="publishStatus" class="inp">
                                <option value="published" selected>Published</option>
                                <option value="draft">Draft</option>
                                <option value="pending">Pending review</option>
                                <option value="scheduled">Schedule</option>
                            </select>
                        </div>
                        <div id="scheduleWrap" class="hidden">
                            <div>
                                <label class="lbl">Publish date & time</label>
                                <input type="datetime-local" class="inp">
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Visibility</label>
                            <select class="inp">
                                <option>Public</option>
                                <option>Private</option>
                                <option>Password protected</option>
                            </select>
                        </div>
                        <div class="rounded-xl border line px-4">
                            <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                                <div>
                                    <p class="text-sm font-medium">⭐ Featured / Lead</p>
                                    <p class="text-xs muted">Show on homepage hero</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span></span>
                                </label>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                                <div>
                                    <p class="text-sm font-medium">🔴 Breaking news</p>
                                    <p class="text-xs muted">Add to ticker</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                                <div>
                                    <p class="text-sm font-medium">Editor's pick</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" class="btn btn-ghost" data-toast="Draft saved">Save Draft</button>
                            <a href="{{ route('news.details') }}" target="_blank" class="btn btn-ghost">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg> Preview</a>
                        </div>
                        <button class="btn btn-primary w-full !py-3">Update Post</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Featured Image</h2>
                </div>
                <div class="p-5">
                    <label data-upload="featPreview" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                        <img id="featPreview" data-set="1" src="https://picsum.photos/seed/lead/600/340" class="w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview">
                        <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="text-sm font-medium mt-2">Drop image or click to upload</p>
                        <p class="text-[11px] muted">JPG, PNG, WebP · 1200×675 · max 2MB</p>
                        <input type="file" accept="image/*" class="sr-only">
                    </label>
                    <div class="mt-3 space-y-3">
                        <div>
                            <label class="lbl">Alt text (SEO)</label>
                            <input type="text" class="inp" placeholder="Describe the image" value="">
                        </div>
                        <div>
                            <label class="lbl">Caption</label>
                            <input type="text" class="inp" placeholder="Photo: DeshBarta" value="">
                        </div>
                    </div>
                    <button type="button" data-modal="mediaModal" class="text-xs brand font-semibold mt-3">Choose from Media Library</button>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Categories</h2>
                </div>
                <div class="p-5">
                    <div class="max-h-48 overflow-y-auto space-y-2 pr-1">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Bangladesh</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Politics</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" checked class="accent-[#9f1d2b]"> Business</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> World</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Sports</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Entertainment</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Opinion</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Tech</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Lifestyle</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Education</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Health</label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" class="accent-[#9f1d2b]"> Environment</label>
                    </div>
                    <a href="{{ route('admin.category.list') }}" class="text-xs brand font-semibold mt-3 inline-block">+ Add new category</a>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Tags</h2>
                </div>
                <div class="p-5">
                    <div data-tags="Agriculture,Budget" class="inp flex flex-wrap gap-1.5 items-center">
                        <span data-tag-list class="contents"></span>
                        <input class="flex-1 min-w-[100px] bg-transparent outline-none text-sm" placeholder="Type & press Enter">
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Author & Location</h2>
                </div>
                <div class="p-5">
                    <div>
                        <label class="lbl">Author</label>
                        <select class="inp">
                            <option>Staff Correspondent</option>
                            <option>Online Desk</option>
                            <option>Sports Desk</option>
                            <option>Business Desk</option>
                            <option>A. Rahman</option>
                        </select>
                    </div>
                    <div class="mt-3">
                        <div>
                            <label class="lbl">Division / District</label>
                            <select class="inp">
                                <option>Dhaka</option>
                                <option>Chattogram</option>
                                <option>Rajshahi</option>
                                <option>Khulna</option>
                                <option>Barishal</option>
                                <option>Sylhet</option>
                                <option>Rangpur</option>
                                <option>Mymensingh</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div>
                            <label class="lbl">Reporter credit line</label>
                            <input type="text" class="inp" placeholder="Staff Correspondent, Bogura" value="">
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Revisions</h2>
                </div>
                <div class="p-5">
                    <ul class="space-y-3 text-sm">
                        <li class="flex justify-between gap-2">
                            <span>
                                <b>A. Rahman</b> <span class="muted text-xs">· 11:30 AM</span></span>
                            <button type="button" data-confirm="Restore this revision? Current changes will be replaced." data-ok="Restore" class="text-xs brand font-semibold">Restore</button>
                        </li>
                        <li class="flex justify-between gap-2">
                            <span>
                                <b>Online Desk</b> <span class="muted text-xs">· 10:58 AM</span></span>
                            <button type="button" data-confirm="Restore this revision? Current changes will be replaced." data-ok="Restore" class="text-xs brand font-semibold">Restore</button>
                        </li>
                        <li class="flex justify-between gap-2">
                            <span>
                                <b>Staff Correspondent</b> <span class="muted text-xs">· 10:42 AM</span></span>
                            <button type="button" data-confirm="Restore this revision? Current changes will be replaced." data-ok="Restore" class="text-xs brand font-semibold">Restore</button>
                        </li>
                    </ul>
                    <button type="button" data-confirm="This post will be moved to trash." data-redirect="{{ route('admin.post.list') }}" class="btn w-full mt-4 text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg> Move to Trash</button>
                </div>
            </section>
        </div>
    </form>
    <div id="mediaModal" data-modal-root class="hidden fixed inset-0 z-[70] grid place-items-center p-4">
        <div data-modal-close class="absolute inset-0 bg-black/50">
        </div>
        <div class="relative card rounded-2xl w-full max-w-3xl max-h-[85vh] overflow-hidden flex flex-col">
            <div class="flex justify-between items-center px-5 py-4 border-b line">
                <h3 class="font-semibold">Media Library</h3>
                <button data-modal-close aria-label="Close">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg></button>
            </div>
            <div class="p-5 grid grid-cols-3 sm:grid-cols-4 gap-3 overflow-y-auto">
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m0/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m1/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m2/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m3/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m4/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m5/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m6/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m7/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m8/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m9/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m10/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
                <button type="button" data-media class="rounded-lg overflow-hidden aspect-square bg-[#e7e2d8]">
                    <img src="https://picsum.photos/seed/m11/200/200" alt="" class="w-full h-full object-cover" loading="lazy"></button>
            </div>
            <div class="px-5 py-3 border-t line flex justify-end gap-2">
                <button data-modal-close class="btn btn-ghost">Cancel</button>
                <button data-modal-close data-toast="Image selected" class="btn btn-primary">Insert</button>
            </div>
        </div>
    </div>

@endsection
