@extends('frontend.dashboard')
@section('frontend_title', 'Advertise With Us – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'Advertise',
        'kicker' => 'Partner with DeshBarta',
        'title' => 'Put your brand beside stories people trust',
        'lead' => 'Reach engaged readers through display, native and video campaigns planned around your goals.',
        'image' => 'photo-1460925895917-afdab827c52f',
    ])

    {{-- Sample figures: replace with real analytics before going live --}}
    <div class="pg-stats">
        @foreach (['5M+' => 'Monthly page views', '1.8M' => 'Monthly readers', '72%' => 'Mobile audience', '4:30' => 'Avg. minutes on site'] as $value => $label)
            <div><strong>{{ $value }}</strong><span>{{ $label }}</span></div>
        @endforeach
    </div>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Formats', 'title' => 'Advertising options', 'sub' => 'Choose a placement that fits your message.'])
        <div class="pg-grid pg-3">
            @foreach ([
                ['Leaderboard', '728 × 90', 'Premium visibility at the top of key pages.', 'top'],
                ['Sidebar', '300 × 250', 'Steady presence alongside articles.', 'side'],
                ['In-article', '336 × 280', 'Placed within the reading flow.', 'mid'],
                ['Sponsored story', 'Native', 'Clearly labelled content that tells your story.', 'full'],
                ['Video', 'Pre-roll', 'Short spots before our video reports.', 'video'],
                ['Newsletter', 'Daily email', 'Reach subscribers in their inbox.', 'top'],
            ] as [$name, $size, $text, $type])
                <div class="pg-card">
                    <div class="pg-mock pg-mock-{{ $type }}" aria-hidden="true"><i></i><i></i><i></i><b></b></div>
                    <h3>{{ $name }} <small>{{ $size }}</small></h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Packages', 'title' => 'Plans for every scale'])
        <div class="pg-grid pg-3">
            @foreach ([
                ['Starter', 'For local businesses', ['Sidebar placement', '2-week campaign', 'Performance summary']],
                ['Growth', 'For growing brands', ['Leaderboard + sidebar', '1-month campaign', '1 sponsored story', 'Weekly reports']],
                ['Premium', 'For national campaigns', ['Homepage takeover', 'Video + newsletter', '3 sponsored stories', 'Dedicated manager']],
            ] as [$name, $for, $items])
                <div class="pg-card pg-plan {{ $loop->iteration === 2 ? 'is-featured' : '' }}">
                    @if ($loop->iteration === 2) <span class="pg-badge">Most popular</span> @endif
                    <h3>{{ $name }}</h3>
                    <p>{{ $for }}</p>
                    <strong>Rate on request</strong>
                    <ul>
                        @foreach ($items as $item) <li>{{ $item }}</li> @endforeach
                    </ul>
                    <a href="#enquiry" class="pg-btn pg-btn-line" data-pick="{{ $name }}">Choose {{ $name }}</a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'How it works', 'title' => 'Live in four steps'])
        <ol class="pg-timeline">
            @foreach (['Brief' => 'Tell us your goal, audience and budget.', 'Plan' => 'We propose placements and a schedule.', 'Launch' => 'Creatives are reviewed and go live.', 'Report' => 'You receive clear performance results.'] as $step => $text)
                <li><strong>0{{ $loop->iteration }}</strong><h3>{{ $step }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
    </section>

    <section class="pg-section" id="enquiry">
        <form class="pg-card pg-form pg-narrow" data-mailto="ads@deshbarta.com">
            <h2 class="pg-title">Request a media kit</h2>
            <div class="pg-row">
                <label>Your name<input name="Name" required></label>
                <label>Company<input name="Company" required></label>
            </div>
            <div class="pg-row">
                <label>Email<input type="email" name="Email" required></label>
                <label>Package
                    <select name="Package" data-pick-target>
                        <option>Starter</option>
                        <option>Growth</option>
                        <option>Premium</option>
                        <option>Custom</option>
                    </select>
                </label>
            </div>
            <label>Campaign details<textarea name="Message" rows="5" required></textarea></label>
            <button class="pg-btn pg-btn-brand">Send Enquiry →</button>
            <p class="pg-note" role="status"></p>
        </form>
    </section>

@endsection
