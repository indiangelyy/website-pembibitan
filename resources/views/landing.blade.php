@extends('layouts.app')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    :root {
        --theme-primary: #198754;
        --theme-dark: #105c36;
        --theme-light-bg: #f7fcf8;
        --bs-text-shadow: 0 4px 10px rgba(0,0,0,0.5);
    }

    body { font-family: 'Poppins', sans-serif; }

    .text-theme { color: var(--theme-primary) !important; }
    .bg-theme { background-color: var(--theme-light-bg) !important; }

    /* BUTTONS */
    .btn-theme {
        background-color: var(--theme-primary);
        border-color: var(--theme-primary);
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        border-radius: 50px; /* Pill shape konsisten */
        padding: 12px 30px;
    }
    .btn-theme:hover {
        background-color: var(--theme-dark);
        border-color: var(--theme-dark);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.3);
    }

    /* SECTION 1: HERO JUMBOTRON (Lebih Modern) */
    .hero {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3)), url("{{ asset('images/hero_background.jpg') }}") no-repeat center center/cover;
        height: 90vh;
        display: flex;
        align-items: center;
        color: white;
        text-shadow: var(--bs-text-shadow);
        border-radius: 0 0 5rem 5rem; /* Lengkungan bawah yang unik */
        margin-bottom: 5rem;
        position: relative;
    }
    .hero h1 {
        font-size: 4.5rem;
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: -1px;
    }
    .hero-content {
        transition: transform 0.4s ease-in-out;
    }
    .hero-content:hover {
        transform: scale(1.02);
    }

    /* SECTION 2: FEATURE CARDS (Kotak Keunggulan) */
    .feature-card {
        background: white;
        border-radius: 25px;
        padding: 30px;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
        border-color: var(--theme-primary);
    }
    .icon-circle {
        width: 80px;
        height: 80px;
        background: var(--theme-light-bg);
        color: var(--theme-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: 0.3s;
    }
    .feature-card:hover .icon-circle {
        background: var(--theme-primary);
        color: white;
    }

    /* SECTION 3: CATEGORY CARDS */
    .category-card {
        border-radius: 25px;
        overflow: hidden;
        border: none;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s;
        padding: 20px;
    }
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(25, 135, 84, 0.15);
    }

    /* SECTION 4: PRODUCT CARD (SAMA PERSIS DENGAN KATALOG) */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 25px; /* Konsisten */
        border: none;
        overflow: hidden;
        background: #ffffff;
        cursor: pointer;
        height: 100%;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .product-img-container {
        height: 280px; /* Besar dan jelas */
        overflow: hidden;
        border-radius: 25px 25px 0 0;
    }
    .product-img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .product-card:hover .product-img {
        transform: scale(1.1);
    }

    /* Responsivitas */
    @media (max-width: 768px) {
        .hero h1 { font-size: 2.8rem; }
        .hero { height: 70vh; border-radius: 0 0 3rem 3rem; }
    }
</style>
@endpush


@section('content')

{{-- SECTION 1: HERO --}}
<div class="hero">
    <div class="container text-center hero-content">
        <span class="badge bg-success bg-opacity-75 px-3 py-2 rounded-pill mb-3 fs-6 fw-light">
            <i class="fas fa-seedling me-2"></i> Solusi Pertanian Modern
        </span>
        <h1 class="fw-bold animate__animated animate__fadeInDown mb-4">
            Tumbuhkan Harapan,<br>Mulai dari Bibit Unggul.
        </h1>
        <p class="lead mb-5 fs-5 text-white-50 mx-auto" style="max-width: 700px;">
            Pusat penyedia bibit tanaman buah, hias, dan herbal bersertifikat dengan jaminan kualitas tumbuh terbaik untuk kebun impian Anda.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('user.produk.index') }}" class="btn btn-theme btn-lg shadow-lg">
                Belanja Sekarang <i class="fas fa-arrow-right ms-2"></i>
            </a>
            <a href="#keunggulan" class="btn btn-light btn-lg rounded-pill px-4 text-success fw-bold shadow-lg">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</div>

{{-- SECTION 2: KEUNGGULAN --}}
<div class="container my-5" id="keunggulan">
    <div class="row text-center g-4">

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="fas fa-certificate fa-2x"></i>
                </div>
                <h4 class="fw-bold mb-3">100% Bersertifikat</h4>
                <p class="text-muted">Keaslian varietas terjamin dengan sertifikasi resmi dari dinas pertanian terkait.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="fas fa-box-open fa-2x"></i>
                </div>
                <h4 class="fw-bold mb-3">Garansi Pengiriman</h4>
                <p class="text-muted">Packing kayu standar ekspor. Bibit mati atau rusak di jalan? Kami ganti baru.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="fas fa-user-nurse fa-2x"></i>
                </div>
                <h4 class="fw-bold mb-3">Konsultasi Gratis</h4>
                <p class="text-muted">Bingung cara tanam? Tim ahli agronomi kami siap membimbing Anda sampai panen.</p>
            </div>
        </div>

    </div>
