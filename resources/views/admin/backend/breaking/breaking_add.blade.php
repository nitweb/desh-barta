@extends('admin.dashboard')
@section('admin_title', 'Add New Breaking News · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Breaking News</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Breaking News</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.breaking.list') }}" class="btn btn-ghost">Back to Breaking News</a>
        </div>
    </div>
    <form data-demo="Add New Breaking News saved successfully" data-redirect-after="{{ route('admin.breaking.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Breaking News</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Headline *</label>
                            <textarea rows="2" class="inp" placeholder="Short, punchy headline (max 120 chars)"></textarea>
                        </div>
                        <div>
                            <label class="lbl">Link to post</label>
                            <select class="inp">
                                <option>— None —</option>
                                <option>Govt unveils Tk 14,000cr plan to modernise agriculture</option>
                                <option>Dhaka metro rail extends service hours</option>
                                <option>Bangladesh, Singapore sign MoU on carbon market</option>
                                <option>Exports to EU rise 12% despite slowdown</option>
                                <option>Flash floods hit northern districts</option>
                                <option>Tigers clinch thriller against New Zealand</option>
                                <option>Remittance inflow hits record high</option>
                                <option>Experts call for stronger climate finance</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Or custom URL</label>
                            <input type="text" class="inp" placeholder="https://" value="">
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Starts at</label>
                                <input type="datetime-local" class="inp">
                            </div>
                            <div>
                                <label class="lbl">Expires at</label>
                                <input type="datetime-local" class="inp">
                            </div>
                        </div>
                        <div>
                            <label class="lbl">Priority</label>
                            <select class="inp">
                                <option>Normal</option>
                                <option>High (pin to first)</option>
                                <option>Urgent (red flash)</option>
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
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.breaking.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Delivery</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Show on ticker</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Send push notification</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Post to Facebook & X</p>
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
