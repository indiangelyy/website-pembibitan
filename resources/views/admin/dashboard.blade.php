@extends('admin.layouts.main')

@section('title', 'Dashboard Overview')

<style>
    /* VARS */
    :root {
        --theme-primary: #198754; 
        --theme-light: #e6ffe6;
        --text-dark: #333;
        --text-grey: #6c757d;
    }

    /* 1. WELCOME CARD */
    .welcome-card {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        border-radius: 20px;
        border: none;
        color: white;
        padding: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(25, 135, 84, 0.3);
        margin-bottom: 30px;
    }
    .welcome-deco {
        position: absolute;
        right: 20px;
        bottom: -20px;
        font-size: 8rem;
        opacity: 0.1;
        transform: rotate(-10deg);
        color: white;
    }

    /* 2. STATS CARDS */
    .stat-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        padding: 25px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    /* Warna Aksen untuk tiap status */
    .stat-pending { border-bottom: 4px solid #ffc107; }
    .stat-process { border-bottom: 4px solid #0dcaf0; }
    .stat-success { border-bottom: 4px solid #198754; }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }
    /* Background icon sesuai warna */
    .bg-icon-pending { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .bg-icon-process { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    .bg-icon-success { background: rgba(25, 135, 84, 0.1); color: #198754; }

    .stat-value { font-size: 2.5rem; font-weight: 700; color: var(--text-dark); line-height: 1; }
    .stat-label { font-size: 0.9rem; color: var(--text-grey); font-weight: 500; margin-top: 5px; }

    /* 3. CHART CARD */
    .chart-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-top: 30px;
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
</style>

@section('content')

<div class="container-fluid px-0">

    {{-- WELCOME BANNER --}}
    <div class="welcome-card">
        <i class="bi bi-tree-fill welcome-deco"></i>
        <div class="position-relative z-1">
            <h2 class="fw-bold mb-1">Selamat Datang, Admin! 👋</h2>
            <p class="mb-0 opacity-75">Berikut adalah ringkasan performa toko AgroSeed hari ini.</p>
        </div>
    </div>

    {{-- STATS GRID --}}
    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card stat-pending">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-icon bg-icon-pending">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="stat-value">{{ $pending }}</div>
                        <div class="stat-label">Pesanan Pending</div>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill px-3">Menunggu</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-process">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-icon bg-icon-process">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="stat-value">{{ $diproses }}</div>
                        <div class="stat-label">Sedang Diproses</div>
                    </div>
                    <span class="badge bg-info text-white rounded-pill px-3">Proses</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-icon bg-icon-success">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="stat-value">{{ $selesai }}</div>
                        <div class="stat-label">Transaksi Selesai</div>
                    </div>
                    <span class="badge bg-success rounded-pill px-3">Sukses</span>
                </div>
            </div>
        </div>

    </div>

    {{-- CHART SECTION --}}
    <div class="chart-card">
        <div class="chart-header">
            <div>
                <h5 class="fw-bold text-dark mb-0">Grafik Pendapatan</h5>
                <small class="text-muted">Statistik penjualan bulanan tahun ini</small>
            </div>
            <div class="bg-light px-3 py-2 rounded-pill border">
                <i class="bi bi-calendar-event me-2 text-success"></i> <span class="fw-bold small">{{ date('Y') }}</span>
            </div>
        </div>
        
        <div style="height: 350px;">
            <canvas id="chartPendapatan"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartPendapatan').getContext('2d');

    // Membuat Gradient untuk Chart agar lebih estetik
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(25, 135, 84, 0.2)'); // Hijau transparan atas
    gradient.addColorStop(1, 'rgba(25, 135, 84, 0)');   // Putih/Transparan bawah

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($bulanLabels),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($dataPendapatan),
                backgroundColor: gradient, // Pakai gradient
                borderColor: '#198754',    // Garis Hijau Tema
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#198754',
                pointBorderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true, // Isi area bawah garis
                tension: 0.4 // Membuat garis melengkung (smooth)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // Sembunyikan legend agar lebih bersih
                },
                tooltip: {
                    backgroundColor: '#198754',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            let value = context.raw;
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [5, 5], // Garis putus-putus
                        color: '#f0f0f0'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: "compact" }).format(value);
                        },
                        font: { family: 'Poppins' }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Poppins' } }
                }
            }
        }
    });
</script>

@endsection