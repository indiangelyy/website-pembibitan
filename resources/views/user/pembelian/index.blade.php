@extends('layouts.app')

{{-- Font & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
    /* VARS TEMA HIJAU */
    :root {
        --theme-primary: #198754; 
        --theme-dark: #105c36;
        --bg-soft: #f7fcf8;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-soft);
    }

    /* CARD STYLE */
    .confirmation-card {
        background: #ffffff;
        border-radius: 25px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    /* TABLE STYLE */
    .table-custom thead {
        background-color: #e6ffe6; /* Hijau muda halus */
    }
    .table-custom th {
        color: var(--theme-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 15px;
        border: none;
    }
    .table-custom td {
        padding: 15px;
        vertical-align: middle;
        color: #444;
        border-bottom: 1px solid #f0f0f0;
    }

    /* TOTAL SECTION */
    .total-section {
        background-color: #fdfdfd;
        border-top: 2px dashed #ddd;
        padding: 20px;
    }

    /* BUTTON */
    .btn-confirm {
        background-color: var(--theme-primary);
        color: white;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 700;
        border: none;
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
    }
    .btn-confirm:hover {
        background-color: var(--theme-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.4);
        color: white;
    }
</style>

@section('content')

<div class="container my-5" style="max-width: 900px;">

    {{-- HEADER --}}
    <div class="mb-4 d-flex align-items-center">
        <a href="{{ route('user.keranjang.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-success">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="fw-bold text-dark mb-0">Konfirmasi Pembelian</h2>
    </div>

    <div class="card confirmation-card">
        <div class="card-body p-0">
            
            {{-- HEADER TABEL --}}
            <div class="p-4 border-bottom">
                <h5 class="fw-bold text-success mb-1">Ringkasan Barang</h5>
                <p class="text-muted small mb-0">Pastikan pesanan Anda sudah benar sebelum melanjutkan pembayaran.</p>
            </div>

            {{-- TABEL ITEM --}}
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Produk</th>
                            <th>Harga Satuan</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- FOTO KECIL --}}
                                        @if($item->produk && $item->produk->foto)
                                            <img src="{{ asset('storage/' . $item->produk->foto) }}" 
                                                 alt="img" 
                                                 class="rounded-3 me-3 shadow-sm" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif

                                        {{-- NAMA PRODUK (FIX: Menggunakan $item->produk->nama) --}}
                                        <div>
                                            <span class="fw-bold text-dark d-block">{{ $item->produk->nama ?? 'Produk tidak ditemukan' }}</span>
                                        </div>
                                    </div>
                                </td>
                                
                                {{-- HARGA SATUAN (FIX: Menggunakan $item->produk->harga) --}}
                                <td>
                                    Rp {{ number_format($item->produk->harga ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- JUMLAH --}}
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                        x{{ $item->jumlah }}
                                    </span>
                                </td>

                                {{-- SUBTOTAL --}}
                                <td class="text-end fw-bold text-success">
                                    Rp {{ number_format(($item->produk->harga ?? 0) * $item->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- TOTAL SECTION --}}
            <div class="total-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark mb-0">Total Pembayaran</h4>
                    <h3 class="fw-bold text-success mb-0">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </h3>
                </div>

                {{-- FORM CHECKOUT --}}
                <form action="{{ route('user.pembelian.store') }}" method="POST">
                    @csrf
                    {{-- Data item diambil ulang di controller berdasarkan keranjang user, jadi tidak perlu input hidden item --}}
                    
                    <button type="submit" class="btn-confirm">
                        <i class="fas fa-check-circle me-2"></i> Buat Pesanan & Bayar
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection