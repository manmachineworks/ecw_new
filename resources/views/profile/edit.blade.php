@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
<div class="admin-card p-4 p-lg-5" style="max-width: 760px; margin: 0 auto;">
    <h1 class="admin-page-title">Profile Settings</h1>
    <p class="admin-page-copy">Update your account information or permanently delete your account.</p>

    @if (session('status') === 'profile-updated')
        <div class="admin-status mt-4">Profile updated successfully.</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="row g-4 mt-2">
        @csrf
        @method('PATCH')

        <div class="col-md-6 admin-field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 admin-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-12">
            <button type="submit" class="admin-btn admin-btn-primary">Save Changes</button>
        </div>
    </form>

    <hr class="my-4">

    <form method="POST" action="{{ route('profile.destroy') }}" class="row g-4">
        @csrf
        @method('DELETE')

        <div class="col-12">
            <h2 class="h5">Delete account</h2>
            <p class="text-muted mb-0">This permanently removes your account and all authenticated access.</p>
        </div>

        <div class="col-md-6 admin-field">
            <label for="password">Current Password</label>
            <input id="password" type="password" name="password" required>
            @error('password', 'userDeletion') <p class="admin-error">{{ $message }}</p> @enderror
        </div>

        <div class="col-12">
            <button type="submit" class="admin-btn" style="background:#fbe8e8;color:#8d2626;">Delete Account</button>
        </div>
    </form>
</div>
@endsection
