@extends('admin.dashboard')
@section('admin_title', 'Edit User · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Edit User</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Edit User</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.user.list') }}" class="btn btn-ghost">Back to Users</a>
            <a href="{{ route('admin.user.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add New</a>
        </div>
    </div>
    <form data-demo="Edit User saved successfully" data-redirect-after="{{ route('admin.user.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Account</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Full name *</label>
                            <input type="text" class="inp" placeholder="" value="Farhana Haque">
                        </div>
                        <div>
                            <label class="lbl">Username</label>
                            <input type="text" class="inp" placeholder="" value="farhana">
                        </div>
                        <div>
                            <label class="lbl">Email *</label>
                            <input type="email" class="inp" placeholder="" value="farhana@deshbarta.com">
                        </div>
                        <div>
                            <label class="lbl">Phone</label>
                            <input type="text" class="inp" placeholder="" value="+880 1700-000000">
                        </div>
                        <div>
                            <label class="lbl">Role</label>
                            <select class="inp">
                                <option>Super Admin</option>
                                <option>Editor</option>
                                <option>Sub Editor</option>
                                <option>Reporter</option>
                                <option>Contributor</option>
                                <option>Moderator</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Designation</label>
                            <input type="text" class="inp" placeholder="" value="Senior Reporter">
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Author Profile (shown on articles)</h2>
                </div>
                <div class="p-5">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl">Bio</label>
                            <textarea rows="3" class="inp" placeholder="">Covers politics and governance.</textarea>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Facebook</label>
                                <input type="text" class="inp" placeholder="https://" value="">
                            </div>
                            <div>
                                <label class="lbl">X / Twitter</label>
                                <input type="text" class="inp" placeholder="https://" value="">
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl">Assigned categories</label>
                                <select class="inp">
                                    <option>All</option>
                                    <option>Bangladesh</option>
                                    <option>Politics</option>
                                    <option>Business</option>
                                    <option>World</option>
                                    <option>Sports</option>
                                    <option>Entertainment</option>
                                    <option>Opinion</option>
                                    <option>Tech</option>
                                    <option>Lifestyle</option>
                                    <option>Education</option>
                                    <option>Health</option>
                                    <option>Environment</option>
                                </select>
                            </div>
                            <div>
                                <label class="lbl">Desk</label>
                                <select class="inp">
                                    <option>National</option>
                                    <option>Business</option>
                                    <option>Sports</option>
                                    <option>Online</option>
                                    <option>Opinion</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Password</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">New password</label>
                            <input type="password" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Confirm</label>
                            <input type="password" class="inp" placeholder="" value="">
                        </div>
                    </div>
                    <p class="text-xs muted mt-2">Leave blank to keep current password.</p>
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
                                <option>Suspended</option>
                                <option>Pending</option>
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
                            <a href="{{ route('admin.user.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Update</button>
                        </div>
                        <button type="button" data-confirm="This user will be permanently deleted." data-redirect="{{ route('admin.user.list') }}" class="btn w-full text-rose-600 border border-rose-500/30 hover:bg-rose-500/10">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                            </svg> Delete User</button>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Avatar</h2>
                </div>
                <div class="p-5">
                    <label data-upload="uAv" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                        <img id="uAv" src="https://i.pravatar.cc/300?img=11" class="w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview" data-set=1>
                        <svg class="w-8 h-8 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4m-5 5 5-5 5 5M4 20h16" />
                        </svg>
                        <p class="text-sm font-medium mt-2">Profile photo</p>
                        <p class="text-[11px] muted">Square, min 200×200</p>
                        <input type="file" accept="image/*" class="sr-only">
                    </label>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Security</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Require 2FA</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Send login details by email</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Force password change on next login</p>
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
