@extends('frontend.dashboard')
@section('frontend_title', 'Terms of Use – DeshBarta')
@section('frontend_contents')

    @include('frontend.pages.partials.hero', [
        'crumb' => 'Terms of Use',
        'kicker' => 'Legal',
        'title' => 'Terms of Use',
        'lead' => 'The rules that apply when you read and use DeshBarta.',
    ])

    @include('frontend.pages.partials.legal', ['updated' => 'December 2026', 'sections' => [
        'Acceptance of terms' => ['By using this website you agree to these terms. If you do not agree, please do not use the site.'],
        'Use of content' => ['All text, images, video and design belong to DeshBarta Media Ltd. or its licensors.', 'Personal, non-commercial reading and link sharing are allowed', 'Republishing requires written permission', 'Automated scraping is not allowed'],
        'User accounts' => ['You are responsible for keeping your login details safe and for activity under your account.'],
        'Comments and submissions' => ['You are responsible for what you submit.', 'No unlawful, abusive or defamatory content', 'No content that infringes others’ rights', 'We may edit or remove submissions'],
        'Advertising and external links' => ['We are not responsible for the content or practices of advertisers and linked websites.'],
        'Disclaimer' => ['We work to be accurate, but the site is provided as is, without warranties. Information is not professional advice.'],
        'Limitation of liability' => ['To the extent permitted by law, DeshBarta is not liable for losses arising from use of the site.'],
        'Governing law' => ['These terms are governed by the laws of Bangladesh.'],
        'Changes and contact' => ['We may revise these terms at any time. Questions can be sent to news@deshbarta.com.'],
    ]])

    @include('frontend.pages.partials.cta', ['title' => 'Need permission to republish?', 'text' => 'Tell us what you would like to use.', 'url' => route('contact.us'), 'label' => 'Contact us'])

@endsection
