@extends('admin.layouts.main')

@section('title', 'Edit Produk')

<style>
    .form-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 30px;
    }
    .form-label { font-weight: 600; color: #555; margin-bottom: 8px; }
    .form-control {
        border-radius: 12px; padding: 12px 15px; border: 1px solid #eee; background-color: #fcfcfc;
    }
    .form-control:focus {
        border-color: #198754; box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1); background-color: #fff;
    }
    .current-img {
        width: 100px; height: 100px; object-fit: cover; border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
</style>

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.produk.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-success">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-bold mb-0">Edit: {{ $product->nama }}</h4>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.produk.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Nama Bibit</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $product->nama) }}" required>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Harga (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-4 fw-bold text-muted">Rp</span>
                        <input type="number" name="harga" class="form-control border-start-0 rounded-end-4" value="{{ old('harga', $product->harga) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stok Saat Ini</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $product->stok) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi Produk</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Produk</label>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($product->foto)
                        <img src="{{ asset('storage/' . $product->foto) }}" class="current-img" alt="Current">
                    @else
                        <div class="current-img bg-light d-flex align-items-center justify-content-center text-muted">
                            <i class="bi bi-image fs-4"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengganti foto.</small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-5">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-light rounded-pill px-4 fw-bold text-muted">Batal</a>
                <button type="submit" class="btn btn-warning text-white rounded-pill px-5 fw-bold shadow-sm">Update Perubahan</button>
            </div>

        </form>
    </div>

</div>
@endsection