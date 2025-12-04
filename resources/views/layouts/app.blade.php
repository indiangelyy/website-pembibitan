<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>AgroSeed - Bibit Tani</title>
    <link rel="icon" href="{{ asset('storage/logo/logo_agrooseed.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <style>
        /* ====================================
           I. LAYOUT & GLOBAL STYLES
           ==================================== */
        :root {
            --green-primary: #28a745;
            --green-dark: #1e7e34;
            --green-light: #e6ffe6;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f7fcf8;
        }
        .main-content {
            flex: 1;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        /* ====================================
           II. NAVBAR & LOGO STYLES (PREMIUM)
           ==================================== */
        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
            margin-right: 10px;
            transition: transform 0.3s ease-in-out;
        }
        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .navbar {
            padding-top: 10px;
            padding-bottom: 10px;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);
            transition: all 0.3s ease-in-out;
            z-index: 1020;
        }

        .navbar.scrolled {
            padding-top: 5px;
            padding-bottom: 5px;
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(5px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Menu Utama & Interaksi */
        .nav-item {
            position: relative;
        }

        .nav-link {
            font-size: 0.95rem;
            transition: all 0.3s;
            padding: 8px 15px !important;
            border-radius: 10px;
            margin: 0 5px;
        }

        .nav-link:hover {
            color: var(--green-dark) !important;
            background-color: var(--green-light);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(40, 167, 69, 0.2);
        }

        /* Style untuk Badge Keranjang */
        .cart-badge {
            top: 5px;
            right: 0px;
            font-size: 0.7em;
            padding: 0.35em 0.6em;
            transition: all 0.3s;
        }

        /* ====================================
           III. FOOTER STYLES
           ==================================== */
        .footer-custom {
            background-color: #1e1e1e;
            color: #ccc;
            padding-top: 40px;
            padding-bottom: 20px;
        }
        .footer-custom a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s, transform 0.3s;
            display: inline-block;
        }
        .footer-custom a:hover {
            color: var(--green-primary);
            transform: translateX(3px);
        }
        .footer-custom h5 {
            color: var(--green-primary);
            font-weight: 700;
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
    </style>

    @stack('styles')
</head>


<body id="page-top">

    {{-- ================================================= --}}
    {{-- START: NAVBAR --}}
    {{-- ================================================= --}}
    <nav class="navbar navbar-expand-lg bg-white sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand text-success" href="{{ route('landing') }}">
                <img src="{{ asset('storage/logo/logo_agrooseed.png') }}" alt="AgroSeed Logo">
                AgroSeed
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                {{-- STRUKTUR UTAMA (SATU UL DENGAN SPACER ME-AUTO) --}}
                <ul class="navbar-nav ms-auto align-items-center">

                    {{-- Link Utama (Untuk semua Role) --}}
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-success" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-success" href="{{ route('user.produk.index') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-success" href="{{ route('kontak') }}">Kontak</a>
                    </li>

                    {{-- SPACER PENTING: MENDORONG LINK AKSI KE KANAN --}}
                    {{-- Ini yang membuat Beranda, Produk, Kontak terlihat lebih di tengah --}}
                    <li class="nav-item me-auto d-none d-lg-block"></li>
                    {{-- END SPACER --}}

                    {{-- DROPDOWN KHUSUS ADMIN --}}
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item dropdown ms-2">
                                <a class="nav-link dropdown-toggle fw-bold text-success" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-gear me-1"></i> Dashboard Admin
                                </a>
                                <ul class="dropdown-menu dropdown-menu-start shadow border-0" style="border-radius:10px;">
                                    <li><a class="dropdown-item fw-bold text-success" href="{{ route('admin.dashboard') }}">Dashboard Utama</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.produk.index') }}">Kelola Produk</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.transaksi.index') }}">Kelola Transaksi</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Kelola Pengguna</a></li>
                                </ul>
                            </li>
                        @endif
                    @endauth

                    {{-- KERANJANG --}}
                    @auth
                        @if(auth()->user()->role !== 'admin')
                            <li class="nav-item">
                                <a class="nav-link fw-bold text-success position-relative" href="{{ route('user.keranjang.index') }}">
                                    <i class="bi bi-cart4 me-1"></i> Keranjang

                                    @if(isset($cartCount) && $cartCount > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge bg-success cart-badge">
                                            {{ $cartCount }}
                                            <span class="visually-hidden">items in cart</span>
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endauth

                    {{-- DROPDOWN PROFIL & LOGOUT --}}
                    @auth
                        <li class="nav-item dropdown ms-3">
                            <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                👤 {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:10px;">

                                {{-- Link User Biasa --}}
                                @if(auth()->user()->role === 'user')
                                    <li><a class="dropdown-item" href="{{ route('user.transaksi.riwayat') }}">Riwayat Transaksi</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                {{-- Logout --}}
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                    @else
                        {{-- TOMBOL LOGIN / REGISTER (untuk tamu) --}}
                        <li class="nav-item ms-3">
                            <a class="btn btn-sm btn-outline-success fw-bold" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-sm btn-success fw-bold text-white" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>
    {{-- ================================================= --}}
    {{-- END: NAVBAR --}}
    {{-- ================================================= --}}


    <div class="container main-content">
        @if(session('success'))
            <div class="alert alert-success mt-3"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mt-3"><i class="bi bi-x-octagon-fill me-2"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>


    @stack('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.getElementById('mainNavbar');

            // Fungsi untuk mengubah style navbar saat scroll (Efek Premium)
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });
    </script>


    {{-- ================================================= --}}
    {{-- START: FOOTER (VERSI PREMIUM DENGAN KOLOM) --}}
    {{-- ================================================= --}}
    <footer class="footer-custom mt-5">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 mb-4">
                    <h5 class="text-success">🌱 AgroSeed</h5>
                    <p class="small">Solusi terpercaya untuk bibit tanaman unggul dan bersertifikat di Indonesia. Kualitas adalah janji kami untuk kebun impian Anda.</p>
                    <div class="d-flex gap-3 fs-5 mt-3 social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 mb-4">
                    <h5>Navigasi</h5>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('landing') }}">Beranda</a></li>
                        <li><a href="{{ route('user.produk.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('user.transaksi.riwayat') }}">Riwayat Order</a></li>
                        <li><a href="{{ route('kontak') }}">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h5>Kontak Kami</h5>
                    <ul class="list-unstyled small">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Lumajang, Jawa Timur</li>
                        <li><i class="fas fa-phone me-2"></i> +62 812 1641 0012</li>
                        <li><i class="fas fa-envelope me-2"></i> support@agroseed.id</li>
                    </ul>
                </div>

            </div>

            <div class="text-center small pt-3 mt-4 border-top border-secondary">
                © 2025 AgroSeed — Dibuat dengan ❤️ di Indonesia
            </div>
        </div>
    </footer>
    {{-- ================================================= --}}
    {{-- END: FOOTER --}}
    {{-- ================================================= --}}
</body>

</html>
