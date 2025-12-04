@extends('layouts.app')

{{-- Font Poppins & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
    /* VARS */
    :root {
        --theme-primary: #198754; 
        --theme-dark: #105c36;
        --theme-light: #e6ffe6;
        --bg-soft: #f7fcf8;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-soft);
    }

    /* --- 1. HEADER STYLE --- */
    .header-card {
        background: #ffffff;
        border-radius: 25px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    .header-deco {
        position: absolute;
        right: -30px;
        top: -40px;
        font-size: 12rem;
        color: var(--theme-primary);
        opacity: 0.04;
        transform: rotate(-10deg);
        transition: all 0.5s ease;
    }
    .header-card:hover .header-deco {
        transform: rotate(0deg) scale(1.1); /* Efek gerak background */
    }

    /* --- 2. PRODUCT CARD STYLE --- */
    .product-card {
        background: #ffffff;
        border: none;
        border-radius: 25px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Efek pantul halus */
        position: relative;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(25, 135, 84, 0.15); /* Shadow hijau pudar */
    }

    /* IMAGE CONTAINER */
    .product-img-wrapper {
        height: 240px;
        overflow: hidden;
        position: relative;
        border-bottom: 1px solid rgba(0,0,0,0.03);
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

    /* --- 3. BUTTONS INTERACTIVE (KUNCI UTAMA) --- */
    
    /* Tombol Detail (Outline yang hidup) */
    .btn-detail-interactive {
        color: var(--theme-primary);
        background: transparent;
        border: 2px solid var(--theme-primary);
        border-radius: 50px;
        font-weight: 700;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        z-index: 1;
    }
    .btn-detail-interactive::before {
        content: "";
        position: absolute;
        top: 0; left: 0; bottom: 0; right: 0;
        background-color: var(--theme-primary);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
        z-index: -1;
    }
    .btn-detail-interactive:hover {
        color: white;
        border-color: var(--theme-primary);
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
    }
    .btn-detail-interactive:hover::before {
        transform: scaleX(1); /* Efek isi warna dari kiri ke kanan */
    }

    /* Tombol Keranjang (Solid dengan efek tekan) */
    .btn-cart-interactive {
        background: linear-gradient(45deg, var(--theme-primary), var(--theme-dark));
        color: white;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
    }
    .btn-cart-interactive:hover {
        transform: scale(1.05) translateY(-2px); /* Membesar dan naik */
        box-shadow: 0 8px 25px rgba(25, 135, 84, 0.5); /* Glow lebih kuat */
        color: white;
    }
    .btn-cart-interactive:active {
        transform: scale(0.95); /* Efek klik */
    }
    .btn-cart-interactive i {
        transition: transform 0.3s ease;
    }
    .btn-cart-interactive:hover i {
        transform: translateX(3px) rotate(-10deg); /* Ikon bergerak */
    }

    /* SEARCH INPUT */
    .search-input {
        border-radius: 50px;
        padding: 15px 25px;
        border: 1px solid #eee;
        background: #fcfcfc;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.02);
        transition: all 0.3s;
    }
    .search-input:focus {
        border-color: var(--theme-primary);
        background: white;
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.15);
        transform: translateY(-2px);
    }

    /* BADGE STOK */
    .badge-stock {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
        z-index: 2;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        backdrop-filter: blur(5px); /* Efek kaca */
    }
</style>

@section('content')

<div class="container my-5">

    {{-- 1. HEADER SECTION --}}
    <div class="card header-card mb-5">
        <i class="fas fa-leaf header-deco"></i> 
        
        <div class="card-body p-4 p-md-5 position-relative z-1">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="fw-bold text-dark mb-2" style="font-weight: 800; font-size: 2.5rem;">
                        <span class="text-success">Katalog</span> Bibit Unggul
                    </h1>
                    <p class="text-muted mb-0 fs-5">
                        Pilih bibit berkualitas tinggi untuk hasil panen melimpah.
                    </p>
                </div>
                
                <div class="col-lg-5">
                    <div class="d-flex gap-2 justify-content-lg-end mb-3">
                        <a href="{{ route('user.transaksi.riwayat') }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-bold btn-sm">
                            <i class="fas fa-receipt me-1"></i> Riwayat
                        </a>
                        <a href="{{ route('user.keranjang.index') }}" class="btn btn-success rounded-pill px-4 py-2 fw-bold btn-sm shadow-sm">
                            <i class="fas fa-shopping-cart me-1"></i> Keranjang
                        </a>
                    </div>
                    
                    <div class="position-relative">
                        <input type="text" id="searchProduk" class="form-control search-input" placeholder="Cari nama bibit (misal: Mangga)...">
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-success">
                            <i class="fas fa-search fa-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. PRODUCT GRID SECTION --}}
    <div class="d-flex align-items-center justify-content-between mb-4 px-2">
        <h3 class="fw-bold text-dark mb-0" style="font-weight: 800;">Koleksi Terbaru</h3>
        <span class="badge bg-light text-success border border-success px-3 py-2 rounded-pill shadow-sm">
            {{ $produk->count() }} Produk Tersedia
        </span>
    </div>

    <div class="row g-4"> 
        @forelse ($produk as $p)
            <div class="col-6 col-md-4 col-lg-3 product-item"> 

                <div class="card product-card h-100">
                    
                    {{-- IMAGE --}}
                    <div class="product-img-wrapper">
                        @if($p->stok > 0)
                            <span class="badge bg-white text-success badge-stock">
                                <i class="fas fa-check me-1"></i> {{ $p->stok }} Stok
                            </span>
                        @else
                            <span class="badge bg-danger text-white badge-stock">
                                <i class="fas fa-times me-1"></i> Habis
                            </span>
                        @endif

                        @if($p->foto)
                            <img src="{{ asset('storage/' . $p->foto) }}" class="product-img" alt="{{ $p->nama }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                <i class="fas fa-image fa-3x opacity-25"></i>
                            </div>
                        @endif
                    </div>

                    {{-- CONTENT --}}
                    <div class="card-body p-3 d-flex flex-column">
                        <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 1.1rem;">{{ $p->nama }}</h6>
                        
                        <div class="mb-3">
                            <span class="text-success fw-bold fs-5">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="mt-auto d-flex flex-column gap-2">
                            
                            {{-- Detail (Outline Animated) --}}
                            <a href="{{ route('user.produk.detail', $p->id) }}" 
                               class="btn btn-detail-interactive btn-sm w-100 py-2">
                                Lihat Detail
                            </a>

                            {{-- Keranjang (Solid Glow) --}}
                            @if($p->stok > 0)
                                <form action="{{ route('user.keranjang.store') }}" method="POST" class="d-block w-100">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <input type="hidden" name="jumlah" value="1">
                                    <button class="btn btn-cart-interactive btn-sm w-100 py-2">
                                        <i class="fas fa-cart-plus me-2"></i> Tambah
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm w-100 rounded-pill py-2 fw-bold" disabled style="opacity: 0.6;">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        @empty
            <div class="col-12 text-center py-5">
                <div class="card border-0 bg-light rounded-4 p-5">
                    <i class="fas fa-leaf text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                    <h4 class="text-muted fw-bold">Belum ada produk tersedia</h4>
                    <p class="text-muted">Katalog kami sedang diperbarui. Silakan kembali lagi nanti.</p>
                </div>
            </div>
        @endforelse
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('searchProduk').addEventListener('keyup', function () {
        let keyword = this.value.toLowerCase();
        let items = document.querySelectorAll('.product-item'); 

        items.forEach(item => {
            let name = item.querySelector('h6').textContent.toLowerCase();
            if (name.includes(keyword)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endpush