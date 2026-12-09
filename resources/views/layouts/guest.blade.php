<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat')</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/arsip.css') }}?v={{ @filemtime(public_path('assets/css/arsip.css')) ?: '1' }}">
</head>
<body>
    <main class="@yield('main_class', 'auth-wrapper')">
        @yield('content')
    </main>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/arsip.js') }}?v={{ @filemtime(public_path('assets/js/arsip.js')) ?: '1' }}"></script>
</body>
</html>
