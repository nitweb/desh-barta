@extends('admin.dashboard')
@section('admin_title', 'Add New User · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Add New User</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Add New User</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.user.list') }}" class="btn btn-ghost">Back to Users</a>
        </div>
    </div>
    <form data-demo="Add New User saved successfully" data-redirect-after="{{ route('admin.user.list') }}" class="grid xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Account</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Full name *</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Username</label>
                            <input type="text" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Email *</label>
                            <input type="email" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Phone</label>
                            <input type="text" class="inp" placeholder="" value="">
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
                            <input type="text" class="inp" placeholder="" value="">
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
                            <textarea rows="3" class="inp" placeholder=""></textarea>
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
                    <h2 class="font-semibold">Set Password</h2>
                </div>
                <div class="p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Password *</label>
                            <input type="password" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Confirm</label>
                            <input type="password" class="inp" placeholder="" value="">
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
                                <option>Suspended</option>
                                <option>Pending</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.user.list') }}" class="btn btn-ghost">Cancel</a>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Avatar</h2>
                </div>
                <div class="p-5">
                    <label data-upload="uAv" class="drop rounded-xl p-5 flex flex-col items-center text-center cursor-pointer">
                        <img id="uAv" src="" class="hidden w-full rounded-lg mb-3 aspect-video object-cover" alt="Preview">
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
                            <input type="checkbox">
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Send login details by email</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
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
