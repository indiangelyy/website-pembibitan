@extends('admin.layouts.main')

@section('title', 'Kelola Pesanan')

{{-- Style Khusus Halaman Ini --}}
<style>
    /* VARS */
    :root {
        --theme-primary: #198754; 
        --theme-light: #e6ffe6;
        --theme-bg: #f7fcf8;
    }

    /* HEADER CARD */
    .header-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        padding: 25px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* TABLE CARD */
    .table-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden; /* Agar sudut tabel tumpul */
        padding: 5px;
    }

    /* MODERN TABLE STYLING */
    .table-custom {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }
    .table-custom thead th {
        background-color: var(--theme-light);
        color: var(--theme-primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 15px;
        border: none;
    }
    .table-custom tbody tr {
        transition: all 0.2s ease-in-out;
    }
    .table-custom tbody tr:hover {
        background-color: #f9fcf9;
        transform: scale(1.005); /* Efek zoom sangat halus saat hover baris */
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        z-index: 2;
        position: relative;
    }
    .table-custom td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.95rem;
        color: #555;
    }
    .table-custom tr:last-child td {
        border-bottom: none;
    }

    /* AVATAR / INITIALS */
    .user-avatar {
        width: 35px;
        height: 35px;
        background-color: var(--theme-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
        margin-right: 10px;
    }

    /* ACTION BUTTON */
    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        border: none;
    }
    .btn-view {
        background: var(--theme-light);
        color: var(--theme-primary);
    }
    .btn-view:hover {
        background: var(--theme-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(25, 135, 84, 0.2);
    }
</style>

@section('content')

<div class="container-fluid px-0">

    {{-- 1. HEADER SECTION --}}
    <div class="header-card">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success me-3">
                <i class="bi bi-bag-check-fill fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-1">Kelola Pesanan</h4>
                <p class="text-muted small mb-0">Pantau semua pesanan masuk dari pelanggan.</p>
            </div>
        </div>
        
        {{-- Tombol Kembali / Dashboard --}}
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold btn-sm">
            <i class="bi bi-arrow-left me-2"></i> Dashboard
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i> {{ session('success') }}
        </div>
    @endif

    {{-- 2. TABLE SECTION --}}
    <div class="table-card">
        <div class="table-responsive rounded-4">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" width="60">#</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal Order</th>
                        <th class="text-center" width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $o)
                        <tr>
                            {{-- NOMOR --}}
                            <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                            
                            {{-- PELANGGAN (Dengan Inisial Avatar) --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar">
                                        {{ substr($o->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="d-block fw-bold text-dark">{{ $o->user->name }}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">ID: {{ $o->user->id }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- PRODUK --}}
                            <td>
                                <span class="fw-semibold text-dark">{{ $o->produk->nama }}</span>
                            </td>

                            {{-- JUMLAH --}}
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">
                                    x{{ $o->jumlah }}
                                </span>
                            </td>

                            {{-- TOTAL HARGA --}}
                            <td>
                                <span class="fw-bold text-success">
                                    Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="d-flex align-items-center text-muted">
                                    <i class="bi bi-calendar3 me-2 small"></i>
                                    {{ $o->created_at->format('d M Y') }}
                                    <small class="ms-2 text-secondary">({{ $o->created_at->format('H:i') }})</small>
                                </div>
                            </td>

                            {{-- AKSI (Tombol Detail Estetik) --}}
                            <td class="text-center">
                                <a href="#" class="btn-action btn-view" title="Lihat Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-inbox text-muted mb-3" style="font-size: 3rem; opacity: 0.5;"></i>
                                    <h6 class="fw-bold text-muted">Belum ada pesanan masuk</h6>
                                    <p class="small text-muted">Pesanan baru akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection