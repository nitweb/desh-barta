<header class="sticky top-0 z-30 h-16 flex items-center gap-3 px-4 md:px-6 border-b line backdrop-blur" style="background:color-mix(in srgb,var(--paper) 88%,transparent)">
    <button data-side-open class="lg:hidden p-2 -ml-2" aria-label="Open menu">
        <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h10" />
        </svg></button>
    <div class="relative flex-1 max-w-md hidden sm:block">
        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
        </svg>
        <input id="globalSearch" type="search" placeholder="Search posts, users, settings…" class="inp !pl-9 !py-2 !rounded-full">
        <kbd class="hidden md:block absolute right-3 top-1/2 -translate-y-1/2 text-[10px] muted border line rounded px-1.5">Ctrl K</kbd>
    </div>
    <div class="ml-auto flex items-center gap-1.5">
        <span class="hidden md:block">
            <a href="{{ route('admin.post.add') }}" class="btn btn-primary !py-2">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg> New Post</a></span>
        <button data-theme-toggle class="p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" aria-label="Toggle dark mode">
            <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
            </svg></button>
        <div class="relative">
            <button data-dd="ddNotif" class="relative p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" aria-label="Notifications">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21h4" />
                </svg>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-brand"></span></button>
            <div id="ddNotif" data-dd-menu class="hidden absolute right-0 mt-2 w-80 max-w-[90vw] card rounded-xl shadow-xl overflow-hidden">
                <p class="px-4 py-3 border-b line font-semibold text-sm">Notifications</p>
                <a href="{{ route('admin.comment.list') }}" class="block px-4 py-3 border-b line text-sm hover:bg-[var(--brand-soft)]">12 new comments awaiting moderation<p class="text-xs muted mt-0.5">5 min ago</p>
                </a>
                <a href="{{ route('admin.post.list') }}" class="block px-4 py-3 border-b line text-sm hover:bg-[var(--brand-soft)]">Post submitted for review by Online Desk<p class="text-xs muted mt-0.5">20 min ago</p>
                </a>
                <a href="{{ route('admin.message.list') }}" class="block px-4 py-3 border-b line text-sm hover:bg-[var(--brand-soft)]">New contact message received<p class="text-xs muted mt-0.5">1h ago</p>
                </a>
                <a href="#" class="block text-center text-xs brand py-2.5 font-semibold">View all</a>
            </div>
        </div>
        <div class="relative">
            <button data-dd="ddUser" class="flex items-center gap-2 pl-1.5 pr-2 py-1 rounded-full hover:bg-black/5 dark:hover:bg-white/5">
                <img src="https://i.pravatar.cc/64?img=12" alt="" class="w-8 h-8 rounded-full">
                <span class="hidden md:block text-sm font-semibold">{{ Auth::guard('admin')->user()->name }}</span>
                <svg class="w-4 h-4 muted hidden md:block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg></button>
            <div id="ddUser" data-dd-menu class="hidden absolute right-0 mt-2 w-52 card rounded-xl shadow-xl py-1.5 text-sm">
                <a href="{{ route('admin.profile.list') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[var(--brand-soft)]">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg> My Profile</a>
                <a href="{{ route('admin.setting.list') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-[var(--brand-soft)]">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                    </svg> Settings</a>
                <form method="POST" action="{{ route('admin.logout') }}" data-logout>
@csrf
<button class="w-full flex items-center gap-2 px-4 py-2 hover:bg-[var(--brand-soft)] text-rose-600 border-t line mt-1">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 17l-5-5 5-5M5 12h11" />
                        </svg> Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>
