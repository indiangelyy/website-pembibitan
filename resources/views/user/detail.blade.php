@extends('layouts.app')

@section('content')

    <style>
        .main-img {
            height: 420px;
            width: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .thumb-img {
            height: 70px;
            width: 70px;
            object-fit: cover;
            cursor: pointer;
            border-radius: 8px;
            opacity: .85;
            transition: .2s;
        }

        .thumb-img:hover {
            opacity: 1;
        }

        .back-btn {
            position: absolute;
            left: -45px;
            top: 10px;
            font-size: 24px;
            color: #28a745;
            background: white;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .divider {
            height: 1px;
            width: 100%;
            background: #e7e7e7;
            margin: 18px 0;
        }

        .btn-minimal {
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }
    </style>


    <div class="container mt-4">

        <div class="row g-4 justify-content-center">

            <!-- LEFT SIDE: IMAGES -->
            <div class="col-md-6 position-relative">

                <!-- BACK -->
                <a href="{{ route('user.produk.index') }}" class="back-btn">
                    <i class="bi bi-arrow-left"></i>
                </a>

                <!-- MAIN IMAGE -->
                <div class="main-img-box">
                    <img id="mainImage" src="{{ asset('storage/' . $produk->foto) }}" class="main-img">
                </div>

                <!-- THUMBNAIL LIST -->
                <div class="d-flex gap-2 mt-3">
                    <img src="{{ asset('storage/' . $produk->foto) }}" class="thumb-img"
                        onclick="document.getElementById('mainImage').src=this.src">
                </div>

            </div>

            <!-- RIGHT SIDE: DETAIL -->
            <div class="col-md-5">

                <!-- BADGE KATEGORI -->
                <div class="tag-badge">Produk Baru</div>

                <h2 class="fw-bold">{{ $produk->nama }}</h2>
                <div class="text-success fw-bold fs-4 mb-2">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                <div class="divider"></div>



                <!-- DESKRIPSI -->
                <p class="text-muted mt-3">
                    {{ $produk->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>

                <!-- STOCK -->
                <div class="stock-badge mb-3">
                    Stok: {{ $produk->stok }}
                </div>

                <!-- ADD TO CART -->
                <div class="card border-0 shadow-sm p-4 mt-3">

                    <form action="{{ route('user.keranjang.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                        <label class="fw-semibold mb-1">Jumlah</label>
                        <input type="number" name="jumlah" value="1" min="1" class="form-control mb-3" style="width:140px;">

                        <button type="submit" class="btn btn-success btn-minimal w-100">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

@endsection
