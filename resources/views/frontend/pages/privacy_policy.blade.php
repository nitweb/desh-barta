@extends('frontend.dashboard')
@section('frontend_title', 'Privacy Policy – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'Privacy Policy',
        'kicker' => 'Legal',
        'title' => 'Privacy Policy',
        'lead' => 'How we collect, use and protect your information.',
    ])

    @include('frontend.pages.partials.legal', ['updated' => 'December 2026', 'sections' => [
        'Information we collect' => ['We collect information you give us and some data generated when you use the site.', 'Name, email and phone when you contact us or register', 'Device, browser and IP address', 'Pages viewed and time spent'],
        'How we use information' => ['Your information helps us run and improve our services.', 'Delivering news and newsletters', 'Responding to messages and applications', 'Preventing abuse and keeping the site secure'],
        'Cookies' => ['Cookies and similar storage remember preferences such as theme and text size, and help measure traffic. You can block them in your browser settings.'],
        'Advertising and third parties' => ['Advertising, analytics and embedded services such as maps or video may collect data under their own policies. We do not sell your personal information.'],
        'Data security and retention' => ['We apply reasonable safeguards and keep data only as long as needed for the purpose it was collected or as the law requires. No online system is completely secure.'],
        'Your rights' => ['You may ask us about the data we hold on you.', 'Access a copy of your data', 'Correct or delete it', 'Unsubscribe from emails at any time'],
        'Children' => ['Our services are not directed at children under 13, and we do not knowingly collect their data.'],
        'Changes to this policy' => ['We may update this policy. The date above shows the latest revision.'],
        'Contact' => ['Questions about privacy can be sent to news@deshbarta.com or to DeshBarta Media Ltd., Karwan Bazar, Dhaka-1215.'],
    ]])

    @include('frontend.pages.partials.cta', ['title' => 'Questions about your data?', 'text' => 'Our team will help you.', 'url' => route('contact.us'), 'label' => 'Contact us'])

@endsection
