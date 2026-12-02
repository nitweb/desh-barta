@extends('frontend.dashboard')
@section('frontend_title', 'Sign In – DeshBarta')
@section('frontend_contents')

    <nav class="text-xs muted mt-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <span>Sign In</span>
    </nav>

    <h1 class="font-serif text-3xl font-black mt-2 pb-4 border-b line">Sign In</h1>

    <form method="POST" action="{{ route('login') }}" class="max-w-sm mx-auto my-10 card rounded-2xl p-6 space-y-3">
        @csrf

        @if (session('status'))
            <p class="text-sm text-emerald-600" role="status">{{ session('status') }}</p>
        @endif

        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" required autofocus autocomplete="username" class="w-full border line rounded-lg px-3 py-2.5 bg-transparent">
        @error('email')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <input type="password" name="password" placeholder="Password" aria-label="Password" required autocomplete="current-password" class="w-full border line rounded-lg px-3 py-2.5 bg-transparent">
        @error('password')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <label class="flex items-center gap-2 text-sm muted">
            <input type="checkbox" name="remember" class="accent-[#9f1d2b]"> Remember me
        </label>

        <button class="w-full bg-brand text-white rounded-lg py-2.5 font-semibold">Sign In</button>

        <p class="text-xs text-center muted">
            No account? <a href="{{ route('register') }}" class="brand">Register</a> ·
            <a href="{{ route('password.request') }}" class="brand">Forgot password</a>
        </p>

    </form>

@endsection
