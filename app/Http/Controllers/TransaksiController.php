<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar seluruh transaksi dengan filter pencarian dan paginasi (10 per halaman).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Transaksi::with(['user', 'detailTransaksi.produk']);

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('id_transaksi', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('nama', 'like', '%' . $search . '%');
                  });
            });
        }

        // Paginasi minimal 10 item per halaman
        $daftarTransaksi = $query->orderBy('id_transaksi', 'desc')->paginate(10)->withQueryString();

        return view('admin.transaksi.index', compact('daftarTransaksi', 'search'));
    }

    /**
     * Tampilkan detail rincian transaksi terpilih.
     */
    public function show($id_transaksi)
    {
        $transaksi = Transaksi::with(['user', 'detailTransaksi.produk'])->findOrFail($id_transaksi);
        
        // Ambil info detail utama (status, metode, total)
        $infoUtama = $transaksi->detailTransaksi->first();

        return view('admin.transaksi.show', compact('transaksi', 'infoUtama'));
    }

    /**
     * Perbarui status pembayaran dengan memvalidasi alur transisi status.
     * Alur: Pending -> Proses -> Lunas
     */
    public function updateStatus(Request $request, $id_transaksi)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:Pending,Proses,Lunas',
        ]);

        // Cari salah satu baris detail transaksi saat ini untuk memverifikasi status lama
        $detailPertama = DetailTransaksi::where('id_transaksi', $id_transaksi)->firstOrFail();
        
        $statusLama = $detailPertama->status_pembayaran;
        $statusBaru = $request->status_pembayaran;

        // Validasi Aturan Transisi Status
        // 1. Dilarang melompat dari Pending langsung ke Lunas
        if ($statusLama === 'Pending' && $statusBaru === 'Lunas') {
            return back()->with('error', 'Status pembayaran tidak boleh diubah langsung dari Pending ke Lunas. Status harus diubah ke Proses terlebih dahulu.');
        }

        // 2. Dilarang membatalkan transaksi yang sudah Lunas
        if ($statusLama === 'Lunas' && $statusBaru !== 'Lunas') {
            return back()->with('error', 'Transaksi yang sudah Lunas tidak dapat diubah kembali statusnya.');
        }

        // 3. Dilarang mengembalikan status Proses ke Pending
        if ($statusLama === 'Proses' && $statusBaru === 'Pending') {
            return back()->with('error', 'Status pembayaran yang sudah diproses tidak dapat dikembalikan menjadi Pending.');
        }

        // 4. Jika tidak ada perubahan
        if ($statusLama === $statusBaru) {
            return back()->with('success', 'Status pembayaran tidak berubah.');
        }

        // Jalankan update status untuk seluruh item di transaksi ini
        DetailTransaksi::where('id_transaksi', $id_transaksi)->update([
            'status_pembayaran' => $statusBaru
        ]);

        return back()->with('success', "Status transaksi #TRX-" . str_pad($id_transaksi, 5, '0', STR_PAD_LEFT) . " berhasil diperbarui menjadi {$statusBaru}.");
    }
}
