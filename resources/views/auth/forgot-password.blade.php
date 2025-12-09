@extends('layouts.app')

@section('content')
<div style="display:flex; justify-content:center; align-items:center; min-height:90vh;">
    <div class="auth-box shadow-lg p-4 rounded-4 animate-card"
         style="max-width: 430px; width:100%; background:white; border:1px solid #e9ecef;">

        {{-- TITLE --}}
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center mb-2">
                <div class="circle-icon bg-success text-white shadow-sm">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
            </div>
            <h4 class="fw-bold text-success mb-1">Reset Password</h4>
            <p class="text-muted small">
                Masukkan email terdaftar. Kami akan mengirim link reset password untukmu.
            </p>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success text-center py-2 small">{{ session('success') }}</div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('status'))
            <div class="alert alert-success text-center py-2 small">{{ session('status') }}</div>
        @endif

        {{-- FORM --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            {{-- Email --}}
            <div class="form-floating mb-3">
                <input type="email" name="email" id="email"
                       class="form-control shadow-sm border-success"
                       placeholder="email@example.com"
                       value="{{ old('email') }}" required autofocus>
                <label for="email"><i class="bi bi-envelope-fill me-1"></i> Email</label>
                @error('email')
                    <small class="text-danger ps-1">{{ $message }}</small>
                @enderror
            </div>

            {{-- Button --}}
            <button type="submit"
                    class="btn btn-success w-100 py-2 rounded-3 btn-hover">
                <i class="bi bi-send-fill me-1"></i> Kirim Link Reset
            </button>

            {{-- Back to login --}}
            <p class="text-center mt-4 mb-0 text-muted small">
                Sudah ingat password?
                <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none hover-link">
                    Masuk Sekarang
                </a>
            </p>
        </form>
    </div>
</div>

{{-- Extra CSS untuk efek animasi --}}
<style>
    .animate-card {
        animation: fadeInUp .6s ease;
    }

    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    .circle-icon {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display:flex;
        justify-content:center;
        align-items:center;
        font-size: 24px;
    }

    .btn-hover:hover {
        transform: scale(1.03);
        transition: .2s;
        box-shadow: 0 4px 15px rgba(76,175,80,0.3);
    }

    .hover-link:hover {
        text-decoration: underline;
    }
</style>
@endsection
