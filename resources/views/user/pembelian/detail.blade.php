@extends('layouts.app')

@section('content')

<div class="container mt-4" style="max-width: 820px;">

    {{-- Header --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('user.transaksi.riwayat') }}"
           class="text-dark me-3"
           style="font-size:1.6rem;text-decoration:none;">
            <i class="bi bi-arrow-left-circle-fill"></i>
        </a>

        <div>
            <h2 class="fw-bold mb-0" style="letter-spacing:-0.5px;">Detail Pembelian</h2>
            <small class="text-muted">Order #{{ $pembelian->id }}</small>
        </div>
    </div>

    {{-- Status Order --}}
    <div class="p-3 mb-4 rounded shadow-sm"
         style="background:white; border-left:5px solid #28a745;">
        <strong>Status:</strong>
        <span class="ms-1">{{ ucfirst($pembelian->status) }}</span>
    </div>

    {{-- Produk --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Daftar Produk</h5>

            <div class="table-responsive">
                <table class="table table-borderless align-middle">
                    <thead class="text-muted small">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pembelian->items as $item)
                        <tr class="border-bottom">
                            <td class="fw-semibold">{{ $item->produk->nama }}</td>
                            <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td class="fw-bold text-success text-end">
                                Rp {{ number_format($item->harga * $item->jumlah,0,',','.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Total --}}
    <div class="card shadow-sm mt-4 border-0 rounded-4">
        <div class="card-body d-flex justify-content-between">
            <h5 class="fw-bold mb-0">Total Pembelian</h5>
            <h3 class="fw-bold text-success mb-0">
                Rp {{ number_format($pembelian->total,0,',','.') }}
            </h3>
        </div>
    </div>

    {{-- Info Pembayaran (hanya pending) --}}
    @if($pembelian->status == 'pending')
    <div class="alert alert-light border shadow-sm mt-4 rounded-4"
         style="border-left:5px solid #ffb300;">
        <h6 class="fw-bold mb-1 text-warning">
            <i class="bi bi-exclamation-circle me-1"></i> Menunggu Pembayaran
        </h6>
        <p class="mb-1 small text-muted">
            Silakan transfer sesuai total pembayaran, lalu unggah bukti transfer agar pesanan
            segera diproses.
        </p>
    </div>
    @endif

    {{-- Upload Bukti Transfer --}}
    @if($pembelian->status == 'pending')
    <div class="card shadow-sm mt-4 border-0 rounded-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Upload Bukti Transfer</h5>

            {{-- Info Rekening --}}
            <div class="p-3 rounded-3 mb-3"
                 style="background:#f5fff5;border:1px solid #daf5da;">
                <strong>BRI</strong><br>
                <span class="text-dark fw-bold">6320-0100-7637-505</span><br>
                <small class="text-muted">a/n Sunarso</small>
            </div>

            <form action="{{ route('user.pembelian.upload', $pembelian->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf

                <label class="form-label fw-semibold">Upload Bukti (jpg/png)</label>
                <input type="file"
                       name="bukti_transfer"
                       class="form-control mb-3 @error('bukti_transfer') is-invalid @enderror"
                       required>

                @error('bukti_transfer')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <button class="btn btn-success w-100 py-2 fw-bold"
                        style="border-radius:10px;">
                    Upload Bukti Pembayaran
                </button>
            </form>

        </div>
    </div>
    @endif

    {{-- Lihat bukti --}}
    @if($pembelian->bukti_transfer)
    <a href="{{ asset('storage/' . $pembelian->bukti_transfer) }}"
       class="btn btn-outline-dark w-100 mt-3 py-2 fw-semibold"
       target="_blank"
       style="border-radius:10px;">
        Lihat Bukti Transfer
    </a>
@endif


    {{-- Back --}}
    <div class="mt-4 mb-5">
        <a href="{{ route('user.produk.index') }}"
           class="btn btn-light border px-4 py-2 fw-semibold"
           style="border-radius:10px;">
            Kembali ke Produk
        </a>
    </div>

</div>

@endsection
