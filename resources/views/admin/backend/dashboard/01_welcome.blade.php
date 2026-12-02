<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
    <div>
        <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Dashboard</h1>
        <p class="text-sm muted mt-1">Welcome back, {{ Auth::guard('admin')->user()->name }} — here's what's happening in your newsroom today.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('home') }}" class="btn btn-ghost" target="_blank">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 4h6v6M10 14 20 4M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5" />
            </svg>View Site</a>
        <a href="{{ route('admin.post.add') }}" class="btn btn-primary">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>New Post</a>
    </div>
</div>
