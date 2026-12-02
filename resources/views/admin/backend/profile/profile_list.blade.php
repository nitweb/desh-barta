@extends('admin.dashboard')
@section('admin_title', 'My Profile · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>My Profile</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">My Profile</h1>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl p-6 text-center">
            <img src="https://i.pravatar.cc/200?img=12" class="w-28 h-28 rounded-full mx-auto ring-4 ring-[var(--brand-soft)]" alt="">
            <h2 class="font-serif font-bold text-xl mt-4">{{ Auth::guard('admin')->user()->name }}</h2>
            <p class="text-sm muted">Super Admin · Editor</p>
            <div class="grid grid-cols-3 mt-5 pt-5 border-t line text-sm">
                <div>
                    <b class="block text-lg">1,240</b>
                    <span class="muted text-xs">Posts</span>
                </div>
                <div>
                    <b class="block text-lg">8.4M</b>
                    <span class="muted text-xs">Views</span>
                </div>
                <div>
                    <b class="block text-lg">6y</b>
                    <span class="muted text-xs">Member</span>
                </div>
            </div>
            <label class="btn btn-ghost w-full mt-5 cursor-pointer">Change photo<input type="file" class="sr-only">
            </label>
        </section>
        <div class="xl:col-span-2 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Profile Information</h2>
                </div>
                <div class="p-5">
                    <form data-demo="Profile updated" class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="lbl">Full name</label>
                            <input type="text" class="inp" placeholder="" value="{{ Auth::guard('admin')->user()->name }}">
                        </div>
                        <div>
                            <label class="lbl">Email</label>
                            <input type="text" class="inp" placeholder="" value="rahman@deshbarta.com">
                        </div>
                        <div>
                            <label class="lbl">Designation</label>
                            <input type="text" class="inp" placeholder="" value="Editor">
                        </div>
                        <div>
                            <label class="lbl">Phone</label>
                            <input type="text" class="inp" placeholder="" value="+880 1700-000000">
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label class="lbl">Author bio (shown on articles)</label>
                                <textarea rows="3" class="inp" placeholder=""></textarea>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Change Password</h2>
                </div>
                <div class="p-5">
                    <form data-demo="Password changed" class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="lbl">Current</label>
                            <input type="password" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">New</label>
                            <input type="password" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <label class="lbl">Confirm</label>
                            <input type="password" class="inp" placeholder="" value="">
                        </div>
                        <div>
                            <button class="btn btn-primary">Change Password</button>
                        </div>
                    </form>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Security</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Two-factor authentication</p>
                            <p class="text-xs muted">Use an authenticator app</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                        <div>
                            <p class="text-sm font-medium">Email me on new login</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection
