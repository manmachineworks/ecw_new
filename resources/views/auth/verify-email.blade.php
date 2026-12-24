@extends('layouts.admin')

@section('title', 'Verify Email')

@section('content')
<div class="admin-card p-4 p-lg-5" style="max-width: 640px; margin: 0 auto;">
    <h1 class="admin-page-title">Verify your email</h1>
    <p class="admin-page-copy">Thanks for signing up. Click the verification link we emailed you. If it did not arrive, request another one below.</p>

    @if (session('status') === 'verification-link-sent')
        <div class="admin-status mt-4">A new verification link has been sent to your email address.</div>
    @endif

    <div class="d-flex flex-wrap gap-3 mt-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="admin-btn admin-btn-primary">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="admin-btn admin-btn-secondary">Log Out</button>
        </form>
    </div>
</div>
@endsection
