@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    /* BACKGROUND KHUSUS HALAMAN AUTH */
    body {
        /* Latar belakang gambar dengan overlay hijau gelap */
        background: linear-gradient(rgba(25, 135, 84, 0.85), rgba(20, 80, 50, 0.9)),
                    url("{{ asset('images/hero_background.jpg') }}") no-repeat center center/cover;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* MENYESUAIKAN LAYOUT AGAR CARD DI TENGAH */
    .main-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    /* STYLE KARTU LOGIN */
    .auth-card {
        background: #ffffff;
        width: 100%;
        max-width: 450px; /* Lebar ideal untuk login */
        border-radius: 25px; /* Sudut membulat premium */
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2); /* Shadow yang dalam */
        border: none;
        position: relative;
        overflow: hidden;
    }

    /* HIASAN ATAS KARTU */
    .auth-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: var(--theme-primary, #198754); /* Garis hijau di atas */
    }

    /* FORM INPUT */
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
    .form-floating > label {
        color: #888;
    }

    /* TOMBOL */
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

    /* LOGO DI TENGAH */
    .auth-logo {
        width: 60px;
        margin-bottom: 15px;
    }
</style>
@endpush

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush

@section('content')

<div class="auth-card animate__animated animate__fadeInUp">

    <div class="text-center mb-4">
        {{-- Ganti dengan logo Anda --}}
        {{-- <img src="{{ asset('storage/logo/logo_agrooseed.png') }}" alt="Logo" class="auth-logo"> --}}
        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3">
            <i class="fas fa-leaf fa-2x"></i>
        </div>
        <h2 class="fw-bold text-dark" style="font-family: 'Poppins', sans-serif;">Selamat Datang</h2>
        <p class="text-muted small">Masuk untuk mengelola bibit impian Anda.</p>
    </div>

    {{-- ALERT --}}
    @if ($errors->has('login_gagal'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 small text-center">
            <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first('login_gagal') }}
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 small text-center">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- EMAIL --}}
        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
            <label for="email">Alamat Email</label>
            @error('email') <small class="text-danger ps-2">{{ $message }}</small> @enderror
        </div>

        {{-- PASSWORD --}}
        <div class="form-floating mb-3 position-relative">
            <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
            <label for="password">Kata Sandi</label>
            <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="cursor: pointer;" onclick="togglePassword()">
                <i class="fas fa-eye" id="toggleIcon"></i>
            </span>
            @error('password') <small class="text-danger ps-2">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
            </div>
            <a href="{{ route('password.request') }}" class="small text-success fw-bold text-decoration-none">Lupa Sandi?</a>
        </div>

        <button type="submit" class="btn-auth">
            Masuk Sekarang
        </button>

        <p class="text-center mt-4 mb-0 text-muted small">
            Belum punya akun? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar Sekarang</a>
        </p>
    </form>

</div>

@endsection
