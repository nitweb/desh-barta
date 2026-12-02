@extends('admin.dashboard')
@section('admin_title', 'Add New Menu · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Menu</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Menu</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.menu.list') }}" class="btn btn-ghost">Back to Menus</a>
        </div>
    </div>
    <form data-demo="Add New Menu saved successfully" data-redirect-after="{{ route('admin.menu.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Menu</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Menu name *</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Location</label>
                            <select class="inp">
                                <option>Header – main</option>
                                <option>Top bar</option>
                                <option>Footer – Sections</option>
                                <option>Footer – Company</option>
                                <option>Mobile drawer</option>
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
                            <a href="{{ route('admin.menu.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </form>

@endsection
