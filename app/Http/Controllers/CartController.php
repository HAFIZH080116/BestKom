<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Tampilkan isi keranjang belanja.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Hitung total belanja otomatis
        $totalBelanja = 0;
        foreach ($cart as $item) {
            $totalBelanja += $item['harga_satuan'] * $item['jumlah'];
        }

        $cartCount = count($cart);

        return view('user.cart', compact('cart', 'totalBelanja', 'cartCount'));
    }

    /**
     * Tambah produk ke keranjang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produk,id_produk',
            'jumlah' => 'required|integer|min:1',
        ], [
            'id_produk.required' => 'Produk tidak valid.',
            'id_produk.exists' => 'Produk tidak ditemukan.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah.min' => 'Jumlah barang minimal 1.',
        ]);

        $id_produk = $request->id_produk;
        $jumlah = $request->jumlah;

        $produk = Produk::findOrFail($id_produk);

        // Cek ketersediaan stok
        if ($produk->stock < $jumlah) {
            return back()->with('error', 'Stok produk tidak mencukupi untuk jumlah pembelian yang diminta.');
        }

        $cart = session()->get('cart', []);

        // Jika produk sudah ada di keranjang, jumlahnya ditambahkan
        if (isset($cart[$id_produk])) {
            $newJumlah = $cart[$id_produk]['jumlah'] + $jumlah;

            // Cek ketersediaan stok setelah penambahan
            if ($produk->stock < $newJumlah) {
                return back()->with('error', 'Jumlah barang di keranjang melebihi stok yang tersedia.');
            }

            $cart[$id_produk]['jumlah'] = $newJumlah;
        } else {
            // Tambah item baru ke keranjang
            $cart[$id_produk] = [
                'id_produk' => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga_satuan' => $produk->harga_satuan,
                'jumlah' => $jumlah,
                'stock' => $produk->stock,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('user.dashboard')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update jumlah item di keranjang.
     */
    public function update(Request $request, $id_produk)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ], [
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah.min' => 'Jumlah barang minimal 1.',
        ]);

        $jumlah = $request->jumlah;
        $produk = Produk::findOrFail($id_produk);

        // Cek ketersediaan stok
        if ($produk->stock < $jumlah) {
            return back()->with('error', 'Stok produk tidak mencukupi untuk jumlah tersebut.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id_produk])) {
            $cart[$id_produk]['jumlah'] = $jumlah;
            session()->put('cart', $cart);
            return back()->with('success', 'Keranjang berhasil diperbarui.');
        }

        return back()->with('error', 'Produk tidak ditemukan di keranjang belanja.');
    }

    /**
     * Hapus produk dari keranjang.
     */
    public function destroy($id_produk)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id_produk])) {
            unset($cart[$id_produk]);
            session()->put('cart', $cart);
            return back()->with('success', 'Produk berhasil dihapus dari keranjang belanja.');
        }

        return back()->with('error', 'Produk tidak ditemukan di keranjang belanja.');
    }

    /**
     * Kosongkan seluruh isi keranjang.
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('user.cart.index')->with('success', 'Keranjang belanja dikosongkan.');
    }
}
