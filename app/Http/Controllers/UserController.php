<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Tampilkan halaman Dashboard User (Pelanggan).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Query produk dengan filter pencarian
        $queryProduk = Produk::query();
        if (!empty($search)) {
            $queryProduk->where('nama_produk', 'like', '%' . $search . '%');
        }

        // Paginasi produk (12 per halaman, memenuhi batas minimal 10)
        $daftarProduk = $queryProduk->paginate(12)->withQueryString();

        // Ambil data user yang sedang login
        $user = Auth::user();

        // Ambil riwayat transaksi user beserta rincian item & produknya
        $riwayatTransaksi = Transaksi::where('id_user', $user->id_user)
            ->with(['detailTransaksi.produk'])
            ->orderBy('id_transaksi', 'desc')
            ->get();

        // Hitung total item unik di keranjang belanja session
        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return view('user.dashboard', compact(
            'daftarProduk',
            'riwayatTransaksi',
            'cartCount',
            'search'
        ));
    }
}
