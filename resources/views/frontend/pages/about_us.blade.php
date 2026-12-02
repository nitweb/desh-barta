@extends('frontend.dashboard')
@section('frontend_title', 'About Us – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'About Us',
        'kicker' => 'Since 2002',
        'title' => 'Journalism that stands for the people',
        'lead' => 'DeshBarta is an independent English-language daily delivering fearless, accurate and timely journalism from Bangladesh and beyond.',
        'image' => 'photo-1504711434969-e33886168f5c',
    ])

    {{-- Sample figures: replace with verified numbers before going live --}}
    <div class="pg-stats">
        @foreach (['24+' => 'Years of reporting', '64' => 'Districts covered', '120+' => 'Journalists', '24/7' => 'Live news desk'] as $value => $label)
            <div><strong>{{ $value }}</strong><span>{{ $label }}</span></div>
        @endforeach
    </div>

    <section class="pg-section pg-split">
        <div>
            <p class="pg-kicker">Our story</p>
            <h2 class="pg-title">From a small newsroom to a national voice</h2>
            <p>DeshBarta began in 2002 with a simple belief: readers deserve facts first. What started as a modest daily in Dhaka has grown into a newsroom covering politics, business, sport, culture and the stories of every district.</p>
            <p>Today we publish around the clock, combining on-the-ground reporting with careful editing and clear explanation.</p>
            <blockquote>“Truth, trust and tomorrow are not a slogan. They are our daily checklist.”</blockquote>
        </div>
        <div class="pg-collage">
            <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=900&q=75" data-fallback="https://picsum.photos/seed/paper/900/1100" alt="Reading a newspaper" loading="lazy">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=75" data-fallback="https://picsum.photos/seed/team/600/450" alt="Team working together" loading="lazy">
        </div>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'What guides us', 'title' => 'Our principles'])
        <div class="pg-grid pg-3">
            @foreach ([
                'Accuracy' => 'Every story is checked against sources before it is published, and mistakes are corrected openly.',
                'Independence' => 'Editorial decisions are made by editors, never by advertisers or political interests.',
                'Fairness' => 'We seek every relevant side and give people a chance to respond.',
            ] as $name => $text)
                <div class="pg-card">
                    <span class="pg-num">0{{ $loop->iteration }}</span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Milestones', 'title' => 'Our journey'])
        <ol class="pg-timeline">
            @foreach ([
                '2002' => ['First edition', 'DeshBarta starts publishing from Dhaka.'],
                '2009' => ['Online newsroom', 'The website brings breaking news to readers worldwide.'],
                '2016' => ['Video and multimedia', 'A dedicated team begins video and photo storytelling.'],
                '2026' => ['Digital first', 'A redesigned platform built for mobile readers.'],
            ] as $year => $item)
                <li><strong>{{ $year }}</strong><h3>{{ $item[0] }}</h3><p>{{ $item[1] }}</p></li>
            @endforeach
        </ol>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Inside the newsroom', 'title' => 'The desks behind the headlines'])
        <div class="pg-grid pg-4">
            @foreach ([
                ['National Desk', 'Politics, policy and districts', 'photo-1557804506-669a67965ba0'],
                ['Business Desk', 'Economy, markets and trade', 'photo-1460925895917-afdab827c52f'],
                ['Sports Desk', 'Cricket, football and more', 'photo-1461896836934-ffe607ba8211'],
                ['Multimedia', 'Video, photo and graphics', 'photo-1492691527719-9d1e07e534b4'],
            ] as [$name, $text, $img])
                <figure class="pg-photo">
                    <img src="https://images.unsplash.com/{{ $img }}?auto=format&fit=crop&w=600&q=75" data-fallback="https://picsum.photos/seed/{{ $img }}/600/750" alt="{{ $name }}" loading="lazy">
                    <figcaption><h3>{{ $name }}</h3><p>{{ $text }}</p></figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    @include('frontend.pages.partials.cta', ['title' => 'Have a story we should hear?', 'text' => 'Our news desk reads every tip.', 'url' => route('contact.us'), 'label' => 'Contact the newsroom'])

@endsection
