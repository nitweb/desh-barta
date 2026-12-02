@extends('frontend.dashboard')
@section('frontend_title', 'Careers – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'Careers',
        'kicker' => 'Join our team',
        'title' => 'Build the newsroom of tomorrow',
        'lead' => 'We are looking for curious, careful people who want their work to matter.',
        'image' => 'photo-1522071820081-009f0129c71c',
    ])

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Why DeshBarta', 'title' => 'Benefits and culture'])
        <div class="pg-grid pg-3">
            @foreach ([
                'Meaningful work' => 'Report and build things that reach readers every day.',
                'Learning budget' => 'Training, workshops and mentoring from senior editors.',
                'Health support' => 'Medical coverage for full-time team members.',
                'Festival bonuses' => 'Two festival bonuses each year.',
                'Flexible shifts' => 'Rosters that respect your time, with hybrid options for some roles.',
                'Growth path' => 'Clear reviews and internal opportunities first.',
            ] as $name => $text)
                <div class="pg-card">
                    <span class="pg-num">0{{ $loop->iteration }}</span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Demo openings: replace with real vacancies (or load from DB) --}}
    @php
        $jobs = [
            ['Senior Reporter', 'Editorial', 'Dhaka', 'Full-time', '4+ years', 'Cover national affairs and lead investigative stories.', ['Strong English writing', 'Proven field reporting', 'Reliable source network']],
            ['Sub-Editor', 'Editorial', 'Dhaka', 'Full-time', '2+ years', 'Edit copy, check facts and write headlines.', ['Excellent grammar', 'Comfortable with deadlines', 'Night shift availability']],
            ['Laravel Developer', 'Technology', 'Dhaka (Hybrid)', 'Full-time', '3+ years', 'Build and maintain our news platform.', ['Laravel and MySQL', 'REST APIs and caching', 'Git and deployment']],
            ['Video Producer', 'Multimedia', 'Dhaka', 'Full-time', '2+ years', 'Plan, shoot and edit video reports.', ['Premiere Pro or similar', 'Storytelling sense', 'Portfolio required']],
            ['District Correspondent', 'Editorial', 'Chattogram', 'Contract', '1+ year', 'Report local news from the port city and nearby areas.', ['Local knowledge', 'Mobile reporting', 'Bangla and English']],
            ['Ad Sales Executive', 'Business', 'Dhaka', 'Full-time', '1+ year', 'Grow advertiser relationships.', ['Good communication', 'Target focused', 'Media sales preferred']],
        ];
    @endphp

    <section class="pg-section" id="openings">
        @include('frontend.pages.partials.head', ['kicker' => 'Open positions', 'title' => 'Current openings'])

        <div class="pg-filters">
            <div>
                @foreach (['All', 'Editorial', 'Technology', 'Multimedia', 'Business'] as $dept)
                    <button type="button" data-filter-job="{{ $dept }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $dept }}</button>
                @endforeach
            </div>
            <input type="search" placeholder="Search role or city" aria-label="Search jobs" data-job-search>
        </div>

        <div class="pg-jobs">
            @foreach ($jobs as [$title, $dept, $city, $type, $exp, $summary, $needs])
                <details data-job data-dept="{{ $dept }}" data-text="{{ strtolower("$title $dept $city $type") }}">
                    <summary>
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $dept }} · {{ $city }} · {{ $exp }}</p>
                        </div>
                        <span class="pg-tag">{{ $type }}</span>
                    </summary>
                    <div class="pg-job-body">
                        <p>{{ $summary }}</p>
                        <ul>
                            @foreach ($needs as $need) <li>{{ $need }}</li> @endforeach
                        </ul>
                        <a href="#apply" class="pg-btn pg-btn-brand" data-pick="{{ $title }}">Apply for this role</a>
                    </div>
                </details>
            @endforeach
            <p class="pg-empty" data-job-empty hidden>No openings match your search.</p>
        </div>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Hiring process', 'title' => 'What happens next'])
        <ol class="pg-timeline">
            @foreach (['Apply' => 'Send your CV and work samples.', 'Screening' => 'Shortlisted candidates get a call.', 'Test and interview' => 'A role-based task and a conversation.', 'Offer' => 'Welcome to the team.'] as $step => $text)
                <li><strong>0{{ $loop->iteration }}</strong><h3>{{ $step }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
    </section>

    <section class="pg-section" id="apply">
        <form class="pg-card pg-form pg-narrow" data-mailto="careers@deshbarta.com">
            <h2 class="pg-title">Apply now</h2>
            <div class="pg-row">
                <label>Full name<input name="Name" required></label>
                <label>Email<input type="email" name="Email" required></label>
            </div>
            <div class="pg-row">
                <label>Phone<input type="tel" name="Phone" required></label>
                <label>Position
                    <select name="Position" data-pick-target>
                        @foreach ($jobs as $job) <option>{{ $job[0] }}</option> @endforeach
                        <option>General application</option>
                    </select>
                </label>
            </div>
            <label>CV / portfolio link<input type="url" name="CV link" placeholder="https://" required></label>
            <label>Why you?<textarea name="Message" rows="5"></textarea></label>
            <button class="pg-btn pg-btn-brand">Submit Application →</button>
            <p class="pg-note" role="status"></p>
        </form>
    </section>

@endsection
