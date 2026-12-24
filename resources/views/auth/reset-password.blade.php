@extends('layouts.admin')

@section('title', 'Reset Password')

@section('content')
<div class="admin-card p-4 p-lg-5" style="max-width: 600px; margin: 0 auto;">
    <h1 class="admin-page-title">Reset password</h1>
    <p class="admin-page-copy">Choose a new password for your account.</p>

    <form method="POST" action="{{ route('password.store') }}" class="row g-4 mt-2">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="col-12 admin-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', request('email')) }}" required>
            @error('email') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 admin-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 admin-field">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <div class="col-12">
            <button type="submit" class="admin-btn admin-btn-primary">Reset Password</button>
        </div>
    </form>
</div>
@endsection
