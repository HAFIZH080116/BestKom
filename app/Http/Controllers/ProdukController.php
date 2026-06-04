<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class ProdukController extends Controller
{
    /**
     * Tampilkan daftar produk dengan fitur pencarian dan paginasi (10 data per halaman).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Produk::query();
        if (!empty($search)) {
            $query->where('nama_produk', 'like', '%' . $search . '%');
        }

        // Paginasi minimal 10 data per halaman
        $daftarProduk = $query->paginate(10)->withQueryString();

        return view('admin.produk.index', compact('daftarProduk', 'search'));
    }

    /**
     * Tampilkan form tambah produk baru.
     */
    public function create()
    {
        return view('admin.produk.create');
    }

    /**
     * Simpan data produk baru ke database dan proses gambar.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'harga_satuan' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Maksimal 2MB
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk maksimal 150 karakter.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'harga_satuan.min' => 'Harga satuan minimal 0.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min' => 'Stok minimal 0.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus berupa jpg, jpeg, atau png.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Simpan data produk ke database
        $produk = Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga_satuan' => $request->harga_satuan,
            'deskripsi' => $request->deskripsi,
            'stock' => $request->stock,
        ]);

        // Proses upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $ext = $file->getClientOriginalExtension();
            $fileName = $produk->id_produk . '.' . $ext;

            // Simpan gambar ke storage/app/public/produk/
            $file->storeAs('produk', $fileName, 'public');
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit produk.
     */
    public function edit($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);
        return view('admin.produk.edit', compact('produk'));
    }

    /**
     * Perbarui data produk dan tangani upload/overwrite gambar.
     */
    public function update(Request $request, $id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        // Validasi input
        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'harga_satuan' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Maksimal 2MB
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk maksimal 150 karakter.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'harga_satuan.min' => 'Harga satuan minimal 0.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min' => 'Stok minimal 0.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus berupa jpg, jpeg, atau png.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Update data produk ke DB
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga_satuan' => $request->harga_satuan,
            'deskripsi' => $request->deskripsi,
            'stock' => $request->stock,
        ]);

        // Tangani upload gambar baru
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $ext = $file->getClientOriginalExtension();
            $fileName = $produk->id_produk . '.' . $ext;

            // Hapus gambar lama terlebih dahulu jika ada
            $extensions = ['jpg', 'jpeg', 'png'];
            foreach ($extensions as $oldExt) {
                $oldPath = 'produk/' . $produk->id_produk . '.' . $oldExt;
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            // Simpan gambar baru ke storage/app/public/produk/
            $file->storeAs('produk', $fileName, 'public');
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus produk dari database (dan gambar pendukungnya).
     */
    public function destroy($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        try {
            // Hapus data produk dari database (memicu RESTRICT foreign key constraint di MySQL)
            $produk->delete();

            // Jika berhasil terhapus dari database, hapus gambarnya dari storage
            $extensions = ['jpg', 'jpeg', 'png'];
            foreach ($extensions as $ext) {
                $filePath = 'produk/' . $produk->id_produk . '.' . $ext;
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');

        } catch (QueryException $e) {
            // Menangkap error foreign key restrict (SQLSTATE 23000)
            return redirect()->route('admin.produk.index')->with('error', 'Produk tidak dapat dihapus karena telah digunakan dalam transaksi penjualan.');
        }
    }
}
