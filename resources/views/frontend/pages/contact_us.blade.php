@extends('frontend.dashboard')
@section('frontend_title', 'Contact Us – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'Contact Us',
        'kicker' => 'Get in touch',
        'title' => 'We would love to hear from you',
        'lead' => 'News tips, corrections, advertising or general questions: reach the right team directly.',
        'image' => 'photo-1497366216548-37526070297c',
    ])

    <div class="pg-grid pg-3 pg-overlap">
        @foreach ([
            ['News Desk', 'Tips, press releases and corrections', '+880 1700-000000', 'news@deshbarta.com'],
            ['Advertising', 'Campaigns, rates and partnerships', '+880 1800-000000', 'ads@deshbarta.com'],
            ['Careers', 'Jobs and internships', '+880 1700-000000', 'careers@deshbarta.com'],
        ] as [$name, $text, $phone, $email])
            <div class="pg-card">
                <h3>{{ $name }}</h3>
                <p>{{ $text }}</p>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>
                <a href="mailto:{{ $email }}">{{ $email }}</a>
            </div>
        @endforeach
    </div>

    <section class="pg-section pg-split pg-top">
        <form class="pg-card pg-form" data-mailto="news@deshbarta.com">
            <h2 class="pg-title">Send a message</h2>
            <div class="pg-row">
                <label>Full name<input name="Name" required></label>
                <label>Email<input type="email" name="Email" required></label>
            </div>
            <div class="pg-row">
                <label>Phone<input type="tel" name="Phone"></label>
                <label>Department
                    <select name="Department">
                        <option>News Desk</option>
                        <option>Advertising</option>
                        <option>Careers</option>
                        <option>Other</option>
                    </select>
                </label>
            </div>
            <label>Subject<input name="Subject" required></label>
            <label>Message<textarea name="Message" rows="6" required></textarea></label>
            <button class="pg-btn pg-btn-brand">Send Message →</button>
            <p class="pg-note" role="status"></p>
        </form>

        <div>
            <div class="pg-dark">
                <p class="pg-kicker">Head office</p>
                <h3>DeshBarta Media Ltd.</h3>
                <p>Level 7, 27 Kazi Nazrul Islam Ave,<br>Karwan Bazar, Dhaka-1215</p>
                <dl>
                    <div><dt>Sunday – Thursday</dt><dd>9:00 AM – 6:00 PM</dd></div>
                    <div><dt>Friday – Saturday</dt><dd>Office closed</dd></div>
                    <div><dt>News desk</dt><dd>Open 24 hours</dd></div>
                </dl>
            </div>

            <div class="pg-faq">
                <h3>Common questions</h3>
                @foreach ([
                    'How do I report an error?' => 'Email the news desk with the article link and the correct information.',
                    'Can I republish your content?' => 'Republishing needs written permission. Write to us with the article and intended use.',
                    'How do I submit an opinion piece?' => 'Send an original, unpublished article of 700–900 words with a short bio.',
                ] as $q => $a)
                    <details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pg-section">
        @include('frontend.pages.partials.head', ['kicker' => 'Find us', 'title' => 'Visit our office'])
        <div class="pg-map">
            <iframe src="https://www.google.com/maps?q=Karwan+Bazar,+Kazi+Nazrul+Islam+Avenue,+Dhaka+1215&z=16&output=embed" title="DeshBarta office on Google Maps" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <p class="pg-center"><a class="pg-btn pg-btn-line" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination=Karwan+Bazar,+Dhaka+1215">Get directions ↗</a></p>
    </section>

@endsection
