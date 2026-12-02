@extends('admin.dashboard')
@section('admin_title', 'Page Not Found · DeshBarta Admin')
@section('admin_contents')

    <header class="h-16 flex items-center justify-between px-5 md:px-8 border-b line">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/admin/images/logo.svg') }}" alt="DeshBarta" class="h-8 dark:brightness-150">
        </a>
        <button data-theme-toggle class="p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" aria-label="Toggle dark mode">
            <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
            </svg></button>
    </header>
    <main class="flex-1 grid place-items-center px-5 py-12">
        <div class="w-full max-w-3xl grid md:grid-cols-[1fr_1.1fr] gap-10 items-center">
            <div class="relative mx-auto w-full max-w-[300px]" aria-hidden="true">
                <div class="absolute inset-0 translate-x-3 translate-y-3 rounded-2xl bg-brand-soft">
                </div>
                <div class="relative card rounded-2xl p-5 shadow-xl rotate-[-3deg]">
                    <div class="flex justify-between items-center border-b-2 border-[var(--ink)] pb-2">
                        <span class="font-serif font-black text-sm">The Daily Admin</span>
                        <span class="text-[9px] muted">VOL. 404</span>
                    </div>
                    <p class="font-serif font-black text-6xl brand mt-3 leading-none">404</p>
                    <p class="font-serif font-bold text-sm mt-2 leading-snug">STORY NOT FOUND</p>
                    <div class="mt-3 space-y-1.5">
                        <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:100%">
                        </div>
                        <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:92%">
                        </div>
                        <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:97%">
                        </div>
                        <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:70%">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mt-3">
                        <div class="h-14 rounded bg-black/[.06] dark:bg-white/[.06]">
                        </div>
                        <div class="space-y-1.5">
                            <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:100%">
                            </div>
                            <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:85%">
                            </div>
                            <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:95%">
                            </div>
                            <div class="h-1.5 rounded bg-black/10 dark:bg-white/10" style="width:60%">
                            </div>
                        </div>
                    </div>
                    <span class="absolute -top-3 -right-3 rotate-12 bg-brand text-white text-[10px] font-bold px-2.5 py-1 rounded shadow">SPIKED</span>
                </div>
            </div>
            <div class="text-center md:text-left">
                <p class="text-xs font-bold uppercase tracking-[.2em] brand">Error 404</p>
                <h1 class="font-serif text-3xl md:text-4xl font-black mt-2 leading-tight">This page didn't make the edition.</h1>
                <p class="muted mt-3">The admin page you're looking for was moved, renamed or never existed. Try searching, or jump to one of these:</p>
                <form action="{{ route('admin.post.list') }}" class="relative mt-6">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input type="search" name="q" class="inp !pl-9 !py-3 !rounded-xl" placeholder="Search posts, users, settings…">
                </form>
                <div class="grid grid-cols-2 gap-2.5 mt-4 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="card rounded-xl px-3 py-3 flex items-center gap-2.5 hover:border-[var(--brand)] hover:text-[var(--brand)] transition">
                        <span class="w-8 h-8 rounded-lg bg-brand-soft brand grid place-items-center">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 11 12 3l9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" />
                            </svg></span>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.post.list') }}" class="card rounded-xl px-3 py-3 flex items-center gap-2.5 hover:border-[var(--brand)] hover:text-[var(--brand)] transition">
                        <span class="w-8 h-8 rounded-lg bg-brand-soft brand grid place-items-center">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8zM14 3v5h5M9 13h6M9 17h6" />
                            </svg></span>
                        <span class="font-medium">All Posts</span>
                    </a>
                    <a href="{{ route('admin.post.add') }}" class="card rounded-xl px-3 py-3 flex items-center gap-2.5 hover:border-[var(--brand)] hover:text-[var(--brand)] transition">
                        <span class="w-8 h-8 rounded-lg bg-brand-soft brand grid place-items-center">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" />
                            </svg></span>
                        <span class="font-medium">New Post</span>
                    </a>
                    <a href="{{ route('admin.setting.list') }}" class="card rounded-xl px-3 py-3 flex items-center gap-2.5 hover:border-[var(--brand)] hover:text-[var(--brand)] transition">
                        <span class="w-8 h-8 rounded-lg bg-brand-soft brand grid place-items-center">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                            </svg></span>
                        <span class="font-medium">Settings</span>
                    </a>
                </div>
                <div class="flex flex-wrap gap-2 mt-6 justify-center md:justify-start">
                    <button onclick="history.back()" class="btn btn-ghost">← Go back</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </main>
    <footer class="py-5 text-center text-xs muted">© 2026 DeshBarta Media Ltd. · Need help? <a href="mailto:it@deshbarta.com" class="brand">it@deshbarta.com</a>
    </footer>

@endsection
