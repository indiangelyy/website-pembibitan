@extends('admin.layouts.main')

@section('content')

<div class="container my-4">
    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.transaksi.index') }}" class="text-success fs-4 me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="fw-bold text-success mb-0">Detail Transaksi #{{ $pembelian->id }}</h4>
        </div>
        
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-list"></i> Kembali ke Daftar Transaksi
        </a>
    </div>
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        {{-- KOLOM KIRI: INFO TRANSAKSI & BUKTI BAYAR --}}
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white fw-bold">
                    Informasi Pembayaran & Status
                </div>
                <div class="card-body">
                    <p><strong>Nama User:</strong> {{ $pembelian->user->name }}</p>
                    <p><strong>Status:</strong>
                        <span class="badge
                            @if($pembelian->status=='pending') bg-warning text-dark
                            @elseif($pembelian->status=='menunggu konfirmasi') bg-info
                            @elseif($pembelian->status=='diproses') bg-primary
                            @elseif($pembelian->status=='dikirim') bg-info
                            @else bg-success
                            @endif">
                            {{ ucfirst($pembelian->status) }}
                        </span>
                    </p>
                    <p><strong>Tanggal Order:</strong> {{ $pembelian->created_at->format('d M Y H:i') }}</p>
                    <p><strong>Total Bayar:</strong> <strong class="text-success fs-5">Rp {{ number_format($pembelian->total,0,',','.') }}</strong></p>
                    
                    <hr>
                    
                    {{-- BUKTI TRANSFER (DITAMPILKAN LANGSUNG) --}}
                    <h5>Bukti Transfer:</h5>
                    @if($pembelian->bukti_transfer)
                        <a href="{{ asset('storage/' . $pembelian->bukti_transfer) }}" target="_blank">
                            <img src="{{ asset('storage/' . $pembelian->bukti_transfer) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="img-fluid rounded shadow-sm"
                                 style="max-width: 250px; height: auto;">
                        </a>
                        <small class="d-block mt-1 text-muted">Klik untuk melihat gambar penuh.</small>
                    @else
                        <div class="alert alert-secondary">User belum mengupload bukti transfer.</div>
                    @endif
                    
                    {{-- FORM UBAH STATUS --}}
                    <h5 class="mt-4">Ubah Status Transaksi:</h5>
                    <form action="{{ route('admin.transaksi.updateStatus', $pembelian->id) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $pembelian->status=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="menunggu konfirmasi" {{ $pembelian->status=='menunggu konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                <option value="diproses" {{ $pembelian->status=='diproses' ? 'selected' : '' }}>Diproses (Siap Kirim)</option>
                                <option value="dikirim" {{ $pembelian->status=='dikirim' ? 'selected' : '' }}>Dikirim</option>
                                <option value="selesai" {{ $pembelian->status=='selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: DAFTAR ITEM --}}
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white fw-bold">
                    Daftar Produk
                </div>
                <div class="card-body p-3">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-success text-center">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembelian->items as $index => $item)
                                <tr class="text-center">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->produk->nama }}</td>
                                    <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td>Rp {{ number_format($item->harga * $item->jumlah,0,',','.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection