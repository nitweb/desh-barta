@extends('admin.dashboard')
@section('admin_title', 'Messages · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Messages</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Messages</h1>
        </div>
        <div class="flex flex-wrap gap-2">
        </div>
    </div>
    <section class="card rounded-2xl overflow-hidden grid md:grid-cols-[340px_1fr] min-h-[560px]">
        <div class="border-b md:border-b-0 md:border-r line">
            <div class="p-3 border-b line">
                <input type="search" class="inp" placeholder="Search messages">
            </div>
            <a href="{{ route('admin.message.view') }}" class="block px-4 py-3 border-b line hover:bg-[var(--brand-soft)] bg-[var(--brand-soft)]">
                <div class="flex justify-between">
                    <b class="text-sm">Karim Uddin</b>
                    <span class="text-[11px] muted">1h</span>
                </div>
                <p class="text-sm font-medium truncate">Advertising inquiry</p>
                <p class="text-xs muted truncate">Hello, I would like to know about…</p>
            </a>
            <a href="{{ route('admin.message.view') }}" class="block px-4 py-3 border-b line hover:bg-[var(--brand-soft)] ">
                <div class="flex justify-between">
                    <b class="text-sm">Sumaiya Akter</b>
                    <span class="text-[11px] muted">2h</span>
                </div>
                <p class="text-sm font-medium truncate">Correction request</p>
                <p class="text-xs muted truncate">Hello, I would like to know about…</p>
            </a>
            <a href="{{ route('admin.message.view') }}" class="block px-4 py-3 border-b line hover:bg-[var(--brand-soft)] ">
                <div class="flex justify-between">
                    <b class="text-sm">Rahim Traders</b>
                    <span class="text-[11px] muted">3h</span>
                </div>
                <p class="text-sm font-medium truncate">Press release</p>
                <p class="text-xs muted truncate">Hello, I would like to know about…</p>
            </a>
            <a href="{{ route('admin.message.view') }}" class="block px-4 py-3 border-b line hover:bg-[var(--brand-soft)] ">
                <div class="flex justify-between">
                    <b class="text-sm">Nadia Islam</b>
                    <span class="text-[11px] muted">4h</span>
                </div>
                <p class="text-sm font-medium truncate">News tip: Mirpur fire</p>
                <p class="text-xs muted truncate">Hello, I would like to know about…</p>
            </a>
            <a href="{{ route('admin.message.view') }}" class="block px-4 py-3 border-b line hover:bg-[var(--brand-soft)] ">
                <div class="flex justify-between">
                    <b class="text-sm">Hasan</b>
                    <span class="text-[11px] muted">5h</span>
                </div>
                <p class="text-sm font-medium truncate">Subscription issue</p>
                <p class="text-xs muted truncate">Hello, I would like to know about…</p>
            </a>
        </div>
        <div class="p-6">
            <div class="flex flex-wrap justify-between gap-3 pb-4 border-b line">
                <div>
                    <h2 class="font-semibold text-lg">Advertising inquiry</h2>
                    <p class="text-sm muted">Karim Uddin · karim@company.com · +880 1711-000000</p>
                </div>
                <div class="flex gap-2">
                    <span class="badge b-blue">Advertise</span>
                    <button data-confirm="Delete message?" class="text-rose-600">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                        </svg></button>
                </div>
            </div>
            <div class="py-5 text-sm leading-relaxed">Hello, we would like to run a homepage banner campaign for two weeks in December. Please share your rate card and available slots.<br>
                <br>Thanks,<br>Karim
            </div>
            <form data-demo="Reply sent" class="space-y-3 border-t line pt-5">
                <textarea rows="4" class="inp" placeholder="Write a reply…"></textarea>
                <button class="btn btn-primary">Send Reply</button>
            </form>
        </div>
    </section>

@endsection
