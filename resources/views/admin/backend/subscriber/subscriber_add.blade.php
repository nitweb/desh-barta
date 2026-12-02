@extends('admin.dashboard')
@section('admin_title', 'Add New Subscriber · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Subscriber</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Subscriber</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.newsletter.list') }}" class="btn btn-ghost">Back to Newsletter</a>
        </div>
    </div>
    <form data-demo="Add New Subscriber saved successfully" data-redirect-after="{{ route('admin.newsletter.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Subscriber</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Email *</label>
                            <input type="email" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Name</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div class="md:col-span-2">
                            <p class="lbl">Lists</p>
                            <div class="flex flex-wrap gap-4 text-sm">
                                <label class="flex gap-2">
                                    <input type="checkbox" checked class="accent-[#9f1d2b]"> Morning Briefing</label>
                                <label class="flex gap-2">
                                    <input type="checkbox" checked class="accent-[#9f1d2b]"> Breaking Alerts</label>
                                <label class="flex gap-2">
                                    <input type="checkbox" class="accent-[#9f1d2b]"> Sports</label>
                                <label class="flex gap-2">
                                    <input type="checkbox" class="accent-[#9f1d2b]"> Business</label>
                                <label class="flex gap-2">
                                    <input type="checkbox" class="accent-[#9f1d2b]"> Weekly Digest</label>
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
                                <option>Unsubscribed</option>
                                <option>Bounced</option>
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
                    <h2 class="font-semibold">Consent</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Double opt-in confirmed</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Send welcome email</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
