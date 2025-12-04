<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        $idUser = auth()->id();

        $items = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->where('id_user', $idUser)
            ->select('carts.id as id', 'products.nama', 'products.harga', 'products.foto', 'carts.jumlah as jumlah')
            ->get();

        $total = $items->sum(fn($i) => $i->harga * $i->jumlah);

        // Ambil pembelian terakhir user (opsional, bisa null)
        $pembelian = Pembelian::where('id_user', $idUser)->latest()->first();

        return view('user.keranjang.index', compact('items', 'total', 'pembelian'));
    }

    // Tambah barang ke keranjang (dari form/product detail)
    public function store(Request $request)
    {
        $productId = $request->input('product_id') ?? $request->input('produk_id');
        $qty = $request->input('jumlah') ?? $request->input('jumlah') ?? 1;

        $validator = \Validator::make(
            ['product_id' => $productId, 'jumlah' => $qty],
            ['product_id' => 'required|exists:products,id', 'jumlah' => 'required|integer|min:1'],
            ['product_id.required' => 'Produk tidak ditemukan.', 'jumlah.required' => 'Jumlah wajib diisi.']
        );

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $idUser = auth()->id();

        // Cek apakah produk sudah ada di keranjang user ini
        $existing = Keranjang::where('id_user', $idUser)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->jumlah += (int) $qty;
            $existing->save();
        } else {
            Keranjang::create([
                'id_user' => $idUser,
                'product_id' => $productId,
                'jumlah' => $qty,
            ]);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Barang ditambahkan ke keranjang.']);
        }

        return back()->with('success', 'Barang ditambahkan ke keranjang.');
    }

    // Hapus item keranjang
    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id'
        ]);

        $idUser = auth()->id();
        $cart = Keranjang::where('id_user', $idUser)
            ->where('id', $request->cart_id)
            ->first();

        if ($cart) {
            $cart->delete();
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    // Update qty (form di view menggunakan name="quantity")
    public function update(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        $idUser = auth()->id();
        $cart = Keranjang::where('id_user', $idUser)
            ->where('id', $request->cart_id)
            ->first();

        if (!$cart) {
            return back()->withErrors(['cart_id' => 'Cart item tidak ditemukan.']);
        }

        $cart->jumlah = (int) $request->jumlah;
        $cart->save();

        return back()->with('success', 'Jumlah barang di keranjang diperbarui.');
    }
}
