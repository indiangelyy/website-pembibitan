@extends('admin.layouts.main')

@section('title', 'Kelola Produk')

<style>
    /* VARS */
    :root {
        --theme-primary: #198754; 
        --theme-light: #e6ffe6;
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
        overflow: hidden;
        padding: 5px;
    }

    /* MODERN TABLE */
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
    .table-custom tbody tr:hover {
        background-color: #f9fcf9;
        transform: scale(1.005);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        position: relative;
        z-index: 2;
        transition: 0.2s;
    }
    .table-custom td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .product-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* ACTION BUTTONS */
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
    .btn-edit { background: #fff3cd; color: #ffc107; }
    .btn-edit:hover { background: #ffc107; color: white; }
    
    .btn-delete { background: #f8d7da; color: #dc3545; }
    .btn-delete:hover { background: #dc3545; color: white; }
</style>

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="header-card">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success me-3">
                <i class="bi bi-flower1 fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-1">Daftar Produk</h4>
                <p class="text-muted small mb-0">Kelola katalog bibit tanaman Anda di sini.</p>
            </div>
        </div>
        
        <a href="{{ route('admin.produk.create') }}" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Produk
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i> {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="table-card">
        <div class="table-responsive rounded-4">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="80">Foto</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $p)
                        <tr>
                            <td class="text-center">
                                @if($p->foto)
                                    <img src="{{ asset('storage/' . $p->foto) }}" class="product-thumb" alt="{{ $p->nama }}">
                                @else
                                    <div class="product-thumb bg-light d-flex align-items-center justify-content-center mx-auto text-muted">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <h6 class="fw-bold text-dark mb-1">{{ $p->nama }}</h6>
                                <small class="text-muted">{{ Str::limit($p->deskripsi, 40) }}</small>
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $p->stok > 10 ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning' }} px-3">
                                    {{ $p->stok }} Unit
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn-action btn-edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-action btn-delete" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-25"></i>
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection