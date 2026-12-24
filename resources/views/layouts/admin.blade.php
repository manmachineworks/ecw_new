<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/default.css') }}?v={{ filemtime(public_path('assets/css/default.css')) }}">
    @stack('styles')
</head>

<body class="ecw-admin">
    <div class="admin-shell @yield('admin_shell_class')">
        @hasSection('hide_admin_brand')
        @else
            <div class="admin-brand">
                <span class="admin-brand-mark">ECW</span>
                Exppress Car Wash Admin
            </div>
        @endif

        @yield('content')
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
