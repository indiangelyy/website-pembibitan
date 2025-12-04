<?php

namespace App\Http\View\Composers;

use App\Models\Keranjang; // Pastikan Model ini ada
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class CartComposer
{
    public function compose(View $view)
    {
        $cartCount = 0;
        
        if (Auth::check() && Auth::user()->role !== 'admin') {
            // Hitung total kuantitas barang di keranjang user yang sedang login
            $cartCount = Keranjang::where('id_user', Auth::id())->sum('jumlah');
        }

        $view->with('cartCount', $cartCount);
    }
}