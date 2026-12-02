@extends('admin.dashboard')
@section('admin_title', 'Edit Ad · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Ad</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Ad</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.ad.list') }}" class="btn btn-ghost">Back to Advertisements</a>
            <a href="{{ route('admin.ad.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit Ad saved successfully" data-redirect-after="{{ route('admin.ad.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Ad Details</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Ad name *</label>
                                <input type="text" class="inp" placeholder="e.g. Walton AC – Winter" value="Walton AC – Winter">
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Advertiser</label>
                            <input type="text" class="inp" placeholder="" value="Walton Hi-Tech">
                        </div>
                        <div>
                            <label class="lbl">Placement</label>
                            <select class="inp">
                                <option>Header Leaderboard (728×90)</option>
                                <option>Homepage Below Hero (970×90)</option>
                                <option>Sidebar Top (300×250)</option>
                                <option>Sidebar Sticky (300×600)</option>
                                <option>In-Article (Responsive)</option>
                                <option>Mobile Sticky Footer (320×50)</option>
                                <option>Popup / Interstitial (600×400)</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Type</label>
                            <select class="inp">
                                <option>Image banner</option>
                                <option>HTML / Script (AdSense)</option>
                                <option>Video</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Target URL</label>
                            <input type="text" class="inp" placeholder="https://" value="https://waltonbd.com">
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Ad code (for HTML/Script)</label>
                                <textarea rows="4" class="inp" placeholder="<script>…</script>"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Creative</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Desktop banner</label>
                            <label data-upload="adD" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                                <img id="adD" src="https://picsum.photos/seed/ad1/728/90" class="w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview" data-set=1>
                                <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                                </svg>
                                <p class="text-sm font-medium mt-2">Desktop</p>
                                <p class="text-[11px] muted">728×90 / 970×90</p>
                                <input type="file" accept="image/*" class="sr-only">
                            </label>
                        </div>
                        <div>
                            <label class="lbl">Mobile banner</label>
                            <label data-upload="adM" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                                <img id="adM" src="" class="hidden w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview">
                                <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                                </svg>
                                <p class="text-sm font-medium mt-2">Mobile</p>
                                <p class="text-[11px] muted">320×50 / 300×250</p>
                                <input type="file" accept="image/*" class="sr-only">
                            </label>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Schedule & Targeting</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Start date</label>
                            <input type="date" class="inp">
                        </div>
                        <div>
                            <label class="lbl">End date</label>
                            <input type="date" class="inp">
                        </div>
                        <div>
                            <label class="lbl">Devices</label>
                            <select class="inp">
                                <option>All devices</option>
                                <option>Desktop only</option>
                                <option>Mobile only</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Pages</label>
                            <select class="inp">
                                <option>All pages</option>
                                <option>Homepage only</option>
                                <option>Article pages</option>
                                <option>Category pages</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Max impressions</label>
                            <input type="number" class="inp" placeholder="Unlimited" value="">
                        </div>
                        <div>
                            <label class="lbl">Priority / weight</label>
                            <input type="number" class="inp" placeholder="1" value="5">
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
                                <option>Active</option>
                                <option>Paused</option>
                                <option>Expired</option>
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
                            <a href="{{ route('admin.ad.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This ad will be permanently deleted." data-redirect="{{ route('admin.ad.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete Ad</button>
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
                            <p class="text-sm font-medium">Open in new tab</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">rel=sponsored nofollow</p>
                            <p class="text-xs muted">Recommended for SEO</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Performance</h2>
                </div>
                <div class="p-5">
                    <div class="flex justify-between py-2 text-sm">
                        <span class="muted">Impressions</span>
                        <b>842,110</b>
                    </div>
                    <div class="flex justify-between py-2 text-sm">
                        <span class="muted">Clicks</span>
                        <b>15,402</b>
                    </div>
                    <div class="flex justify-between py-2 text-sm">
                        <span class="muted">CTR</span>
                        <b>1.83%</b>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
