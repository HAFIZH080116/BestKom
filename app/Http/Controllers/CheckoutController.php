<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class CheckoutController extends Controller
{
    /**
     * Tampilkan halaman formulir konfirmasi Checkout.
     */
    public function showCheckout()
    {
        $cart = session()->get('cart', []);
        
        if (count($cart) === 0) {
            return redirect()->route('user.dashboard')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        // Hitung total belanja otomatis
        $totalBelanja = 0;
        foreach ($cart as $item) {
            $totalBelanja += $item['harga_satuan'] * $item['jumlah'];
        }

        $cartCount = count($cart);

        return view('user.checkout', compact('cart', 'totalBelanja', 'cartCount'));
    }

    /**
     * Proses checkout pesanan menggunakan DB::transaction().
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string|max:50',
        ], [
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
            'metode_pembayaran.max' => 'Metode pembayaran maksimal 50 karakter.',
        ]);

        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('user.dashboard')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total belanja
        $grandTotal = 0;
        foreach ($cart as $item) {
            $grandTotal += $item['harga_satuan'] * $item['jumlah'];
        }

        try {
            // Gunakan DB::transaction() untuk menjamin integritas data (ACID)
            DB::transaction(function () use ($cart, $grandTotal, $request) {
                // 1. Simpan Transaksi utama
                $transaksi = Transaksi::create([
                    'id_user' => Auth::user()->id_user,
                    'tanggal_transaksi' => now(),
                ]);

                // 2. Simpan Detail Transaksi & Kurangi Stok Produk
                foreach ($cart as $item) {
                    // Lock record produk untuk pembaruan (menghindari race conditions)
                    $produk = Produk::lockForUpdate()->findOrFail($item['id_produk']);

                    // Verifikasi ketersediaan stok
                    if ($produk->stock < $item['jumlah']) {
                        throw new Exception("Stok produk '{$produk->nama_produk}' tidak mencukupi (Tersisa: {$produk->stock}).");
                    }

                    // Simpan ke detail_transaksi
                    DetailTransaksi::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_produk' => $item['id_produk'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                        'total_pembayaran' => $grandTotal, // Menyimpan total grand belanja di setiap baris detail
                        'metode_pembayaran' => $request->metode_pembayaran,
                        'status_pembayaran' => 'Pending', // Status otomatis Pending saat checkout
                    ]);

                    // Kurangi stok produk
                    $produk->stock -= $item['jumlah'];
                    $produk->save();
                }

                // 3. Kosongkan keranjang belanja di session
                session()->forget('cart');
            });

            return redirect()->route('user.dashboard')->with('success', 'Checkout berhasil! Pesanan Anda saat ini berstatus Pending.');

        } catch (Exception $e) {
            // Jika terjadi kegagalan (misalnya stok habis di tengah transaksi), DB::transaction otomatis rollBack
            return redirect()->route('user.cart.index')->with('error', $e->getMessage());
        }
    }
}
