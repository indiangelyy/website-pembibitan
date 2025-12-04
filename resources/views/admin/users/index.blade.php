@extends('admin.layouts.main')

@section('title', 'Kelola Pengguna')

<style>
    /* VARS */
    :root {
        --theme-primary: #198754; 
        --theme-light: #e6ffe6;
    }

    /* HEADER CARD */
    .header-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        padding: 25px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* TABLE CARD */
    .table-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        padding: 5px;
    }

    /* MODERN TABLE */
    .table-custom thead th {
        background-color: var(--theme-light);
        color: var(--theme-primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 15px;
        border: none;
    }
    .table-custom tbody tr:hover {
        background-color: #f9fcf9;
        transform: scale(1.005);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        z-index: 2;
        position: relative;
        transition: 0.2s;
    }
    .table-custom td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    /* USER AVATAR */
    .user-avatar {
        width: 40px;
        height: 40px;
        background-color: var(--theme-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
        box-shadow: 0 4px 10px rgba(25, 135, 84, 0.2);
    }

    /* BADGE ROLE */
    .badge-role {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    .role-admin { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
    .role-user { background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; }

    /* ACTION BUTTONS */
    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        border: none;
    }
    .btn-edit { background: #fff3cd; color: #ffc107; }
    .btn-edit:hover { background: #ffc107; color: white; }
    
    .btn-delete { background: #f8d7da; color: #dc3545; }
    .btn-delete:hover { background: #dc3545; color: white; }
</style>

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="header-card">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success me-3">
                <i class="bi bi-people-fill fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-1">Manajemen Pengguna</h4>
                <p class="text-muted small mb-0">Kelola akun administrator dan pelanggan.</p>
            </div>
        </div>
        
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill px-4 fw-bold text-muted border shadow-sm btn-sm">
            <i class="bi bi-grid-fill me-2"></i> Dashboard
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i> {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="table-card">
        <div class="table-responsive rounded-4">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="60">ID</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $u->id }}</td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar">
                                        {{ substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="d-block fw-bold text-dark">{{ $u->name }}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">Bergabung: {{ $u->created_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>

                            <td class="text-muted">{{ $u->email }}</td>

                            <td class="text-center">
                                <span class="badge-role {{ $u->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                    {{ ucfirst($u->role ?? 'User') }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.users.edit', $u->id) }}" class="btn-action btn-edit" title="Edit Data">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-action btn-delete" title="Hapus User">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection