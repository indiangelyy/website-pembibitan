@extends('admin.layouts.main')

@section('title', 'Edit Pengguna')

<style>
    .form-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 40px;
    }
    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #eee;
        background-color: #fcfcfc;
        font-size: 0.95rem;
    }
    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
        background-color: #fff;
    }
    .user-preview {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #198754 0%, #105c36 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
    }
</style>

@section('content')
<div class="container-fluid px-0">

    <div class="row justify-content-center">
        <div class="col-md-6">
            
            {{-- Header Kecil --}}
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-success">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0">Edit Profil Pengguna</h4>
                    <p class="text-muted small mb-0">Perbarui informasi akun pengguna.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-card">
                
                <div class="d-flex flex-column align-items-center mb-4">
                    <div class="user-preview">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                    <span class="badge bg-light text-dark border mt-2">{{ ucfirst($user->role ?? 'User') }}</span>
                </div>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-4 text-muted">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="name" class="form-control border-start-0 rounded-end-4" 
                                   value="{{ $user->name }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-4 text-muted">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control border-start-0 rounded-end-4" 
                                   value="{{ $user->email }}" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-success rounded-pill py-2 fw-bold shadow-sm">
                            <i class="bi bi-check-lg me-2"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

</div>
@endsection