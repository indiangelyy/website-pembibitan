@extends('layouts.app')

{{-- Memastikan Font Poppins & Icons --}}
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

    /* HEADER CARD STYLE */
    .header-card {
        background: #ffffff;
        border-radius: 25px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .header-deco {
        position: absolute;
        right: -20px;
        top: -20px;
        font-size: 8rem;
        color: var(--theme-primary);
        opacity: 0.05;
        transform: rotate(15deg);
    }

    /* ITEM CARD STYLE (Modern List) */
    .cart-item-card {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 20px;
        transition: all 0.3s ease;
        margin-bottom: 15px;
        overflow: hidden;
    }

    .cart-item-card:hover {
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.1);
        transform: translateY(-3px);
        border-color: var(--theme-light);
    }

    .item-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 15px;
    }

    /* QUANTITY INPUT STYLE */
    .qty-input-group {
        border: 1px solid #eee;
        border-radius: 50px;
        overflow: hidden;
        display: inline-flex;
    }

    .qty-btn {
        background: white;
        border: none;
        padding: 5px 12px;
        color: var(--theme-primary);
        font-weight: bold;
        transition: 0.2s;
    }

    .qty-btn:hover {
        background: var(--theme-light);
    }

    .qty-input {
        width: 50px;
        text-align: center;
        border: none;
        font-weight: 600;
        color: #333;
    }

    .qty-input:focus {
        outline: none;
    }

    /* SUMMARY CARD */
    .summary-card {
        background: #ffffff;
        border-radius: 25px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 100px;
        /* Sticky saat scroll */
    }

    /* BUTTONS */
    .btn-checkout {
        background-color: var(--theme-primary);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
    }

    .btn-checkout:hover {
        background-color: var(--theme-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.4);
        color: white;
    }

    .btn-delete {
        color: #dc3545;
        background: #fff0f0;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        border: none;
    }

    .btn-delete:hover {
        background: #dc3545;
        color: white;
    }
</style>

@section('content')

    <div class="container my-5">

        {{-- HEADER AREA --}}
        <div class="card header-card p-4 p-md-5 mb-5">
            <i class="fas fa-shopping-cart header-deco"></i>

            <div class="d-flex align-items-center">
                <a href="{{ route('user.produk.index') }}"
                    class="btn btn-sm btn-light rounded-circle me-3 shadow-sm text-success">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="fw-bold text-dark mb-1" style="font-weight: 900; font-size: 2.2rem;">
                        Keranjang Belanja
                    </h1>
                    <p class="text-muted mb-0">Periksa kembali bibit pilihan Anda sebelum checkout.</p>
                </div>
            </div>
        </div>

        {{-- ALERT MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success rounded-4 shadow-sm border-0 mb-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        @if($items->isEmpty())
            {{-- EMPTY STATE --}}
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <div class="mb-3">
                    <i class="fas fa-shopping-basket text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                </div>
                <h4 class="fw-bold text-dark">Keranjang Kosong</h4>
                <p class="text-muted">Wah, sepertinya Anda belum memilih bibit unggul kami.</p>
                <div class="mt-3">
                    <a href="{{ route('user.produk.index') }}" class="btn btn-success rounded-pill px-4 py-2 fw-bold">
                        Mulai Belanja
                    </a>
                </div>
            </div>
        @else

            <div class="row align-items-start g-4">

                    {{-- KOLOM KIRI: DAFTAR ITEM (Modern List) --}}
                    <div class="col-lg-8">

                        <h5 class="fw-bold text-dark mb-3">Item dalam Keranjang ({{ $items->count() }})</h5>

                        <div class="d-flex flex-column">
                            @foreach($items as $it)
                                <div class="card cart-item-card p-3">
                                    <div class="row align-items-center g-3">

                                        {{-- GAMBAR --}}
                                        <div class="col-auto">
                                            @if($it->foto)
                                                <img src="{{ asset('storage/' . $it->foto) }}" class="item-img shadow-sm"
                                                    alt="{{ $it->nama }}">
                                            @else
                                                <div
                                                    class="item-img bg-light d-flex align-items-center justify-content-center text-muted rounded-3">
                                                    <i class="fas fa-image fa-2x"></i>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- DETAIL PRODUK --}}
                                        <div class="col">
                                            <h6 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">{{ $it->nama }}</h6>
                                            <p class="text-muted small mb-2">Harga Satuan: <span class="text-success fw-bold">Rp
                                                    {{ number_format($it->harga, 0, ',', '.') }}</span></p>

                                            {{-- QUANTITY CONTROL --}}
                                            <form action="{{ route('user.keranjang.update') }}" method="post"
                                                class="d-inline-block">
                                                @csrf
                                                <input type="hidden" name="cart_id" value="{{ $it->id }}">
                                                <div class="qty-input-group shadow-sm">
                                                    {{-- Logic sederhana: button submit form --}}
                                                    <input type="number" name="jumlah" min="1" value="{{ $it->jumlah }}"
                                                        class="qty-input" onchange="this.form.submit()">
                                                    <button class="qty-btn" type="submit" title="Update">
                                                        <i class="fas fa-sync-alt small"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>

                                        {{-- SUBTOTAL & HAPUS --}}
                                        <div
                                            class="col-md-3 text-md-end d-flex flex-row flex-md-column justify-content-between align-items-center align-items-md-end h-100">
                                            <h5 class="fw-bold text-dark mb-0 mb-md-2">
                                                Rp {{ number_format($it->harga * $it->jumlah, 0, ',', '.') }}
                                            </h5>

                                            <form action="{{ route('user.keranjang.remove') }}" method="post">
                                                @csrf
                                                <input type="hidden" name="cart_id" value="{{ $it->id }}">
                                                <button class="btn-delete shadow-sm" title="Hapus Item">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('user.produk.index') }}" class="text-decoration-none text-success fw-bold">
                                <i class="fas fa-arrow-left me-1"></i> Lanjut Belanja
                            </a>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: RINGKASAN TOTAL (Sticky Card) --}}
                    <div class="col-lg-4">
                        <div class="card summary-card p-3">
                            <h4 class="fw-bold mb-4 text-dark">Ringkasan Pesanan</h4>

                            <div class="d-flex justify-content-between mb-2 text-muted">
                                <span>Subtotal Produk</span>
                                <span class="fw-semibold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4 text-muted">
                                <span>Biaya Layanan</span>
                                <span class="text-success fw-bold">Gratis</span>
                            </div>

                            <hr class="my-4" style="border-top: 2px dashed #eee;">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold text-dark mb-0">Total Bayar</h5>
                                <h3 class="fw-bold text-success mb-0">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                            </div>

                            {{-- TOMBOL CHECKOUT --}}
                            <form action="{{ route('user.pembelian.index') }}" method="GET" class="d-grid">
                                <button type="submit" class="btn btn-checkout">
                                    Checkout Sekarang <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </form>

                            <div class="mt-4 text-center">
                                <small class="text-muted d-block mb-2">Kami Menerima Pembayaran:</small>
                                <div class="d-flex justify-content-center gap-3 text-secondary fs-4">
                                    <i class="fab fa-cc-visa"></i>
                                    <i class="fab fa-cc-mastercard"></i>
                                    <i class="fas fa-university"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        @endif
    </div>

@endsection
