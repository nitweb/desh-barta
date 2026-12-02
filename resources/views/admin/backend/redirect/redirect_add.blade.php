@extends('admin.dashboard')
@section('admin_title', 'Add New Redirect · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Redirect</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Redirect</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.seo.list') }}" class="btn btn-ghost">Back to SEO</a>
        </div>
    </div>
    <form data-demo="Add New Redirect saved successfully" data-redirect-after="{{ route('admin.seo.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Redirect</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">From path *</label>
                            <input type="text" class="inp" placeholder="/old-url" value="">
                        </div>
                        <div>
                            <label class="lbl">To URL *</label>
                            <input type="text" class="inp" placeholder="/new-url" value="">
                        </div>
                        <div>
                            <label class="lbl">Type</label>
                            <select class="inp">
                                <option>301 Permanent</option>
                                <option>302 Temporary</option>
                                <option>410 Gone</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Hits</label>
                            <input type="text" class="inp" placeholder="" value="">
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
                                <option>Disabled</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.seo.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
