@extends('layouts.app')

@section('content')
    <style>
        .product-card {
            border-radius: 12px;
            overflow: hidden;
            transition: all .2s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 18px rgba(0, 0, 0, 0.12);
        }

        .product-img {
            height: 220px;
            width: 100%;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .price {
            font-weight: 700;
            color: #28a745;
            font-size: 1.05rem;
        }

        .btn-add-cart {
            border-radius: 8px;
            font-weight: 600;
        }

        .title-line {
            font-weight: 700;
            border-left: 4px solid #28a745;
            padding-left: 12px;
        }
    </style>

    <div class="container mt-4">

        {{-- HEADER CARD --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body d-flex justify-content-between align-items-center">

        {{-- Kiri (judul atau apapun) --}}
        <h5 class="fw-bold mb-0">Daftar Produk Bibit Tanaman</h5>

        {{-- Kanan (riwayat + keranjang) --}}
        <div class="d-flex align-items-center">

            {{-- Tombol Riwayat Pembelian --}}
            <a href="{{ route('user.transaksi.riwayat') }}" class="btn btn-outline-primary me-2">
                <i class="bi bi-receipt"></i> Riwayat Pembelian
            </a>

            {{-- Tombol Keranjang --}}
            <a href="{{ route('user.keranjang.index') }}" class="btn btn-outline-success position-relative">
                <i class="bi bi-cart3"></i> Keranjang
                @if(session('cart_count'))
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                        {{ session('cart_count') }}
                    </span>
                @endif
            </a>

        </div>

    </div>
</div>



        {{-- SEARCH BAR --}}
        <div class="input-group mb-4">
            <span class="input-group-text bg-success text-white">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" id="searchProduk" class="form-control" placeholder="Cari produk...">
        </div>

        {{-- PRODUK TERBARU --}}
        <div class="mb-3">
            <h5 class="title-line mb-3">Produk Terbaru</h5>
        </div>


        <div class="row g-4">

            @forelse ($produk as $p)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card shadow-sm">

                        {{-- FOTO --}}
                        @if($p->foto)
                            <img src="{{ asset('storage/' . $p->foto) }}" class="product-img" alt="{{ $p->nama }}">
                        @else
                            <div class="bg-light text-center p-5 text-muted product-img">
                                Tidak ada foto
                            </div>
                        @endif

                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $p->nama }}</h6>

                            <div class="price mb-2">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </div>

                            <small class="text-muted d-block mb-2">Stok: {{ $p->stok }}</small>

                            <div class="d-grid gap-2">
                                <a href="{{ route('user.produk.detail', $p->id) }}" class="btn btn-outline-success btn-sm">
                                    Detail
                                </a>

                                <form action="{{ route('user.keranjang.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $p->id }}">
                                    <button class="btn btn-success btn-sm btn-add-cart w-100">
                                        + Tambah ke Keranjang
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <p class="text-muted text-center">Belum ada produk.</p>
            @endforelse

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('user.produk.index') }}" class="btn btn-outline-success px-4">
                Lihat Semua Produk
            </a>
        </div>

    </div>

    <script>
        document.getElementById('searchProduk').addEventListener('keyup', function () {
            let keyword = this.value.toLowerCase();
            let cards = document.querySelectorAll('.product-card');

            cards.forEach(card => {
                let nama = card.querySelector('h6').textContent.toLowerCase();

                if (nama.includes(keyword)) {
                    card.parentElement.style.display = 'block';
                } else {
                    card.parentElement.style.display = 'none';
                }
            });
        });
    </script>

@endsection
