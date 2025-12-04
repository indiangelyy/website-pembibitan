<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================
        // STATISTIK STATUS PESANAN
        // ============================
        $pending  = Pembelian::where('status', 'pending')->count();
        $diproses = Pembelian::where('status', 'diproses')->count();
        $selesai  = Pembelian::where('status', 'selesai')->count();

        // ============================
        // GRAFIK PENDAPATAN BULANAN
        // ============================
        // Menggunakan kolom 'total' (bukan total_harga)
        $pendapatan = Pembelian::selectRaw('MONTH(created_at) as bulan, SUM(total) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        // Convert ke array lengkap 12 bulan
        $bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        $dataPendapatan = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataPendapatan[] = $pendapatan[$i] ?? 0;
        }

        return view('admin.dashboard', compact(
            'pending',
            'diproses',
            'selesai',
            'bulanLabels',
            'dataPendapatan'
        ));
    }
}
