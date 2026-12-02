<div class="grid xl:grid-cols-3 gap-6 mt-6">
    <section class="card rounded-2xl xl:col-span-2">
        <div class="flex items-center justify-between px-5 py-4 border-b line">
            <h2 class="font-semibold">Recent Posts</h2>
            <a href="{{ route('admin.post.list') }}" class="text-sm brand font-semibold">View all →</a>
        </div>
        <div class="scroll-x">
            <table id="recent" class="tbl min-w-[720px]">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p0/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Govt unveils Tk 14,000cr plan to modernise agriculture</a>
                                    <p class="text-[11px] muted">⭐ Featured · ID #2048</p>
                                </div>
                            </div>
                        </td>
                        <td>Bangladesh</td>
                        <td>Staff Correspondent</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>15,795</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>10:44 PM</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4L19 9l-4-4L4 16z" />
                                    </svg>
                                </a>
                                <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p1/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Dhaka metro rail extends service hours</a>
                                    <p class="text-[11px] muted">🔴 Breaking · ID #2047</p>
                                </div>
                            </div>
                        </td>
                        <td>Politics</td>
                        <td>Online Desk</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>8,747</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>6:48 AM</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4L19 9l-4-4L4 16z" />
                                    </svg>
                                </a>
                                <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p2/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Bangladesh, Singapore sign MoU on carbon market</a>
                                    <p class="text-[11px] muted">ID #2046</p>
                                </div>
                            </div>
                        </td>
                        <td>Business</td>
                        <td>Sports Desk</td>
                        <td>
                            <span class="badge b-blue">● Scheduled</span>
                        </td>
                        <td>31,267</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>11:47 PM</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4L19 9l-4-4L4 16z" />
                                    </svg>
                                </a>
                                <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p3/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Exports to EU rise 12% despite slowdown</a>
                                    <p class="text-[11px] muted">ID #2045</p>
                                </div>
                            </div>
                        </td>
                        <td>World</td>
                        <td>Business Desk</td>
                        <td>
                            <span class="badge b-gray">● Pending</span>
                        </td>
                        <td>4,494</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>10:10 AM</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4L19 9l-4-4L4 16z" />
                                    </svg>
                                </a>
                                <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p4/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Flash floods hit northern districts</a>
                                    <p class="text-[11px] muted">⭐ Featured · ID #2044</p>
                                </div>
                            </div>
                        </td>
                        <td>Sports</td>
                        <td>{{ Auth::guard('admin')->user()->name }}</td>
                        <td>
                            <span class="badge b-green">● Published</span>
                        </td>
                        <td>30,951</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>5:45 PM</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4L19 9l-4-4L4 16z" />
                                    </svg>
                                </a>
                                <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[260px]">
                                <img src="https://picsum.photos/seed/p5/96/64" alt="" class="w-14 h-10 rounded-md object-cover bg-[#e7e2d8]" loading="lazy">
                                <div>
                                    <a href="{{ route('admin.post.add') }}" class="font-semibold hover:text-[var(--brand)] line-clamp-1">Tigers clinch thriller against New Zealand</a>
                                    <p class="text-[11px] muted">ID #2043</p>
                                </div>
                            </div>
                        </td>
                        <td>Entertainment</td>
                        <td>Staff Correspondent</td>
                        <td>
                            <span class="badge b-amber">● Draft</span>
                        </td>
                        <td>15,557</td>
                        <td>
                            <span class="text-xs muted whitespace-nowrap">28 Nov 2026<br>4:55 AM</span>
                        </td>
                        <td>
                            <div class="flex gap-1 justify-end">
                                <a href="{{ route('admin.post.edit') }}" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="Edit" aria-label="Edit">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4L19 9l-4-4L4 16z" />
                                    </svg>
                                </a>
                                <a href="{{ route('news.details') }}" target="_blank" class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/10 muted" title="View" aria-label="View">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <button data-confirm="This item will be permanently deleted. This action cannot be undone." class="p-1.5 rounded-md hover:bg-rose-500/10 text-rose-600" title="Delete" aria-label="Delete">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
    <div class="space-y-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Quick Draft</h2>
            </div>
            <div class="p-5">
                <form data-demo="Draft saved" class="space-y-3">
                    <input type="text" class="inp" placeholder="Headline" value="">
                    <textarea rows="4" class="inp" placeholder="What's happening?"></textarea>
                    <button class="btn btn-primary w-full">Save Draft</button>
                </form>
            </div>
        </section>
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Most Read Today</h2>
            </div>
            <div class="p-5">
                <ol class="space-y-3">
                    <li class="flex gap-3 text-sm">
                        <span class="font-serif font-black text-xl text-black/15 dark:text-white/20 w-6">1</span>
                        <div>
                            <a href="#" class="font-medium hover:text-[var(--brand)] line-clamp-2">Govt unveils Tk 14,000cr plan to modernise agriculture</a>
                            <p class="text-[11px] muted">39k views</p>
                        </div>
                    </li>
                    <li class="flex gap-3 text-sm">
                        <span class="font-serif font-black text-xl text-black/15 dark:text-white/20 w-6">2</span>
                        <div>
                            <a href="#" class="font-medium hover:text-[var(--brand)] line-clamp-2">Dhaka metro rail extends service hours</a>
                            <p class="text-[11px] muted">43k views</p>
                        </div>
                    </li>
                    <li class="flex gap-3 text-sm">
                        <span class="font-serif font-black text-xl text-black/15 dark:text-white/20 w-6">3</span>
                        <div>
                            <a href="#" class="font-medium hover:text-[var(--brand)] line-clamp-2">Bangladesh, Singapore sign MoU on carbon market</a>
                            <p class="text-[11px] muted">44k views</p>
                        </div>
                    </li>
                    <li class="flex gap-3 text-sm">
                        <span class="font-serif font-black text-xl text-black/15 dark:text-white/20 w-6">4</span>
                        <div>
                            <a href="#" class="font-medium hover:text-[var(--brand)] line-clamp-2">Exports to EU rise 12% despite slowdown</a>
                            <p class="text-[11px] muted">39k views</p>
                        </div>
                    </li>
                    <li class="flex gap-3 text-sm">
                        <span class="font-serif font-black text-xl text-black/15 dark:text-white/20 w-6">5</span>
                        <div>
                            <a href="#" class="font-medium hover:text-[var(--brand)] line-clamp-2">Flash floods hit northern districts</a>
                            <p class="text-[11px] muted">34k views</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>
    </div>
</div>
