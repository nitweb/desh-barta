<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 mt-6">
    <section class="card rounded-2xl ">
        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
            <h2 class="font-semibold">Pending Comments</h2>
            <a href="{{ route('admin.comment.list') }}" class="text-sm brand font-semibold">All →</a>
        </div>
        <div class="p-5">
            <div class="flex gap-3 py-3 border-b line last:border-0" data-item>
                <img src="https://i.pravatar.cc/60?img=20" class="w-9 h-9 rounded-full" alt="">
                <div class="flex-1 text-sm">
                    <p>
                        <b>Rafiq</b> <span class="muted text-xs">on “Govt unveils Tk 14,000cr pla…”</span>
                    </p>
                    <p class="mt-0.5">Great report, very informative.</p>
                    <div class="flex gap-3 mt-1.5 text-xs font-semibold">
                        <button data-toast="Comment approved" class="text-emerald-600">Approve</button>
                        <button data-toast="Marked as spam" class="text-amber-600">Spam</button>
                        <button data-confirm="Delete comment?" class="text-rose-600">Delete</button>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 py-3 border-b line last:border-0" data-item>
                <img src="https://i.pravatar.cc/60?img=21" class="w-9 h-9 rounded-full" alt="">
                <div class="flex-1 text-sm">
                    <p>
                        <b>Nusrat</b> <span class="muted text-xs">on “Dhaka metro rail extends ser…”</span>
                    </p>
                    <p class="mt-0.5">Great report, very informative.</p>
                    <div class="flex gap-3 mt-1.5 text-xs font-semibold">
                        <button data-toast="Comment approved" class="text-emerald-600">Approve</button>
                        <button data-toast="Marked as spam" class="text-amber-600">Spam</button>
                        <button data-confirm="Delete comment?" class="text-rose-600">Delete</button>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 py-3 border-b line last:border-0" data-item>
                <img src="https://i.pravatar.cc/60?img=22" class="w-9 h-9 rounded-full" alt="">
                <div class="flex-1 text-sm">
                    <p>
                        <b>Tanvir</b> <span class="muted text-xs">on “Bangladesh, Singapore sign M…”</span>
                    </p>
                    <p class="mt-0.5">Great report, very informative.</p>
                    <div class="flex gap-3 mt-1.5 text-xs font-semibold">
                        <button data-toast="Comment approved" class="text-emerald-600">Approve</button>
                        <button data-toast="Marked as spam" class="text-amber-600">Spam</button>
                        <button data-confirm="Delete comment?" class="text-rose-600">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="card rounded-2xl ">
        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
            <h2 class="font-semibold">Traffic Sources</h2>
        </div>
        <div class="p-5">
            <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" style="background:#9f1d2b"></span>Google Search</span>
                <b class="tabular-nums">42%</b>
            </div>
            <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" style="background:#2563eb"></span>Facebook</span>
                <b class="tabular-nums">28%</b>
            </div>
            <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" style="background:#059669"></span>Direct</span>
                <b class="tabular-nums">16%</b>
            </div>
            <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" style="background:#111"></span>X / Twitter</span>
                <b class="tabular-nums">6%</b>
            </div>
            <div class="flex items-center justify-between py-2.5 border-b line last:border-0 text-sm">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" style="background:#d4a017"></span>Others</span>
                <b class="tabular-nums">8%</b>
            </div>
        </div>
    </section>
    <section class="card rounded-2xl ">
        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
            <h2 class="font-semibold">Recent Activity</h2>
            <a href="{{ route('admin.activity.log.list') }}" class="text-sm brand font-semibold">Log →</a>
        </div>
        <div class="p-5">
            <ul class="space-y-4 text-sm">
                <li class="flex gap-3">
                    <span class="mt-1.5 w-2 h-2 rounded-full bg-brand shrink-0"></span>
                    <div>
                        <p>
                            <b>{{ Auth::guard('admin')->user()->name }}</b> published “Rooppur plant…”
                        </p>
                        <p class="text-[11px] muted">2 min ago</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-1.5 w-2 h-2 rounded-full bg-brand shrink-0"></span>
                    <div>
                        <p>
                            <b>Online Desk</b> updated breaking news
                        </p>
                        <p class="text-[11px] muted">14 min ago</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-1.5 w-2 h-2 rounded-full bg-brand shrink-0"></span>
                    <div>
                        <p>
                            <b>Sports Desk</b> uploaded 8 photos
                        </p>
                        <p class="text-[11px] muted">32 min ago</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-1.5 w-2 h-2 rounded-full bg-brand shrink-0"></span>
                    <div>
                        <p>
                            <b>Admin</b> changed homepage layout
                        </p>
                        <p class="text-[11px] muted">1h ago</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>
</div>
