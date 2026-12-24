@extends('layouts.admin')

@section('title', 'Login')

@push('styles')
<style>
    .site-login {
        max-width: 560px;
        margin: 0 auto;
        padding: 40px;
    }

    .site-login__title {
        margin: 0;
        font-size: 36px;
    }

    .site-login__copy {
        margin: 14px 0 28px;
        color: var(--admin-muted);
        line-height: 1.7;
    }

    .site-login__form {
        display: grid;
        gap: 18px;
    }

    .site-login__footer {
        margin-top: 22px;
        color: var(--admin-muted);
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="admin-card site-login">
    <h1 class="site-login__title">User Login</h1>
    <p class="site-login__copy">
        Sign in with your account. Admin users will be redirected to the admin dashboard automatically.
    </p>

    @if (session('status'))
        <div class="admin-status" style="margin-bottom: 18px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="site-login__form">
        @csrf

        <div class="admin-field">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <p class="admin-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <p class="admin-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="admin-btn admin-btn-primary">Sign In</button>
    </form>

    <p class="site-login__footer">
        <a href="{{ route('password.request') }}"><strong>Forgot password?</strong></a>
        @if (Route::has('register'))
            | <a href="{{ route('register') }}"><strong>Create account</strong></a>
        @endif
        | Need admin access? Go to <a href="{{ route('admin.login') }}"><strong>/admin/login</strong></a>.
    </p>
</div>
@endsection
