<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Tampilkan daftar produk (User atau Admin)
     */
    public function index()
    {
        $produk = Produk::all();

        // ADMIN → tampilkan halaman CRUD
        if (auth()->check() && auth()->user()->role === 'admin') {
            return view('admin.produk.index', compact('produk'));
        }

        // USER & TAMU → tampilkan halaman user
        return view('user.produk.index', compact('produk'));
    }


    /**
     * Tampilkan formulir tambah produk
     */
    public function create()
    {
        return view('admin.produk.create');
    }

    /**
     * Simpan produk baru ke database
     */
    public function store(Request $req)
    {
        // 1. Validasi Input
        $req->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048' // Max 2MB
        ]);

        $data = $req->only('nama', 'deskripsi', 'harga', 'stok');

        // 2. PROSES UPLOAD FOTO
        if ($req->hasFile('foto')) {
            // Menyimpan file di folder storage/app/public/produk
            $path = $req->file('foto')->store('produk', 'public');
            $data['foto'] = $path;
        }

        // 3. Simpan data ke database
        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Detail Produk (untuk user melihat detail produk)
    public function detail($id)
    {
        $produk = Produk::findOrFail($id);
        return view('user.detail', compact('produk'));
    }

    /**
     * Tampilkan formulir edit produk
     */
    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', ['product' => $produk]);
    }

    /**
     * Update produk ke database
     */
    public function update(Request $req, Produk $produk)
    {
        $req->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $req->only('nama', 'deskripsi', 'harga', 'stok');

        if ($req->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            // Simpan foto baru
            $path = $req->file('foto')->store('produk', 'public');
            $data['foto'] = $path;
        }

        $produk->update($data);

        // Perhatian: Ini mungkin salah, rutenya harusnya admin.produk.index
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diupdate.');
    }

    /**
     * Hapus produk
     */
    public function destroy(Produk $produk)
    {
        // Hapus foto dari storage
        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // Ini adalah method yang dipanggil di rute user/dashboard
    public function userDashboard()
    {
        // Logika untuk menampilkan dashboard user, mungkin berisi produk atau riwayat beli
        $produk = Produk::all();
        return view('user.dashboard', compact('produk'));
    }
}