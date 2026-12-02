@extends('admin.layouts.auth')
@section('admin_title', 'Sign In · DeshBarta Admin')
@section('admin_auth')

    <h1 class="font-serif text-2xl font-black">Welcome back</h1>
    <p class="text-sm muted mt-1">Sign in to the DeshBarta admin panel.</p>

    @if (session('status'))
        <p class="text-sm text-emerald-600 mt-4" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('admin.login') }}" class="space-y-4 mt-8">
        @csrf
        <div>
            <label class="lbl" for="email">Email</label>
            <input id="email" type="email" name="email" class="inp" required value="{{ old('email') }}" autocomplete="username" autofocus>
            @error('email')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex justify-between">
                <label class="lbl" for="pw">Password</label>
                <a href="{{ route('admin.password.request') }}" class="text-xs brand font-semibold">Forgot?</a>
            </div>
            <div class="relative">
                <input id="pw" type="password" name="password" class="inp !pr-10" required autocomplete="current-password">
                <button type="button" data-pw="pw" class="absolute right-3 top-1/2 -translate-y-1/2 muted" aria-label="Show password"><svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
            </div>
            @error('password')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="accent-[#9f1d2b]"> Remember me
        </label>

        <button class="btn btn-primary w-full !py-3">Sign In</button>
    </form>

@endsection
