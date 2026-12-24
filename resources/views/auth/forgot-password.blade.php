@extends('layouts.admin')

@section('title', 'Forgot Password')

@section('content')
<div class="admin-card p-4 p-lg-5" style="max-width: 560px; margin: 0 auto;">
    <h1 class="admin-page-title">Forgot your password?</h1>
    <p class="admin-page-copy">Enter your email and we will send you a secure password reset link.</p>

    @if (session('status'))
        <div class="admin-status mt-4">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="d-grid gap-4 mt-4">
        @csrf

        <div class="admin-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="admin-btn admin-btn-primary">Email Reset Link</button>
    </form>
</div>
@endsection
