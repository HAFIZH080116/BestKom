<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman filter laporan penjualan beserta rekapitulasi data.
     */
    public function index(Request $request)
    {
        // Default range tanggal bulan ini jika tidak didefinisikan
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->endOfMonth()->toDateString());

        // Ambil data laporan lunas
        $dataLaporan = $this->getLaporanData($tanggalMulai, $tanggalSelesai);
        
        // Hitung total pendapatan
        $totalPendapatan = $dataLaporan->sum('total_bayar');

        return view('admin.laporan.index', compact('dataLaporan', 'totalPendapatan', 'tanggalMulai', 'tanggalSelesai'));
    }

    /**
     * Tampilkan halaman laporan penjualan bersih siap cetak (Print/PDF).
     */
    public function print(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        // Tarik data laporan
        $dataLaporan = $this->getLaporanData($tanggalMulai, $tanggalSelesai);
        $totalPendapatan = $dataLaporan->sum('total_bayar');

        return view('admin.laporan.print', compact('dataLaporan', 'totalPendapatan', 'tanggalMulai', 'tanggalSelesai'));
    }

    /**
     * Helper untuk mengambil data laporan penjualan berstatus Lunas (mencegah double-counting).
     */
    private function getLaporanData($tanggalMulai, $tanggalSelesai)
    {
        $query = DB::table('transaksi')
            ->join('user', 'transaksi.id_user', '=', 'user.id_user')
            ->join('detail_transaksi', 'transaksi.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->where('detail_transaksi.status_pembayaran', 'Lunas')
            ->select(
                'transaksi.id_transaksi',
                'transaksi.tanggal_transaksi',
                'user.nama as nama_pelanggan',
                'detail_transaksi.metode_pembayaran',
                DB::raw('MAX(detail_transaksi.total_pembayaran) as total_bayar') // MAX & GROUP BY menghindari double-counting
            )
            ->groupBy(
                'transaksi.id_transaksi',
                'transaksi.tanggal_transaksi',
                'user.nama',
                'detail_transaksi.metode_pembayaran'
            );

        if (!empty($tanggalMulai)) {
            $query->where('transaksi.tanggal_transaksi', '>=', $tanggalMulai . ' 00:00:00');
        }
        if (!empty($tanggalSelesai)) {
            $query->where('transaksi.tanggal_transaksi', '<=', $tanggalSelesai . ' 23:59:59');
        }

        return $query->orderBy('transaksi.id_transaksi', 'asc')->get();
    }
}
