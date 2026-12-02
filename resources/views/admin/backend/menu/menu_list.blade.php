@extends('admin.dashboard')
@section('admin_title', 'Menus · DeshBarta Admin')
@section('admin_contents')

    <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
        <div>
            <nav class="text-xs muted" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--brand)]">Dashboard</a> / <span>Menus</span>
            </nav>
            <h1 class="font-serif text-2xl md:text-[1.7rem] font-black mt-1">Menus</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.menu.add') }}" class="btn btn-primary">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>Create Menu</a>
        </div>
    </div>
    <div class="grid xl:grid-cols-3 gap-6">
        <div class="space-y-6">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Select Menu</h2>
                </div>
                <div class="p-5">
                    <select class="inp">
                        <option>Main Menu (header)</option>
                        <option>Top Bar</option>
                        <option>Footer – Sections</option>
                        <option>Footer – Company</option>
                        <option>Mobile Drawer</option>
                    </select>
                </div>
            </section>
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Add Items</h2>
                </div>
                <div class="p-5">
                    <div data-tabs>
                        <div class="flex gap-4 text-sm border-b line mb-4" role="tablist">
                            <button role="tab" aria-selected="true" aria-controls="mC" class="tab pb-2 border-b-2 border-transparent font-semibold">Categories</button>
                            <button role="tab" aria-selected="false" aria-controls="mP" class="tab pb-2 border-b-2 border-transparent font-semibold">Pages</button>
                            <button role="tab" aria-selected="false" aria-controls="mL" class="tab pb-2 border-b-2 border-transparent font-semibold">Custom</button>
                        </div>
                        <div id="mC" class="space-y-2">
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Bangladesh</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Politics</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Business</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> World</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Sports</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Entertainment</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Opinion</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Tech</label>
                        </div>
                        <div id="mP" class="hidden space-y-2">
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> About Us</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Contact</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Advertise</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Privacy Policy</label>
                            <label class="flex gap-2 text-sm">
                                <input type="checkbox" class="accent-[#9f1d2b]"> Terms of Use</label>
                        </div>
                        <div id="mL" class="hidden space-y-3">
                            <input type="text" class="inp" placeholder="Label" value="">
                            <input type="text" class="inp" placeholder="https://" value="">
                        </div>
                        <button type="button" data-add-row="menuList" class="btn btn-ghost w-full mt-4">Add to Menu</button>
                    </div>
                </div>
            </section>
        </div>
        <div class="xl:col-span-2">
            <section class="card rounded-2xl ">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b line">
                    <h2 class="font-semibold">Menu Structure <span class='muted text-xs font-normal'>(drag to reorder, indent = sub-menu)</span>
                    </h2>
                </div>
                <div class="p-5">
                    <ul id="menuList" data-sortable class="space-y-2">
                        <li draggable="true" data-tpl class="hidden flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Bangladesh" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/bangladesh" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ml-8">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Dhaka" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/dhaka" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ml-8">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Chattogram" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/chattogram" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Politics" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/politics" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Business" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/business" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="World" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/world" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Sports" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/sports" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Entertainment" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/entertainment" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Opinion" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/opinion" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                        <li draggable="true" class=" flex items-center gap-3 border line rounded-xl px-3 py-2.5 cursor-move bg-[var(--card)] ">
                            <svg class="w-4 h-4 muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                            </svg>
                            <input class="inp !py-1.5 flex-1" value="Tech" aria-label="Label">
                            <input class="inp !py-1.5 flex-1 hidden sm:block" value="/tech" aria-label="URL">
                            <button type="button" data-confirm="Remove item?" class="text-rose-600">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" />
                                </svg></button>
                        </li>
                    </ul>
                    <button data-toast="Menu saved" class="btn btn-primary mt-5">Save Menu</button>
                </div>
            </section>
        </div>
    </div>

@endsection
