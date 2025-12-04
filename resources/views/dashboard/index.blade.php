@extends('admin.layouts.main')

@section('content')

<style>
    h2 {
        font-size: 20px; /* kecil */
        margin-bottom: 15px;
    }
    .status-card {
        padding: 12px !important; /* kecil */
        font-size: 13px;
    }
    .status-card h3 {
        font-size: 22px; /* kecil */
    }
    .status-card small {
        font-size: 11px;
    }
    .card.mt-4 {
        margin-top: 18px !important;
    }
    .card-body {
        padding: 15px !important; /* kecil */
    }
    .card-title {
        font-size: 16px;
        margin-bottom: 10px;
    }
</style>

<div class="container mt-3">

    {{-- JUDUL --}}
    <h2>Dashboard Admin</h2>

    {{-- CARD STATUS --}}
    <div class="row g-2">

        <!-- Pending -->
        <div class="col-md-4">
            <div class="status-card shadow-sm rounded bg-white">
                <div class="d-flex justify-content-between">
                    <span class="fw-semibold text-secondary" style="font-size:13px;">Pending</span>
                    <span class="badge rounded-pill" style="background:#ffdcb0; color:#c47b00; font-size:10px;">●</span>
                </div>
                <h3 class="mt-1 mb-0 fw-bold">{{ $pending }}</h3>
                <small class="text-muted">Menunggu diproses</small>
            </div>
        </div>

        <!-- Diproses -->
        <div class="col-md-4">
            <div class="status-card shadow-sm rounded bg-white">
                <div class="d-flex justify-content-between">
                    <span class="fw-semibold text-secondary" style="font-size:13px;">Diproses</span>
                    <span class="badge rounded-pill" style="background:#b8e3ff; color:#005b92; font-size:10px;">●</span>
                </div>
                <h3 class="mt-1 mb-0 fw-bold">{{ $diproses }}</h3>
                <small class="text-muted">Sedang diproses</small>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-md-4">
            <div class="status-card shadow-sm rounded bg-white">
                <div class="d-flex justify-content-between">
                    <span class="fw-semibold text-secondary" style="font-size:13px;">Selesai</span>
                    <span class="badge rounded-pill" style="background:#c8ffd6; color:#008a3f; font-size:10px;">●</span>
                </div>
                <h3 class="mt-1 mb-0 fw-bold">{{ $selesai }}</h3>
                <small class="text-muted">Transaksi selesai</small>
            </div>
        </div>

    </div>

    {{-- GRAFIK --}}
    <div class="card mt-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Grafik Pendapatan Bulanan</h5>
            <canvas id="chartPendapatan" style="height:160px;"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartPendapatan');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($bulanLabels),
            datasets: [{
                label: 'Pendapatan',
                data: @json($dataPendapatan),
                borderWidth: 2,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

@endsection
