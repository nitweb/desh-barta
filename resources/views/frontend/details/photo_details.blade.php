@extends('frontend.dashboard')
@section('frontend_title', 'Photo Stories – DeshBarta')
@section('frontend_contents')

    @include('frontend.layouts.page_masthead', ['crumb' => 'Photo Stories', 'label' => 'In pictures', 'heading' => 'Photo Stories'])

    <div data-lightbox>
        <a href="#" class="np-hero">
            <img src="https://picsum.photos/seed/plead/1200/600" alt="">
            <div>
                <p class="np-label">Photo of the day</p>
                <h2>Winter morning on the Padma as boats set out through the fog</h2>
            </div>
        </a>
    </div>
    <div data-lightbox class="np-photos columns-1 sm:columns-2 lg:columns-3 gap-5 mt-6">
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp0/600/400" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Flash floods hit northern districts, thousands stranded</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp1/600/500" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Govt to award laptops to 1,500 top SSC achievers</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp2/600/500" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Flash floods hit northern districts, thousands stranded</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp3/600/500" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Air quality worsens as dry season begins</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp4/600/700" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">New textbooks to reach students by January 1</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp5/600/400" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Hilsa production rises 8% thanks to ban season</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp6/600/500" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Flash floods hit northern districts, thousands stranded</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp7/600/400" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Govt unveils Tk 14,000cr plan to modernise agriculture</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp8/600/500" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Exports to EU rise 12% despite global slowdown</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp9/600/500" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Flash floods hit northern districts, thousands stranded</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp10/600/700" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Remittance inflow hits record high in November</p>
        </a>
        <a href="#" class="block mb-5 break-inside-avoid">
            <div class="img-wrap">
                <img loading="lazy" src="https://picsum.photos/seed/pp11/600/400" alt="">
            </div>
            <p class="headline text-sm font-semibold mt-2">Govt unveils Tk 14,000cr plan to modernise agriculture</p>
        </a>
    </div>

    <div class="np-below">
        @include('frontend.layouts.most_read')
    </div>

@endsection
