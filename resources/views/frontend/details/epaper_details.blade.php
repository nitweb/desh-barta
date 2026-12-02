@extends('frontend.dashboard')
@section('frontend_title', 'E-Paper – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>E-Paper</span>
    </nav>
    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">E-Paper</h1>
    <div class="flex gap-3 mt-6">
        <input type="date" class="border line rounded-lg px-3 py-2 bg-transparent">
        <a href="#" class="bg-brand text-white rounded-lg px-4 py-2 text-sm font-semibold">Download PDF</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-6">
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep0/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 1</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep1/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 2</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep2/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 3</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep3/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 4</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep4/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 5</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep5/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 6</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep6/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 7</p>
        </a>
        <a href="#" class="block">
            <div class="img-wrap aspect-[3/4] shadow">
                <img loading="lazy" src="https://picsum.photos/seed/ep7/300/400" alt="">
            </div>
            <p class="text-sm text-center mt-2 font-semibold">Page 8</p>
        </a>
    </div>

@endsection
