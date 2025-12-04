<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;
use App\Models\PembelianItem;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // <-- WAJIB ADA INI!

class PembelianController extends Controller
{
    // ================================
    // PROSES PEMBELIAN (CHECKOUT)
    // ================================
    public function store(Request $request)
    {
        $idUser = auth()->id();

        $cartItems = Keranjang::where('id_user', $idUser)->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        DB::beginTransaction();

        try {
            // Hitung total
            $total = 0;
            foreach ($cartItems as $item) {
                $product = Produk::find($item->product_id);
                $total += $product->harga * $item->jumlah;
            }

            // Simpan data pembelian utama
            $pembelian = Pembelian::create([
                'id_user' => $idUser,
                'total'   => $total,
                'status'  => 'pending',
            ]);

            // Simpan item pembelian & kurangi stok
            foreach ($cartItems as $item) {
                $product = Produk::find($item->product_id);

                if ($product->stok < $item->jumlah) {
                    DB::rollBack();
                    return back()->with('error', "Stok produk {$product->nama} tidak mencukupi.");
                }

                $product->stok -= $item->jumlah;
                $product->save();

                PembelianItem::create([
                    'pembelian_id' => $pembelian->id,
                    'product_id'   => $item->product_id,
                    'jumlah'       => $item->jumlah,
                    'harga'        => $product->harga,
                ]);
            }

            // Hapus keranjang
            Keranjang::where('id_user', $idUser)->delete();

            DB::commit();

            return redirect()->route('user.pembelian.show', $pembelian->id)
                 ->with('success', 'Pembelian berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ================================
    // DETAIL PEMBELIAN
    // ================================
    public function detail($id)
    {
        $pembelian = Pembelian::with('items.produk')->findOrFail($id);
        return view('user.pembelian.detail', compact('pembelian'));
    }

    public function detailAdmin($id)
    {
        $pembelian = Pembelian::with('user', 'items.produk')->findOrFail($id);
        return view('admin.transaksi.detail', compact('pembelian'));
    }
    
    // ================================
    // HALAMAN PEMBELIAN (SETELAH KERANJANG)
    // ================================
    public function showPembelian()
    {
        $userId = auth()->id();
        $items = Keranjang::with('produk')
            ->where('id_user', $userId)
            ->get();

        $total = $items->sum(fn($i) => $i->produk->harga * $i->jumlah);
        return view('user.pembelian.index', compact('items', 'total'));
    }

    public function adminPesanan()
    {
        $pesanan = Pembelian::with('user', 'produk')
            ->latest()
            ->get();
        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function riwayat()
    {
        $userId = auth()->id();
        $pembelians = Pembelian::where('id_user', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('user.transaksi.riwayat', compact('pembelians'));
    }

    public function adminIndex()
    {
        $transaksi = Pembelian::with('user')
            ->latest()
            ->get();
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $allowed = ['pending', 'menunggu konfirmasi', 'diproses', 'dikirim', 'selesai'];
        if (!in_array($request->status, $allowed)) {
            return back()->with('error', 'Status tidak valid!');
        }

        $transaksi = Pembelian::findOrFail($id);
        $transaksi->status = $request->status;
        $transaksi->save();

        return back()->with('success', 'Status transaksi berhasil diperbarui!');
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $pembelian = Pembelian::findOrFail($id);
        
        // Pastikan hanya user yang punya hak
        if ($pembelian->id_user !== auth()->id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($request->hasFile('bukti_transfer')) {
            // Hapus file lama jika ada (Menggunakan path relatif yang tersimpan di DB)
            if ($pembelian->bukti_transfer) {
                Storage::disk('public')->delete($pembelian->bukti_transfer);
            }

            // Simpan file ke folder 'bukti' di dalam storage/app/public/
            $path = $request->file('bukti_transfer')->store('bukti', 'public'); 
            
            // Simpan path relatif ke database
            $pembelian->bukti_transfer = $path; 
            $pembelian->status = 'menunggu konfirmasi';
            $pembelian->save();
        }

        return back()->with('success', 'Bukti pembayaran berhasil diupload! Menunggu konfirmasi Admin.');
    }
}