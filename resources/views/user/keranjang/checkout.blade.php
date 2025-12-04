@extends('layouts.app')

@section('content')

<div class="container mt-2">

<h3>Checkout</h3>

@if($items->isEmpty())
    <div class="alert alert-info">Keranjang kosong</div>
@else
<form action="{{ route('checkout.process') }}" method="post">
    @csrf

    <div class="mb-3">
        <label>Nama Pembeli</label>
        <input name="customer_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input name="customer_email" class="form-control" required>
    </div>

    <div class="ringkasan-pos">
    <h5>Ringkasan Pesanan</h5>
    <ul class="list-group mb-3">
        @foreach($items as $i)
            <li class="list-group-item d-flex justify-content-between">
                <div>{{ $i->nama }} x {{ $i->quantity }}</div>
                <div>Rp {{ number_format($i->harga * $i->quantity,0,',','.') }}</div>
            </li>
        @endforeach
        <li class="list-group-item d-flex justify-content-between">
            <strong>Total</strong>
            <strong>Rp {{ number_format($total,0,',','.') }}</strong>
        </li>
    </ul>
</div>

<style>
    .ringkasan-pos {
        margin-top: -20px;  /* Atur sesuai kebutuhan */
    }
</style>


    <button class="btn btn-success">Konfirmasi & Bayar</button>
</form>
@endif

</div>

@endsection