</div>

{{-- SECTION 3: KATEGORI (Compact & Clean) --}}
<div class="container my-5 pt-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h6 class="text-success fw-bold text-uppercase ls-2">Kategori</h6>
            <h2 class="fw-bold text-dark display-6">Pilihan Tanaman</h2>
        </div>
        <a href="{{ route('user.produk.index') }}" class="btn btn-outline-success rounded-pill px-4 fw-bold">Lihat Semua</a>
    </div>

    <div class="row g-4 text-center">
        @foreach([
            ['icon' => 'fa-apple-alt', 'title' => 'Buah-buahan', 'desc' => 'Mangga, Durian, Alpukat'],
            ['icon' => 'fa-tree', 'title' => 'Tanaman Keras', 'desc' => 'Jati, Sengon, Mahoni'],
            ['icon' => 'fa-leaf', 'title' => 'Tanaman Hias', 'desc' => 'Anggrek, Mawar'],
            ['icon' => 'fa-mortar-pestle', 'title' => 'Herbal & Obat', 'desc' => 'Jahe, Kunyit, Kencur']
        ] as $cat)
        <div class="col-lg-3 col-6">
            <div class="category-card h-100">
                <i class="fas {{ $cat['icon'] }} fa-3x text-theme mb-3"></i>
                <h5 class="fw-bold text-dark">{{ $cat['title'] }}</h5>
                <p class="small text-muted mb-0">{{ $cat['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- SECTION 4: PRODUK UNGGULAN (SAME STYLE AS CATALOG) --}}
<div class="bg-theme py-5 mt-5" style="border-radius: 3rem;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-white text-success shadow-sm px-3 py-2 rounded-pill mb-3">Best Seller</span>
            <h2 class="fw-bold display-6">Produk Paling Diminati</h2>
        </div>

        <div class="row g-4">
            {{-- CARD PRODUK 1 --}}
            <div class="col-lg-4 col-md-6">
                <div class="card product-card shadow-lg">
                    <div class="product-img-container">
                        <img src="{{ asset('images/produk/bibit_kopi.jpg') }}" class="product-img" alt="Bibit Mangga">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold text-dark mb-1">Bibit Kopi</h5>
                        <p class="text-muted small mb-3">Peningkatan produktivitas dan kualitas kopi yang lebih baik</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success fw-bold fs-5">Rp 2.000</span>
                            <a href="{{ route('user.produk.index') }}" class="btn btn-theme btn-sm rounded-pill px-3">
                                <i class="fas fa-cart-plus"></i> Beli
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD PRODUK 2 --}}
            <div class="col-lg-4 col-md-6">
                <div class="card product-card shadow-lg">
                    <div class="product-img-container">
                        <img src="{{ asset('images/produk/bibit_pete.jpg') }}" class="product-img" alt="Bibit Alpukat">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold text-dark mb-1">Bibit Petai</h5>
                        <p class="text-muted small mb-3">Menghasilkan buah dengan kualitas lebih baik dibandingkan petai dari bibit biasa.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success fw-bold fs-5">Rp 5.000</span>
                            <a href="{{ route('user.produk.index') }}" class="btn btn-theme btn-sm rounded-pill px-3">
                                <i class="fas fa-cart-plus"></i> Beli
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD PRODUK 3 --}}
            <div class="col-lg-4 col-md-6">
                <div class="card product-card shadow-lg">
                    <div class="product-img-container">
                        <img src="{{ asset('images/produk/sengon.jpg') }}" class="product-img" alt="Bibit Sengon">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold text-dark mb-1">Bibit Sengon</h5>
                        <p class="text-muted small mb-3">Raja buah, garansi validitas.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success fw-bold fs-5">Rp 1500</span>
                            <a href="{{ route('user.produk.index') }}" class="btn btn-theme btn-sm rounded-pill px-3">
                                <i class="fas fa-cart-plus"></i> Beli
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('user.produk.index') }}" class="btn btn-outline-dark rounded-pill px-5 py-3 fw-bold">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</div>

{{-- SECTION 5: CTA PENUTUP --}}
<div class="container my-5 py-5">
    <div class="card bg-success text-white border-0 shadow-lg" style="border-radius: 3rem; overflow: hidden;">
        <div class="card-body p-5 text-center position-relative">
            {{-- Background decoration --}}
            <i class="fas fa-leaf position-absolute text-white opacity-25" style="font-size: 15rem; top: -50px; left: -50px;"></i>

            <h2 class="fw-bold mb-3 position-relative">Siap Menghijaukan Lingkungan?</h2>
            <p class="lead mb-4 opacity-75 position-relative">Dapatkan promo khusus untuk pembelian pertama Anda hari ini.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-5 py-3 text-success fw-bold shadow position-relative">
                Daftar Sekarang Gratis!
            </a>
        </div>
    </div>
</div>

@endsection
