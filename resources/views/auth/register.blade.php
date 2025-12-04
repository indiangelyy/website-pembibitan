@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    /* Gunakan style yang sama persis dengan Login agar konsisten */
    body {
        background: linear-gradient(rgba(25, 135, 84, 0.85), rgba(20, 80, 50, 0.9)), 
                    url("{{ asset('images/hero_background.jpg') }}") no-repeat center center/cover;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .main-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    .auth-card {
        background: #ffffff;
        width: 100%;
        max-width: 500px; /* Sedikit lebih lebar untuk register */
        border-radius: 25px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        border: none;
        position: relative;
        overflow: hidden;
    }
    .auth-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 6px;
        background: var(--theme-primary, #198754);
    }
    .form-floating > .form-control {
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        background-color: #f9f9f9;
    }
    .form-floating > .form-control:focus {
        border-color: #198754;
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
    }
    .form-floating > label { color: #888; }
    .btn-auth {
        background-color: #198754;
        color: white;
        font-weight: 700;
        padding: 12px;
        border-radius: 12px;
        width: 100%;
        font-size: 1rem;
        transition: all 0.3s;
        border: none;
        margin-top: 10px;
    }
    .btn-auth:hover {
        background-color: #105c36;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
        color: white;
    }
</style>
@endpush

@section('content')

<div class="auth-card animate__animated animate__fadeInUp">
    
    <div class="text-center mb-4">
        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3">
            <i class="fas fa-user-plus fa-2x"></i>
        </div>
        <h2 class="fw-bold text-dark" style="font-family: 'Poppins', sans-serif;">Buat Akun Baru</h2>
        <p class="text-muted small">Mulai perjalanan berkebun Anda bersama kami.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- NAMA --}}
        <div class="form-floating mb-3">
            <input type="text" name="name" class="form-control" id="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
            <label for="name">Nama Lengkap</label>
            @error('name') <small class="text-danger ps-2">{{ $message }}</small> @enderror
        </div>

        {{-- EMAIL --}}
        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="{{ old('email') }}" required>
            <label for="email">Alamat Email</label>
            @error('email') <small class="text-danger ps-2">{{ $message }}</small> @enderror
        </div>

        {{-- PASSWORD --}}
        <div class="form-floating mb-3">
            <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
            <label for="password">Kata Sandi (Min. 6 karakter)</label>
            @error('password') <small class="text-danger ps-2">{{ $message }}</small> @enderror
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div class="form-floating mb-4">
            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Ulangi Password" required>
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
        </div>

        <button type="submit" class="btn-auth">
            Daftar Sekarang
        </button>

        <p class="text-center mt-4 mb-0 text-muted small">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Masuk Sekarang</a>
        </p>
    </form>

</div>

@endsection