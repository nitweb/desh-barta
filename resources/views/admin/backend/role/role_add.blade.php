@extends('admin.dashboard')
@section('admin_title', 'Add New Role · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New Role</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New Role</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.role.list') }}" class="btn btn-ghost">Back to Roles & Permissions</a>
        </div>
    </div>
    <form data-demo="Add New Role saved successfully" data-redirect-after="{{ route('admin.role.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Role</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Role name *</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Slug</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Description</label>
                                <textarea rows="2" class="inp" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Permissions</h2>
                </div>
                <div class="p-5">
                    <div class="flex justify-end mb-3">
                        <label class="text-xs flex gap-2">
                            <input type="checkbox" data-perm-all class="accent-[#9f1d2b]"> Select all</label>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> View dashboard</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Create posts</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Edit own posts</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Edit others' posts</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Publish posts</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Delete posts</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage categories & tags</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage breaking news</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Moderate comments</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Upload media</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage homepage & menus</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage widgets</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage ads</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage users</label>
                        <label class="flex items-center gap-2 text-sm border line rounded-lg px-3 py-2.5">
                            <input type="checkbox" data-perm class="accent-[#9f1d2b]"> Manage settings & SEO</label>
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
                            <a href="{{ route('admin.role.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Users with this role</h2>
                </div>
                <div class="p-5">
                    <p class="text-sm">None yet</p>
                </div>
            </section>
        </div>
    </form>

@endsection
