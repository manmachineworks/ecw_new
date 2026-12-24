@extends('layouts.admin')

@section('title', 'Register')

@section('content')
<div class="admin-card p-4 p-lg-5" style="max-width: 680px; margin: 0 auto;">
    <h1 class="admin-page-title">Create an account</h1>
    <p class="admin-page-copy">Customers can register here and later manage bookings, while internal users continue to use the admin panel login.</p>

    <form method="POST" action="{{ route('register') }}" class="row g-4 mt-2">
        @csrf

        <div class="col-md-6 admin-field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 admin-field">
            <label for="phone">Phone</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}">
            @error('phone') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 admin-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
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

        <div class="col-12 d-flex flex-wrap gap-3 align-items-center">
            <button type="submit" class="admin-btn admin-btn-primary">Create Account</button>
            <a href="{{ route('login') }}" class="admin-btn admin-btn-secondary">Already registered?</a>
        </div>
    </form>
</div>
@endsection
