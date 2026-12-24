@extends('layouts.admin')

@section('title', 'Confirm Password')

@section('content')
<div class="admin-card p-4 p-lg-5" style="max-width: 560px; margin: 0 auto;">
    <h1 class="admin-page-title">Confirm password</h1>
    <p class="admin-page-copy">This is a secure area of the application. Re-enter your password before continuing.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="d-grid gap-4 mt-4">
        @csrf

        <div class="admin-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="admin-btn admin-btn-primary">Confirm Password</button>
    </form>
</div>
@endsection
