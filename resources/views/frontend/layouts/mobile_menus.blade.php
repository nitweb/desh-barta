<!-- Mobile drawer -->
<div id="drawer" class="hidden fixed inset-0 z-50">

    <div data-drawer-close class="absolute inset-0 bg-black/50"></div>

    <aside class="absolute left-0 top-0 h-full w-80 max-w-[85%] overflow-y-auto p-5" style="background:var(--paper)">

        <div class="flex justify-between items-center mb-6">
            <img src="{{ asset('assets/frontend/images/logo.svg') }}" alt="DeshBarta" class="h-9">
            <button data-drawer-close aria-label="Close"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <ul class="divide-y line text-[15px] font-semibold">
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Bangladesh</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Politics</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Business</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">World</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Sports</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Entertainment</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Opinion</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Tech</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Lifestyle</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Education</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Health</a></li>
            <li class="line"><a href="{{ route('category.details') }}" class="block py-3">Environment</a></li>
        </ul>

        <div class="mt-6 grid grid-cols-2 gap-2 text-sm">
            <a href="{{ route('epaper.details') }}" class="card rounded p-2 text-center">E-Paper</a>
            <a href="{{ route('video.details') }}" class="card rounded p-2 text-center">Videos</a>
            <a href="{{ route('photo.details') }}" class="card rounded p-2 text-center">Photos</a>
            <a href="{{ route('archive') }}" class="card rounded p-2 text-center">Archive</a>
        </div>

    </aside>

</div>
