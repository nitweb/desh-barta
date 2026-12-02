@extends('admin.layouts.auth')
@section('admin_title', 'Reset Password · DeshBarta Admin')
@section('admin_auth')

    <h1 class="font-serif text-2xl font-black">Set a new password</h1>
    <p class="text-sm muted mt-1">Choose a strong password.</p>

    @if (session('status'))
        <p class="text-sm text-emerald-600 mt-4" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('admin.password.store') }}" class="space-y-4 mt-8">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="lbl" for="email">Email</label>
            <input id="email" type="email" name="email" class="inp" required value="{{ old('email', $request->email) }}">
            @error('email')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lbl" for="password">New password</label>
            <input id="password" type="password" name="password" class="inp" required autocomplete="new-password">
            @error('password')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="lbl" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="inp" required autocomplete="new-password">
            @error('password_confirmation')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn btn-primary w-full !py-3">Reset Password</button>
    </form>

    <p class="text-sm text-center mt-6">
        <a href="{{ route('admin.login') }}" class="brand font-semibold">← Back to sign in</a>
    </p>

@endsection
