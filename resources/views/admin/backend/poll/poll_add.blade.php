@extends('admin.dashboard')
@section('admin_title', 'Add New Poll · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Poll</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Poll</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.poll.list') }}" class="btn btn-ghost">Back to Polls</a>
        </div>
    </div>
    <form data-demo="Add New Poll saved successfully" data-redirect-after="{{ route('admin.poll.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Poll</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Question *</label>
                            <textarea rows="2" class="inp" placeholder=""></textarea>
                        </div>
                        <div>
                            <label class="lbl">Options</label>
                            <div id="pollOpts" class="space-y-2">
                                <div data-tpl class="hidden flex gap-2">
                                    <input class="inp" placeholder="Option">
                                    <button type="button" data-confirm="Remove?" class="text-rose-600">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                                <div class="flex gap-2 items-center">
                                    <input class="inp" value="" placeholder="Option">
                                    <button type="button" data-confirm="Remove this option?" class="text-rose-600">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                                <div class="flex gap-2 items-center">
                                    <input class="inp" value="" placeholder="Option">
                                    <button type="button" data-confirm="Remove this option?" class="text-rose-600">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                        </svg></button>
                                </div>
                            </div>
                            <button type="button" data-add-row="pollOpts" class="text-xs brand font-semibold mt-2">+ Add option</button>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Starts</label>
                                <input type="date" class="inp">
                            </div>
                            <div>
                                <label class="lbl">Ends</label>
                                <input type="date" class="inp">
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
                                <option>Active</option>
                                <option>Closed</option>
                                <option>Draft</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.poll.list') }}" class="btn btn-ghost">Cancel</a>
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
                            <p class="text-sm font-medium">Show on homepage</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show results before voting</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">One vote per IP / device</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Require login</p>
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
