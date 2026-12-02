<section class="mt-4 -mx-4 px-4 py-10 bg-[#16181d] text-white rounded-none md:rounded-2xl md:mx-0 md:px-8" data-reveal>

    <div class="flex justify-between items-center mb-5">
        <h2 class="font-serif text-xl font-bold flex items-center gap-2">
            <span class="w-1.5 h-5 bg-brand rounded"></span>
            Video Gallery
        </h2>
        <a href="{{ route('video.details') }}" class="text-sm text-gray-300 hover:text-white">View all →</a>
    </div>

    <div class="grid lg:grid-cols-3 gap-5">

        <a href="{{ route('video.details') }}" class="lg:col-span-2 group relative block img-wrap aspect-video">
            <img loading="lazy" src="https://picsum.photos/seed/vid0/1000/560" alt="">
            <span class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></span>
            <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 rounded-full bg-brand grid place-items-center group-hover:scale-110 transition">
                <svg class="w-7 h-7 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 5v14l11-7z" fill="currentColor" />
                </svg>
            </span>
            <h3 class="absolute bottom-4 left-4 right-4 font-serif text-xl font-bold">Hilsa production rises 8% thanks to ban season</h3>
        </a>

        <div class="space-y-4">

            <a href="{{ route('video.details') }}" class="flex gap-3 group">
                <div class="relative img-wrap w-36 aspect-video shrink-0">
                    <img loading="lazy" src="https://picsum.photos/seed/vid1/300/170" alt="">
                    <span class="absolute bottom-1 right-1 bg-black/70 text-[10px] px-1 rounded">03:11</span>
                </div>
                <h3 class="text-sm font-semibold leading-snug group-hover:text-red-300 clamp-3">Experts call for stronger climate finance at COP31</h3>
            </a>

            <a href="{{ route('video.details') }}" class="flex gap-3 group">
                <div class="relative img-wrap w-36 aspect-video shrink-0">
                    <img loading="lazy" src="https://picsum.photos/seed/vid2/300/170" alt="">
                    <span class="absolute bottom-1 right-1 bg-black/70 text-[10px] px-1 rounded">04:12</span>
                </div>
                <h3 class="text-sm font-semibold leading-snug group-hover:text-red-300 clamp-3">Bangla film wins award at Busan festival</h3>
            </a>

            <a href="{{ route('video.details') }}" class="flex gap-3 group">
                <div class="relative img-wrap w-36 aspect-video shrink-0">
                    <img loading="lazy" src="https://picsum.photos/seed/vid3/300/170" alt="">
                    <span class="absolute bottom-1 right-1 bg-black/70 text-[10px] px-1 rounded">05:13</span>
                </div>
                <h3 class="text-sm font-semibold leading-snug group-hover:text-red-300 clamp-3">New textbooks to reach students by January 1</h3>
            </a>

            <a href="{{ route('video.details') }}" class="flex gap-3 group">
                <div class="relative img-wrap w-36 aspect-video shrink-0">
                    <img loading="lazy" src="https://picsum.photos/seed/vid4/300/170" alt="">
                    <span class="absolute bottom-1 right-1 bg-black/70 text-[10px] px-1 rounded">06:14</span>
                </div>
                <h3 class="text-sm font-semibold leading-snug group-hover:text-red-300 clamp-3">RMG minimum wage board to hold meeting today</h3>
            </a>

        </div>

    </div>

</section>
