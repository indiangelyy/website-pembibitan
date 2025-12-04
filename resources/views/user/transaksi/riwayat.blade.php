@extends('layouts.app')

{{-- Memastikan Font Poppins ada --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    /* VARS (Konsisten dengan Beranda/Produk) */
    :root {
        --theme-primary: #198754; 
        --theme-dark: #105c36;
        --theme-bg: #f7fcf8;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--theme-bg);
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

    /* TRANSACTION CARD STYLE */
    .transaction-card {
        background: #ffffff;
        border: none;
        border-radius: 25px; /* Sudut membulat premium */
        transition: all 0.3s ease;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        border-left: 6px solid transparent; /* Border indikator default */
    }
    
    /* Warna Border Kiri Berdasarkan Status */
    .transaction-card.status-pending { border-left-color: #ffc107; }
    .transaction-card.status-success { border-left-color: #198754; }
    .transaction-card.status-info { border-left-color: #0dcaf0; }
    
    .transaction-card:hover {
        transform: translateY(-5px); /* Efek naik */
        box-shadow: 0 15px 30px rgba(25, 135, 84, 0.15); /* Shadow hijau halus */
    }

    /* ICON CONTAINER */
    .icon-box {
        width: 55px;
        height: 55px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(25, 135, 84, 0.1);
        color: var(--theme-primary);
        margin-right: 15px;
    }

    /* BUTTONS */
    .btn-detail {
        background-color: var(--theme-primary);
        color: white;
        border-radius: 50px;
        padding: 8px 24px;
        font-weight: 600;
        transition: all 0.3s;
        border: 2px solid var(--theme-primary);
    }
    .btn-detail:hover {
        background-color: var(--theme-dark);
        border-color: var(--theme-dark);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3);
    }

    .btn-outline-custom {
        background-color: transparent;
        color: var(--theme-primary);
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        border: 2px solid var(--theme-primary);
        transition: all 0.3s;
    }
    .btn-outline-custom:hover {
        background-color: var(--theme-primary);
        color: white;
    }

    /* BADGE STATUS */
    .badge-custom {
        padding: 8px 16px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
</style>

@section('content')
<div class="container my-5">

    {{-- HEADER AREA (Sama Aesthetic dengan Produk) --}}
    <div class="card header-card p-4 p-md-5 mb-5">
        <i class="bi bi-receipt header-deco"></i> {{-- Dekorasi Background --}}
        
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between position-relative">
            <div>
                <div class="d-flex align-items-center mb-2">
                    <a href="{{ route('landing') }}" class="btn btn-sm btn-light rounded-circle me-3 shadow-sm text-success">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <h1 class="fw-bold text-dark mb-0" style="font-weight: 900; font-size: 2.2rem;">
                        Riwayat Transaksi
                    </h1>
                </div>
                <p class="text-muted ms-md-5 ps-2 mb-0">Lacak status pesanan dan riwayat pembelian bibit Anda.</p>
            </div>
            
            <div class="mt-3 mt-md-0 text-end">
                <span class="badge bg-success rounded-pill px-3 py-2 fs-6">
                    {{ $pembelians->count() }} Pesanan
                </span>
            </div>
        </div>
    </div>

    {{-- ALERT MESSAGES --}}
    @if (session('success'))
        <div class="alert alert-success rounded-4 shadow-sm border-0 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif
    
    @if($pembelians->isEmpty())
        {{-- EMPTY STATE --}}
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="mb-3">
                <i class="bi bi-bag-x text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
            </div>
            <h4 class="fw-bold text-dark">Belum Ada Transaksi</h4>
            <p class="text-muted">Anda belum pernah melakukan pembelian bibit.</p>
            <div class="mt-3">
                <a href="{{ route('user.produk.index') }}" class="btn btn-detail">
                    Mulai Belanja
                </a>
            </div>
        </div>
    @else

        {{-- LIST TRANSAKSI --}}
        <div class="row g-4">
            @foreach($pembelians as $p)
            
            {{-- Tentukan warna border kiri berdasarkan status --}}
            @php
                $borderClass = match($p->status) {
                    'pending' => 'status-pending',
                    'menunggu konfirmasi' => 'status-info',
                    'selesai' => 'status-success',
                    default => ''
                };
                
                $statusColor = match($p->status) {
                    'pending' => 'bg-warning text-dark',
                    'menunggu konfirmasi' => 'bg-info text-white',
                    'diproses' => 'bg-primary text-white',
                    'dikirim' => 'bg-secondary text-white',
                    'selesai' => 'bg-success text-white',
                    default => 'bg-light text-dark'
                };
            @endphp

            <div class="col-12">
                <div class="card transaction-card p-4 {{ $borderClass }}">
                    <div class="row align-items-center">
                        
                        {{-- KOLOM 1: INFO UTAMA --}}
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="d-flex align-items-center">
                                <div class="icon-box">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">Order #{{ $p->id }}</h5>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-calendar-event me-1"></i> {{ $p->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM 2: TOTAL & STATUS --}}
                        <div class="col-md-4 mb-3 mb-md-0 text-md-center">
                            <p class="text-muted small mb-1 text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Total Bayar</p>
                            <h4 class="fw-bold text-dark mb-2">
                                Rp {{ number_format($p->total, 0, ',', '.') }}
                            </h4>
                            <span class="badge badge-custom {{ $statusColor }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </div>

                        {{-- KOLOM 3: AKSI --}}
                        <div class="col-md-4 text-md-end">
                            <div class="d-flex flex-column flex-md-row justify-content-end gap-2 align-items-center">
                                
                                {{-- Tombol Lihat Bukti (Jika Ada) --}}
                                @if($p->bukti_transfer)
                                    <a href="{{ asset('storage/' . $p->bukti_transfer) }}" target="_blank"
                                       class="btn btn-outline-custom btn-sm w-100 w-md-auto">
                                        <i class="bi bi-eye me-1"></i> Bukti
                                    </a>
                                @endif
                                
                                {{-- Tombol Detail --}}
                                <a href="{{ route('user.pembelian.show', $p->id) }}"
                                   class="btn btn-detail btn-sm w-100 w-md-auto">
                                    Detail & Bayar
                                </a>
                            </div>

                            {{-- Notifikasi Kecil Jika Pending --}}
                            @if($p->status == 'pending' && !$p->bukti_transfer)
                                <div class="mt-2 text-center text-md-end">
                                    <small class="text-danger fw-bold">
                                        <i class="bi bi-exclamation-circle-fill"></i> Perlu Pembayaran
                                    </small>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
            
            @endforeach
        </div>

    @endif
</div>
@endsection