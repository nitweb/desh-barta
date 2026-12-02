<div class="grid xl:grid-cols-3 gap-6 mt-6">
    <section class="card rounded-2xl xl:col-span-2">
        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
            <h2 class="font-semibold">Traffic Overview</h2>
            <select class="inp !w-auto !py-1.5 text-xs">
                <option>Last 14 days</option>
                <option>Last 30 days</option>
                <option>This year</option>
            </select>
        </div>
        <div class="p-5">
            <div class="flex flex-wrap gap-6 mb-4 text-sm">
                <div>
                    <p class="muted text-xs">Visitors</p>
                    <p class="font-bold text-lg">1.2M</p>
                </div>
                <div>
                    <p class="muted text-xs">Page views</p>
                    <p class="font-bold text-lg">4.8M</p>
                </div>
                <div>
                    <p class="muted text-xs">Avg. time</p>
                    <p class="font-bold text-lg">3m 42s</p>
                </div>
                <div>
                    <p class="muted text-xs">Bounce</p>
                    <p class="font-bold text-lg">41%</p>
                </div>
            </div>
            <svg viewBox="0 0 600 200" class="w-full h-56" preserveAspectRatio="none" role="img" aria-label="Traffic chart">
                <defs>
                    <linearGradient id="g" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0" stop-color="#9f1d2b" stop-opacity=".25" />
                        <stop offset="1" stop-color="#9f1d2b" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <line x1="0" x2="600" y1="50.0" y2="50.0" stroke="var(--line)" stroke-dasharray="4 4" />
                <line x1="0" x2="600" y1="100.0" y2="100.0" stroke="var(--line)" stroke-dasharray="4 4" />
                <line x1="0" x2="600" y1="150.0" y2="150.0" stroke="var(--line)" stroke-dasharray="4 4" />
                <polygon points="0,200 0.0,142.1 46.2,124.2 92.3,133.9 138.5,103.6 184.6,114.6 230.8,82.9 276.9,92.6 323.1,73.3 369.2,78.8 415.4,56.7 461.5,67.8 507.7,34.7 553.8,48.5 600.0,18.2 600,200" fill="url(#g)" />
                <polyline points="0.0,142.1 46.2,124.2 92.3,133.9 138.5,103.6 184.6,114.6 230.8,82.9 276.9,92.6 323.1,73.3 369.2,78.8 415.4,56.7 461.5,67.8 507.7,34.7 553.8,48.5 600.0,18.2" fill="none" stroke="var(--brand)" stroke-width="2.5" vector-effect="non-scaling-stroke" stroke-linejoin="round" />
            </svg>
            <div class="flex justify-between text-[11px] muted mt-2">
                <span>15 Nov</span>
                <span>21 Nov</span>
                <span>28 Nov</span>
            </div>
        </div>
    </section>
    <section class="card rounded-2xl ">
        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
            <h2 class="font-semibold">Top Categories</h2>
        </div>
        <div class="p-5">
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-28 truncate">Bangladesh</span>
                    <div class="flex-1 h-2.5 rounded-full bg-black/5 dark:bg-white/10">
                        <div class="h-full rounded-full bg-brand" style="width:86%">
                        </div>
                    </div>
                    <span class="w-10 text-right tabular-nums muted text-xs">86%</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-28 truncate">Politics</span>
                    <div class="flex-1 h-2.5 rounded-full bg-black/5 dark:bg-white/10">
                        <div class="h-full rounded-full bg-brand" style="width:72%">
                        </div>
                    </div>
                    <span class="w-10 text-right tabular-nums muted text-xs">72%</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-28 truncate">Sports</span>
                    <div class="flex-1 h-2.5 rounded-full bg-black/5 dark:bg-white/10">
                        <div class="h-full rounded-full bg-brand" style="width:64%">
                        </div>
                    </div>
                    <span class="w-10 text-right tabular-nums muted text-xs">64%</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-28 truncate">Business</span>
                    <div class="flex-1 h-2.5 rounded-full bg-black/5 dark:bg-white/10">
                        <div class="h-full rounded-full bg-brand" style="width:51%">
                        </div>
                    </div>
                    <span class="w-10 text-right tabular-nums muted text-xs">51%</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-28 truncate">Entertainment</span>
                    <div class="flex-1 h-2.5 rounded-full bg-black/5 dark:bg-white/10">
                        <div class="h-full rounded-full bg-brand" style="width:44%">
                        </div>
                    </div>
                    <span class="w-10 text-right tabular-nums muted text-xs">44%</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-28 truncate">World</span>
                    <div class="flex-1 h-2.5 rounded-full bg-black/5 dark:bg-white/10">
                        <div class="h-full rounded-full bg-brand" style="width:38%">
                        </div>
                    </div>
                    <span class="w-10 text-right tabular-nums muted text-xs">38%</span>
                </div>
            </div>
        </div>
    </section>
</div>
