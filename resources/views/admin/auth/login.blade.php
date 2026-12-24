@extends('layouts.admin')

@section('title', 'Admin Login')

@push('styles')
<style>
    .admin-login {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        overflow: hidden;
    }

    .admin-login__panel {
        padding: 48px;
    }

    .admin-login__hero {
        background:
            linear-gradient(160deg, rgba(25, 22, 16, 0.95), rgba(25, 22, 16, 0.82)),
            url('{{ asset('assets/images/ecw-website-header.webp') }}') center/cover;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 640px;
    }

    .admin-login__eyebrow {
        display: inline-flex;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.14em;
    }

    .admin-login__title {
        margin: 20px 0 16px;
        font-size: clamp(32px, 4vw, 54px);
        line-height: 0.95;
    }

    .admin-login__copy,
    .admin-login__meta {
        color: rgba(255, 255, 255, 0.75);
        font-size: 15px;
        line-height: 1.7;
    }

    .admin-login__form {
        display: grid;
        gap: 18px;
        max-width: 420px;
        margin: 44px auto 0;
    }

    .admin-login__heading {
        margin: 0;
        font-size: 38px;
        line-height: 1;
    }

    .admin-login__subheading {
        margin: 14px 0 0;
        color: var(--admin-muted);
        line-height: 1.7;
    }

    .admin-login__remember {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--admin-muted);
        font-size: 14px;
    }

    .admin-login__remember input {
        accent-color: var(--admin-accent-dark);
    }

    .admin-login__hint {
        margin-top: 18px;
        padding: 16px;
        border-radius: 16px;
        background: #fcf7ed;
        border: 1px dashed var(--admin-border);
        color: var(--admin-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    @media (max-width: 900px) {
        .admin-login {
            grid-template-columns: 1fr;
        }

        .admin-login__hero {
            min-height: auto;
        }

        .admin-login__panel {
            padding: 32px 24px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-card admin-login">
    <div class="admin-login__hero admin-login__panel">
        <div>
            <span class="admin-login__eyebrow">Control Room</span>
            <h1 class="admin-login__title">Admin access for the ECW team.</h1>
            <p class="admin-login__copy">
                Sign in to manage internal operations, review account activity, and access the protected
                dashboard for Exppress Car Wash.
            </p>
        </div>

        <p class="admin-login__meta">
            Restricted to authorized admin accounts only.
        </p>
    </div>

    <div class="admin-login__panel">
        <h2 class="admin-login__heading">Sign In</h2>
        <p class="admin-login__subheading">
            Use your admin email and password to enter the dashboard.
        </p>

        @if (session('status'))
            <div class="admin-status" style="margin-top: 24px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="admin-login__form">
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

            <label class="admin-login__remember" for="remember">
                <input id="remember" type="checkbox" name="remember">
                Keep me signed in on this device
            </label>

            <button type="submit" class="admin-btn admin-btn-primary">Log In to Admin</button>
        </form>

        <div class="admin-login__hint">
            Seeded credentials: <strong>admin@ecw.com</strong>, <strong>manager@ecw.com</strong>, <strong>staff@ecw.com</strong> / <strong>Password@123</strong>
        </div>
    </div>
</div>
@endsection
