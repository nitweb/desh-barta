@once
    @push('styles')
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,800;1,600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('assets/frontend/css/pages.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('assets/frontend/js/pages.js') }}" defer></script>
    @endpush
@endonce
