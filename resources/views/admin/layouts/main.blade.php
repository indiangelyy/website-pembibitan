<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Panel - AgroSeed</title>
    <link rel="icon" href="{{ asset('storage/logo/logo_agrooseed.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --theme-primary: #198754;
            --theme-dark: #105c36;
            --theme-light: #e6ffe6;
            --bg-soft: #f7fcf8;
            --sidebar-width: 260px;
            --card-radius: 25px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-soft);
            overflow-x: hidden;
            font-size: 0.9rem;
        }

        /* ===========================
           1. SIDEBAR STYLING
           =========================== */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--theme-primary) 0%, var(--theme-dark) 100%);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            padding: 20px;
            color: white;
        }

        .sidebar.hide {
            margin-left: calc(var(--sidebar-width) * -1);
        }

        .sidebar-header {
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            text-align: center;
        }

        /* Menu Links */
        .sidebar .menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            margin-bottom: 8px;
            border-radius: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar .menu a:hover,
        .sidebar .menu a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .sidebar .menu a i {
            font-size: 1.2rem;
            margin-right: 12px;
        }

        /* ===========================
           2. TOPBAR STYLING
           =========================== */
        .topbar {
            height: 70px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            margin-left: var(--sidebar-width);
            display: flex;
            align-items: center;
            padding: 0 30px;
            justify-content: space-between;
            transition: all 0.3s ease;
            position: sticky;
            top: 0;
            z-index: 900;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .topbar.full-width {
            margin-left: 0;
        }

        .menu-toggle-btn {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--theme-dark);
            transition: 0.2s;
        }
        .menu-toggle-btn:hover {
            transform: scale(1.1);
        }

        /* ===========================
           3. CONTENT AREA
           =========================== */
        .content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        .content.full-width {
            margin-left: 0;
        }

        /* MAIN CARD CONTAINER (Match User Style) */
        .container-box {
            background: #ffffff;
            border-radius: var(--card-radius);
            padding: 30px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        /* TITLE STYLING */
        .page-title {
            font-weight: 700;
            color: var(--theme-dark);
            margin-bottom: 0;
            font-size: 1.2rem;
        }

        /* DROPDOWN PROFILE */
        .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 10px;
        }
        .dropdown-item {
            border-radius: 8px;
            padding: 8px 15px;
        }
        .dropdown-item:hover {
            background-color: var(--theme-light);
            color: var(--theme-dark);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { margin-left: calc(var(--sidebar-width) * -1); }
            .sidebar.show { margin-left: 0; }
            .topbar, .content { margin-left: 0; }
        }
    </style>
</head>

<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            {{-- Ganti src dengan logo Anda --}}
            <img src="{{ asset('storage/logo/logo_agrooseed.png') }}" alt="Admin" class="mb-2" width="50" height="auto">
            <h5 class="fw-bold mb-0">AgroSeed Admin</h5>
        </div>

        <div class="menu mt-4">
            <small class="text-white-50 text-uppercase fw-bold px-3 mb-2 d-block" style="font-size: 0.75rem;">Menu Utama</small>

            <a href="{{ route('admin.dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
            <a href="{{ route('admin.produk.index') }}" class="{{ Request::is('admin/produk*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Kelola Produk
            </a>
            <a href="{{ route('admin.transaksi.index') }}" class="{{ Request::is('admin/transaksi*') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff"></i> Kelola Transaksi
            </a>
            <a href="{{ route('admin.users.index') }}" class="{{ Request::is('admin/users*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Kelola Pengguna
            </a>

            <small class="text-white-50 text-uppercase fw-bold px-3 mb-2 mt-4 d-block" style="font-size: 0.75rem;">Lainnya</small>

            {{-- Link Cepat ke Frontend --}}
            <a href="{{ route('landing') }}" target="_blank">
                <i class="bi bi-globe-asia-australia"></i> Lihat Website
            </a>
        </div>
    </div>

    <div class="topbar" id="topbar">
        <div class="d-flex align-items-center">
            <i class="bi bi-list menu-toggle-btn me-3" id="menuToggle"></i>
            <h5 class="page-title">@yield('title')</h5>
        </div>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="me-2 text-end d-none d-sm-block">
                    <span class="d-block fw-bold text-dark small">{{ Auth::user()->name }}</span>
                    <span class="d-block text-muted" style="font-size: 10px;">Administrator</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=198754&color=fff" class="rounded-circle shadow-sm" width="40" height="40">
            </a>

            <ul class="dropdown-menu dropdown-menu-end animate slideIn">
                <li>
                    <a class="dropdown-item text-success" href="{{ route('landing') }}">
                        <i class="bi bi-house-door me-2"></i> Ke Beranda
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger fw-bold">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="content" id="content">

        {{-- Area Welcome Message (Opsional) --}}
        @yield('welcome')

        {{-- Container Box yang Estetik --}}
        <div class="container-box">
            @yield('content')
        </div>

        <footer class="mt-4 text-center text-muted small">
            &copy; 2025 AgroSeed Admin Panel. Dibuat dengan ❤️.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const topbar = document.getElementById('topbar');
        const content = document.getElementById('content');
        const toggle = document.getElementById('menuToggle');

        // Logic Toggle Sidebar yang lebih mulus
        toggle.addEventListener('click', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.toggle('hide');
                topbar.classList.toggle('full-width');
                content.classList.toggle('full-width');
            } else {
                sidebar.classList.toggle('show');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
