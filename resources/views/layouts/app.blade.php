
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Absensi Fingerprint')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary: #3157A4;
            --primary-dark: #213F7D;
            --background: #F4F6FB;
            --sidebar-width: 260px;
        }

        body {
            background: var(--background);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            border-right: 1px solid #e8eaf0;
            padding: 22px 16px;
            overflow-y: auto;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 25px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand h5 {
            font-weight: 700;
            margin: 0;
            color: #263653;
            font-size: 16px;
        }

        .brand small {
            color: #8b94a7;
            font-size: 11px;
        }

        .menu-label {
            font-size: 10px;
            font-weight: 700;
            color: #a0a8b8;
            letter-spacing: 1px;
            padding: 12px 12px 7px;
        }

        .sidebar .nav-link {
            color: #68748a;
            padding: 11px 13px;
            border-radius: 9px;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: .2s;
        }

        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            background: #f0f4fc;
            color: var(--primary);
        }

        .sidebar .nav-link.active {
            background: #eaf0fc;
            color: var(--primary);
            font-weight: 700;
        }

        .logout-link {
            color: #dc3545 !important;
        }

        .logout-link:hover {
            background: #fff0f0 !important;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e8eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .content-wrapper {
            padding: 30px;
        }

        .page-title {
            font-weight: 700;
            color: #263653;
            font-size: 23px;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(30, 50, 90, .04);
        }

        .stat-card {
            padding: 22px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand h5,
            .brand small,
            .menu-label,
            .sidebar .nav-link span {
                display: none;
            }

            .brand {
                justify-content: center;
                padding: 5px 0 25px;
            }

            .sidebar .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main-content {
                margin-left: 75px;
            }

            .content-wrapper {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-fingerprint"></i>
            </div>
            <div>
                <h5>FINGERPRINT</h5>
                <small>Attendance System</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard', 'dashboard.*') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </nav>

        {{-- MENU KHUSUS ADMIN --}}
        @if(Auth::user()->role === 'admin')

            <div class="menu-label">DATA MASTER</div>

            <nav class="nav flex-column">
                <a href="{{ route('mahasiswa.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Mahasiswa</span>
                </a>

                <a href="{{ route('dosen.index') }}" class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <span>Dosen</span>
                </a>

                <a href="{{ route('kelas.index') }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Kelas</span>
                </a>

                <a href="{{ route('mata_kuliah.index') }}" class="nav-link {{ request()->routeIs('mata_kuliah.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-book"></i>
                    <span>Mata Kuliah</span>
                </a>

                <a href="{{ route('jadwal_kuliah.index') }}" class="nav-link {{ request()->routeIs('jadwal_kuliah.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Jadwal Kuliah</span>
                </a>

                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Manajemen Akun</span>
                </a>
            </nav>

            <div class="menu-label">FINGERPRINT</div>

            <nav class="nav flex-column">
                <a href="{{ route('perangkat.index') }}" class="nav-link {{ request()->routeIs('perangkat.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-microchip"></i>
                    <span>Perangkat</span>
                </a>

                <a href="{{ route('fingerprint.index') }}" class="nav-link {{ request()->routeIs('fingerprint.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-fingerprint"></i>
                    <span>Data Fingerprint</span>
                </a>
            </nav>

        @endif

        {{-- MENU DOSEN --}}
        @if(Auth::user()->role === 'dosen')

            <div class="menu-label">PERKULIAHAN</div>

            <nav class="nav flex-column">
                <a href="{{ route('krs.persetujuan') }}"
                   class="nav-link {{ request()->routeIs('krs.persetujuan') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Persetujuan KRS</span>
                </a>
            </nav>

        @endif

        {{-- MENU KHUSUS MAHASISWA --}}
        @if(Auth::user()->role === 'mahasiswa')

            <div class="menu-label">AKADEMIK</div>

            <nav class="nav flex-column">
                <a href="{{ route('krs.index') }}"
                   class="nav-link {{ request()->routeIs('krs.index', 'krs.store') ? 'active' : '' }}">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Ambil Mata Kuliah</span>
                </a>
            </nav>

        @endif

        {{-- MENU SESI DAN ABSENSI UNTUK ADMIN DAN DOSEN --}}
        @if(in_array(Auth::user()->role, ['admin', 'dosen']))

            <div class="menu-label">PERKULIAHAN</div>

            <nav class="nav flex-column">
                <a href="{{ route('sesi-perkuliahan.index') }}" class="nav-link {{ request()->routeIs('sesi-perkuliahan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-door-open"></i>
                    <span>Sesi Perkuliahan</span>
                </a>

                <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Data Absensi</span>
                </a>
            </nav>

        @endif

        {{-- LOGOUT --}}
        <div class="mt-auto pt-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link logout-link border-0 bg-transparent w-100 text-start">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <span class="text-muted small">Sistem Informasi Akademik</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                     style="width: 36px; height: 36px;">
                    <i class="fa-solid fa-user text-primary"></i>
                </div>

                <span class="small fw-semibold">
                    {{ Auth::user()->name ?? 'Pengguna' }}
                </span>
            </div>
        </header>

        <div class="content-wrapper">
            @yield('content')
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
