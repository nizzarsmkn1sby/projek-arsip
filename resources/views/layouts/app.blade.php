<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/arsip.css') }}?v={{ @filemtime(public_path('assets/css/arsip.css')) ?: '1' }}">
</head>
<body>
    <div class="app-shell">
        {{-- Desktop Sidebar --}}
        <aside class="app-sidebar d-none d-lg-flex flex-column" aria-label="Menu Navigasi Utama">
            @include('layouts.partials.sidebar-nav', ['isMobile' => false])
        </aside>

        {{-- Mobile / Tablet Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start app-offcanvas d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25 py-3">
                <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
                    <span class="sidebar-brand-icon">
                        <i class="bi bi-archive-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold text-white lh-sm">{{ $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat' }}</div>
                        <small class="text-secondary d-block" style="font-size: 0.78rem;">{{ $appSettings['nama_instansi'] ?? '' }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup Menu"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column">
                @include('layouts.partials.sidebar-nav', ['isMobile' => true])
            </div>
        </div>

        {{-- Main Workspace --}}
        <div class="app-main">
            <header class="app-topbar px-3 px-lg-4 d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 gap-md-3 min-width-0">
                    <button class="btn btn-outline-secondary d-lg-none btn-touch"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#mobileSidebar"
                            aria-controls="mobileSidebar"
                            aria-label="Buka Navigasi">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="text-truncate">
                        <h1 class="h5 mb-0 fw-bold text-truncate">@yield('page_title', 'Dashboard')</h1>
                        <small class="text-muted d-none d-sm-block text-truncate">
                            {{ $appSettings['nama_instansi'] ?? 'Sekretariat Tata Usaha' }}
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ route('arsip.entry') }}" class="btn btn-primary btn-sm d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-circle"></i>
                        <span>Entry Surat</span>
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2 py-1 px-2 px-md-3"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-primary' : 'bg-success' }} rounded-pill text-uppercase" style="font-size: 0.75rem;">
                                {{ auth()->user()->role }}
                            </span>
                            <span class="fw-semibold small d-none d-sm-inline text-truncate" style="max-width: 12rem;">
                                {{ auth()->user()->name }}
                            </span>
                            <i class="bi bi-person-circle d-sm-none fs-5"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size: 0.8rem;">
                                    {{ '@' . auth()->user()->username }} &middot; {{ auth()->user()->jabatan ?: ucfirst(auth()->user()->role) }}
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profil.edit') }}">
                                    <i class="bi bi-person-gear me-2"></i>Profil &amp; Keamanan Akun
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST"
                                      action="{{ route('logout') }}"
                                      data-confirm="Anda akan keluar dari sesi sistem pengarsipan sekarang."
                                      data-confirm-title="Konfirmasi Logout"
                                      data-confirm-btn="Ya, Keluar"
                                      data-confirm-variant="btn-primary">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @include('layouts.partials.alerts')
                @yield('content')
            </main>

            <footer class="px-3 px-lg-4 py-3 border-top bg-white small text-muted d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} {{ $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat' }} &mdash; {{ $appSettings['nama_instansi'] ?? '' }}</span>
                <span>Keamanan Produksi &bull; Laravel {{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    {{-- Global User-Friendly Confirmation Modal --}}
    <div class="modal fade" id="globalConfirmModal" tabindex="-1" aria-labelledby="globalConfirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h6 fw-bold" id="globalConfirmTitle">Konfirmasi Tindakan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-secondary" id="globalConfirmMessage">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border btn-touch" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger btn-touch" id="globalConfirmAccept">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chartjs/chart.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/arsip.js') }}?v={{ @filemtime(public_path('assets/js/arsip.js')) ?: '1' }}"></script>
    @stack('scripts')
</body>
</html>
