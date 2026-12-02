@extends('admin.dashboard')
@section('admin_title', 'Breaking News · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Breaking News</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Breaking News</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.breaking.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Add Breaking</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <section class="card rounded-2xl ">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                <h2 class="font-semibold">Add Breaking News</h2>
            </div>
            <div class="p-5">
                <form data-demo="Breaking news added" class="space-y-4">
                    <div>
                        <label class="lbl">Headline *</label>
                        <textarea rows="2" class="inp" placeholder="Short, punchy headline"></textarea>
                    </div>
                    <div>
                        <label class="lbl">Link to post (optional)</label>
                        <select class="inp">
                            <option>— None —</option>
                            <option>Govt unveils Tk 14,000cr plan to modernise agriculture</option>
                            <option>Dhaka metro rail extends service hours</option>
                            <option>Bangladesh, Singapore sign MoU on carbon market</option>
                            <option>Exports to EU rise 12% despite slowdown</option>
                            <option>Flash floods hit northern districts</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Expires at</label>
                        <input type="datetime-local" class="inp">
                    </div>
                    <div class="rounded-xl border line px-4">
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Show on ticker</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3 border-b line last:border-0">
                            <div>
                                <p class="text-sm font-medium">Send push notification</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox">
                                <span></span>
                            </label>
                        </div>
                    </div>
                    <button class="btn btn-primary w-full">Add to Ticker</button>
                </form>
            </div>
        </section>
        <div class="xl:col-span-2 space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Ticker Settings</h2>
                    <span class="badge b-green">● Live</span>
                </div>
                <div class="p-5">
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="lbl">Label</label>
                            <input type="text" class="inp" placeholder="" value="BREAKING">
                        </div>
                        <div>
                            <label class="lbl">Speed</label>
                            <select class="inp">
                                <option>Normal</option>
                                <option>Slow</option>
                                <option>Fast</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl">Max items</label>
                            <input type="number" class="inp" placeholder="" value="8">
                        </div>
                    </div>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Live Ticker Items <span class='muted text-xs font-normal'>(drag to reorder)</span>
                    </h2>
                </div>
                <div class="p-5">
                    <ul data-sortable class="space-y-2">
                        <li draggable="true" data-item class="flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">Govt unveils Tk 14,000cr plan to modernise agriculture</span>
                            <span class="text-[11px] muted hidden sm:inline">expires in 2h</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                            <a href="{{ route('admin.breaking.edit') }}" class="muted" aria-label="Edit">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4L19 9l-4-4L4 16z" />
                                </svg>
                            </a>
                            <button data-confirm="Remove?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" data-item class="flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">Dhaka metro rail extends service hours</span>
                            <span class="text-[11px] muted hidden sm:inline">expires in 3h</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                            <a href="{{ route('admin.breaking.edit') }}" class="muted" aria-label="Edit">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4L19 9l-4-4L4 16z" />
                                </svg>
                            </a>
                            <button data-confirm="Remove?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" data-item class="flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">Bangladesh, Singapore sign MoU on carbon market</span>
                            <span class="text-[11px] muted hidden sm:inline">expires in 4h</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                            <a href="{{ route('admin.breaking.edit') }}" class="muted" aria-label="Edit">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4L19 9l-4-4L4 16z" />
                                </svg>
                            </a>
                            <button data-confirm="Remove?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" data-item class="flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">Exports to EU rise 12% despite slowdown</span>
                            <span class="text-[11px] muted hidden sm:inline">expires in 5h</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                            <a href="{{ route('admin.breaking.edit') }}" class="muted" aria-label="Edit">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4L19 9l-4-4L4 16z" />
                                </svg>
                            </a>
                            <button data-confirm="Remove?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" data-item class="flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">Flash floods hit northern districts</span>
                            <span class="text-[11px] muted hidden sm:inline">expires in 6h</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                            <a href="{{ route('admin.breaking.edit') }}" class="muted" aria-label="Edit">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4L19 9l-4-4L4 16z" />
                                </svg>
                            </a>
                            <button data-confirm="Remove?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" data-item class="flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)]">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">Tigers clinch thriller against New Zealand</span>
                            <span class="text-[11px] muted hidden sm:inline">expires in 7h</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span></span>
                            </label>
                            <a href="{{ route('admin.breaking.edit') }}" class="muted" aria-label="Edit">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4L19 9l-4-4L4 16z" />
                                </svg>
                            </a>
                            <button data-confirm="Remove?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
    </div>

@endsection
