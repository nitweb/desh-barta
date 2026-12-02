@extends('admin.layouts.auth')
@section('admin_title', 'Forgot Password · DeshBarta Admin')
@section('admin_auth')

    <h1 class="font-serif text-2xl font-black">Forgot password?</h1>
    <p class="text-sm muted mt-1">We will email you a reset link.</p>

    @if (session('status'))
        <p class="text-sm text-emerald-600 mt-4" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4 mt-8">
        @csrf
        <div>
            <label class="lbl" for="email">Email</label>
            <input id="email" type="email" name="email" class="inp" required value="{{ old('email') }}" autofocus>
            @error('email')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn btn-primary w-full !py-3">Send Reset Link</button>
    </form>

    <p class="text-sm text-center mt-6">
        <a href="{{ route('admin.login') }}" class="brand font-semibold">← Back to sign in</a>
    </p>

@endsection
