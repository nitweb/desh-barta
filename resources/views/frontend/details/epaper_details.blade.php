@extends('frontend.dashboard')
@section('frontend_title', 'E-Paper – DeshBarta')
@section('frontend_contents')

    @include('frontend.layouts.page_masthead', ['crumb' => 'E-Paper', 'label' => 'Print edition', 'heading' => 'E-Paper'])
    <div class="np-box np-toolbar">
        <strong>Dhaka Edition</strong>
        <input type="date" class="border line rounded-lg px-3 py-2 bg-transparent">
        <a href="#" class="bg-brand text-white rounded-lg px-4 py-2 text-sm font-semibold">Download PDF</a>
    </div>
    <div class="np-pages grid grid-cols-2 md:grid-cols-4 gap-5 mt-6">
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

    <div class="np-below">
        @include('frontend.layouts.most_read')
    </div>

@endsection
