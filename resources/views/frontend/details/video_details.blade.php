@extends('frontend.dashboard')
@section('frontend_title', 'Videos – DeshBarta')
@section('frontend_contents')

    @include('frontend.layouts.page_masthead', ['crumb' => 'Videos', 'label' => 'Watch', 'heading' => 'Videos'])

    <a href="{{ route('video.details') }}" class="np-hero">
        <img src="https://picsum.photos/seed/vlead/1200/600" alt="">
        <span class="np-play" aria-hidden="true">▶</span>
        <div>
            <p class="np-label">Featured video · 4:32</p>
            <h2>Inside the northern fields where solar irrigation is changing farming</h2>
        </div>
    </a>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6" data-infinite>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv0/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Dengue cases decline as winter sets in</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv1/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv2/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">RMG minimum wage board to hold meeting today</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv3/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Govt to award laptops to 1,500 top SSC achievers</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv4/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">RMG minimum wage board to hold meeting today</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv5/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Bangladesh, Singapore sign MoU on carbon market cooperation</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv6/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Tigers clinch thriller to level series against New Zealand</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv7/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Tigers clinch thriller to level series against New Zealand</h3>
        </a>
        <a href="#" class="group block">
            <div class="relative img-wrap aspect-video">
                <img loading="lazy" src="https://picsum.photos/seed/vv8/800/450" alt="">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="w-14 h-14 rounded-full bg-brand text-white grid place-items-center">
                        <svg class="w-6 h-6 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5v14l11-7z" fill="currentColor" />
                        </svg>
                    </span>
                </span>
            </div>
            <h3 class="headline font-bold mt-2">Flash floods hit northern districts, thousands stranded</h3>
        </a>
    </div>
    @include('frontend.layouts.load_more')

@endsection
