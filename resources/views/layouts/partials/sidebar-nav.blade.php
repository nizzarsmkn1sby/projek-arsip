@php
    $user = auth()->user();
    $isAdmin = $user && $user->isAdmin();
    $pendingUsersNav = $isAdmin ? \App\Models\User::where('status', \App\Models\User::STATUS_PENDING)->count() : 0;
@endphp

@if(empty($isMobile))
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <span class="sidebar-brand-icon">
            <i class="bi bi-archive-fill"></i>
        </span>
        <div class="min-width-0">
            <div class="fw-bold text-white lh-sm text-truncate">{{ $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat' }}</div>
            <small class="text-secondary d-block text-truncate" style="font-size: 0.78rem;">
                {{ $appSettings['nama_instansi'] ?? 'Sistem Arsip Digital' }}
            </small>
        </div>
    </div>
@endif

<nav class="sidebar-nav flex-grow-1 pb-3">
    <div class="sidebar-section-title">Menu Utama</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        @if($isAdmin)
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-masuk.index', 'surat-masuk.show', 'surat-masuk.edit') ? 'active' : '' }}" href="{{ route('surat-masuk.index') }}">
                    <i class="bi bi-inbox-fill"></i>
                    <span>Data Surat Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-keluar.index', 'surat-keluar.show', 'surat-keluar.edit') ? 'active' : '' }}" href="{{ route('surat-keluar.index') }}">
                    <i class="bi bi-send-fill"></i>
                    <span>Data Surat Keluar</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('arsip.entry') ? 'active' : '' }}" href="{{ route('arsip.entry') }}">
                    <i class="bi bi-file-earmark-plus-fill"></i>
                    <span>Entry Data Surat</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('arsip.index') ? 'active' : '' }}" href="{{ route('arsip.index') }}">
                    <i class="bi bi-folder2-open"></i>
                    <span>Pengelolaan Arsip</span>
                </a>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-masuk.create') ? 'active' : '' }}" href="{{ route('surat-masuk.create') }}">
                    <i class="bi bi-journal-arrow-down"></i>
                    <span>Entry Data Surat Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-keluar.create') ? 'active' : '' }}" href="{{ route('surat-keluar.create') }}">
                    <i class="bi bi-journal-arrow-up"></i>
                    <span>Entry Data Surat Keluar</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-masuk.index', 'surat-masuk.show', 'surat-masuk.edit') ? 'active' : '' }}" href="{{ route('surat-masuk.index') }}">
                    <i class="bi bi-inbox-fill"></i>
                    <span>View Data Surat Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-keluar.index', 'surat-keluar.show', 'surat-keluar.edit') ? 'active' : '' }}" href="{{ route('surat-keluar.index') }}">
                    <i class="bi bi-send-fill"></i>
                    <span>View Data Surat Keluar</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('arsip.index') ? 'active' : '' }}" href="{{ route('arsip.index') }}">
                    <i class="bi bi-pencil-square"></i>
                    <span>Edit &amp; Hapus Arsip</span>
                </a>
            </li>
        @endif
    </ul>

    @if($isAdmin)
        <div class="sidebar-section-title">Administrasi &amp; Keamanan</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">
                    <i class="bi bi-tags-fill"></i>
                    <span>Manajemen Folder/Kategori</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people-fill"></i>
                    <span class="flex-grow-1">Manajemen Pengguna</span>
                    @if($pendingUsersNav > 0)
                        <span class="badge bg-warning text-dark rounded-pill">{{ $pendingUsersNav }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('aktivitas.*') ? 'active' : '' }}" href="{{ route('aktivitas.index') }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Aktivitas</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}" href="{{ route('backups.index') }}">
                    <i class="bi bi-database-fill-down"></i>
                    <span>Backup Database</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}" href="{{ route('pengaturan.index') }}">
                    <i class="bi bi-sliders"></i>
                    <span>Pengaturan Sistem</span>
                </a>
            </li>
        </ul>
    @endif

    <div class="sidebar-section-title">Akun</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ route('profil.edit') }}">
                <i class="bi bi-person-badge"></i>
                <span>Profil Saya</span>
            </a>
        </li>
        <li class="nav-item">
            <form method="POST"
                  action="{{ route('logout') }}"
                  data-confirm="Anda akan keluar dari sesi sistem pengarsipan sekarang."
                  data-confirm-title="Konfirmasi Logout"
                  data-confirm-btn="Ya, Keluar"
                  data-confirm-variant="btn-primary">
                @csrf
                <button type="submit" class="nav-link sidebar-logout-btn border-0 bg-transparent text-start">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </li>
    </ul>
</nav>
