@extends('layouts.admin')

@section('hide_admin_brand', '1')
@section('admin_shell_class', 'admin-shell--fluid')

@section('content')
<div class="admin-ref @yield('admin_ref_class')">
    <div class="admin-ref__topbar">
        <div class="admin-ref__logo">
            <div>
                <div class="admin-ref__logo-mark">ecw admin</div>
                <div class="admin-ref__logo-copy">content panel</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="admin-ref__logout">
                <i class="fas fa-power-off"></i>
                Logout
            </button>
        </form>
    </div>

    <div class="admin-ref__body">
        <aside class="admin-ref__sidebar">
            <nav class="admin-ref__nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-th-large"></i>
                        Dashboard
                    </span>
                </a>

                <a href="{{ route('admin.bookings.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.bookings.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-calendar-check"></i>
                        Bookings
                    </span>
                </a>

                <a href="{{ route('admin.customers.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-user-friends"></i>
                        Customers
                    </span>
                </a>

                <a href="{{ route('admin.franchise.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.franchise.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-store"></i>
                        Franchise CRM
                    </span>
                </a>

                <a href="{{ route('admin.tasks.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.tasks.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-tasks"></i>
                        Tasks
                    </span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-cogs"></i>
                        Settings
                    </span>
                </a>

                <a href="{{ route('admin.pages.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.pages.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-file-alt"></i>
                        Pages
                    </span>
                </a>

                <a href="{{ route('admin.seo.index') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.seo.*') ? 'is-active' : '' }}">
                    <span class="admin-ref__nav-link-main">
                        <i class="fas fa-search"></i>
                        SEO &amp; Meta
                    </span>
                </a>
                @can('manage', \App\Models\BlogPost::class)
                <a href="{{ route('admin.blog.dashboard') }}" class="admin-ref__nav-link {{ request()->routeIs('admin.blog.*') ? 'is-active' : '' }}"><span class="admin-ref__nav-link-main"><i class="fas fa-newspaper"></i> Blog Management</span></a>
                @endcan
            </nav>
        </aside>

        <main class="admin-ref__main">
            <div class="admin-ref__content-stack">
                @if (session('status'))
                    <div class="admin-ref__status">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('admin_panel_content')
            </div>
        </main>
    </div>
</div>
@endsection
