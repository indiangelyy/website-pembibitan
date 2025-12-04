@extends('admin.layouts.main')

@section('title', 'Kelola Transaksi')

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

    /* STATUS BADGES */
    .badge-status {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    /* FORM SELECT CUSTOM */
    .form-select-status {
        border-radius: 10px;
        border: 1px solid #eee;
        font-size: 0.85rem;
        padding: 5px 10px;
        cursor: pointer;
    }
    .form-select-status:focus {
        border-color: var(--theme-primary);
        box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.1);
    }
</style>

@section('content')

<div class="container-fluid px-0">

    {{-- 1. HEADER SECTION --}}
    <div class="header-card">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success me-3">
                <i class="bi bi-receipt-cutoff fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-1">Kelola Transaksi</h4>
                <p class="text-muted small mb-0">Pantau status pembayaran dan pengiriman.</p>
            </div>
        </div>
        
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill px-4 fw-bold text-muted border shadow-sm btn-sm">
            <i class="bi bi-grid-fill me-2"></i> Dashboard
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
                        <th class="text-center" width="60">ID</th>
                        <th>Pelanggan</th>
                        <th>Total Bayar</th>
                        <th>Status Saat Ini</th>
                        <th class="text-center">Detail</th>
                        <th style="min-width: 160px;">Ubah Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $t)
                        <tr>
                            {{-- ID --}}
                            <td class="text-center fw-bold text-muted">#{{ $t->id }}</td>
                            
                            {{-- PELANGGAN (Dengan Inisial) --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar shadow-sm">
                                        {{ substr($t->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="d-block fw-bold text-dark">{{ $t->user->name }}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ $t->created_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- TOTAL --}}
                            <td>
                                <span class="fw-bold text-success">
                                    Rp {{ number_format($t->total, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- STATUS BADGE --}}
                            <td>
                                <span class="badge-status 
                                    @if($t->status=='pending') bg-warning text-dark bg-opacity-25
                                    @elseif($t->status=='menunggu konfirmasi') bg-info text-info bg-opacity-10 border border-info
                                    @elseif($t->status=='diproses') bg-primary text-primary bg-opacity-10 border border-primary
                                    @elseif($t->status=='dikirim') bg-secondary text-secondary bg-opacity-10 border border-secondary
                                    @else bg-success text-success bg-opacity-10 border border-success
                                    @endif">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>

                            {{-- TOMBOL DETAIL --}}
                            <td class="text-center">
                                <a href="{{ route('admin.transaksi.detail', $t->id) }}" 
                                   class="btn btn-sm btn-light text-success rounded-pill px-3 fw-bold border shadow-sm"
                                   title="Lihat Detail Lengkap">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>

                            {{-- FORM UBAH STATUS --}}
                            <td>
                                @if($t->bukti_transfer)
                                    <form action="{{ route('admin.transaksi.updateStatus', $t->id) }}" method="POST">
                                        @csrf
                                        <select name="status" class="form-select form-select-status shadow-sm" onchange="this.form.submit()">
                                            <option value="menunggu konfirmasi" {{ $t->status=='menunggu konfirmasi' ? 'selected' : '' }}>⏳ Konfirmasi</option>
                                            <option value="diproses" {{ $t->status=='diproses' ? 'selected' : '' }}>📦 Diproses</option>
                                            <option value="dikirim" {{ $t->status=='dikirim' ? 'selected' : '' }}>🚚 Dikirim</option>
                                            <option value="selesai" {{ $t->status=='selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                            <option value="pending" {{ $t->status=='pending' ? 'selected' : '' }}>⚠️ Pending</option>
                                        </select>
                                    </form>
                                @else
                                    <span class="text-muted small fst-italic">
                                        <i class="bi bi-hourglass-split me-1"></i> Menunggu Bukti
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-cart-x text-muted mb-3" style="font-size: 3rem; opacity: 0.5;"></i>
                                    <h6 class="fw-bold text-muted">Belum ada transaksi</h6>
                                    <p class="small text-muted">Data transaksi pelanggan akan muncul di sini.</p>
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