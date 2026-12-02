@extends('admin.dashboard')
@section('admin_title', 'Edit Comment · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit Comment</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit Comment</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.comment.list') }}" class="btn btn-ghost">Back to Comments</a>
        </div>
    </div>
    <form data-demo="Edit Comment saved successfully" data-redirect-after="{{ route('admin.comment.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Comment</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Author name</label>
                            <input type="text" class="inp" placeholder="" value="Rafiq">
                        </div>
                        <div>
                            <label class="lbl">Email</label>
                            <input type="email" class="inp" placeholder="" value="rafiq@mail.com">
                        </div>
                        <div>
                            <label class="lbl">Website</label>
                            <input type="text" class="inp" placeholder="https://" value="">
                        </div>
                        <div>
                            <label class="lbl">IP address</label>
                            <input type="text" class="inp" placeholder="" value="103.4.0.12">
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Comment</label>
                                <textarea rows="5" class="inp" placeholder="">Great initiative. Hope implementation reaches remote char areas too.</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Reply as Editor</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-3">
                        <textarea rows="3" class="inp" placeholder="Write a public reply…"></textarea>
                        <button type="button" data-toast="Reply posted" class="btn btn-ghost">Post Reply</button>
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
                                <option>Approved</option>
                                <option>Pending</option>
                                <option>Spam</option>
                                <option>Trash</option>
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
                            <a href="{{ route('admin.comment.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This comment will be permanently deleted." data-redirect="{{ route('admin.comment.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete Comment</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">In Response To</h2>
                </div>
                <div class="p-5">
                    <a href="{{ route('admin.post.edit') }}" class="flex gap-3">
                        <img src="https://picsum.photos/seed/p0/96/64" class="w-16 h-11 rounded-md object-cover bg-[#e7e2d8]" alt="">
                        <span class="text-sm font-semibold">Govt unveils Tk 14,000cr plan to modernise agriculture</span>
                    </a>
                </div>
            </section>
        </div>
    </form>

@endsection
