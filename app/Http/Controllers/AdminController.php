<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman Dashboard Admin.
     */
    public function index()
    {
        // 1. Total Jenis Produk
        $totalProduk = Produk::count();

        // 2. Total Transaksi Utama
        $totalTransaksi = Transaksi::count();

        // 3. Total Pendapatan (Hanya status Lunas, dikalkulasikan per transaksi untuk menghindari double counting)
        $totalPendapatan = DB::table('detail_transaksi')
            ->where('status_pembayaran', 'Lunas')
            ->groupBy('id_transaksi')
            ->selectRaw('MAX(total_pembayaran) as total_transaksi')
            ->get()
            ->sum('total_transaksi');

        // 4. Total Transaksi dengan Status Pending
        $totalPending = DB::table('detail_transaksi')
            ->where('status_pembayaran', 'Pending')
            ->distinct('id_transaksi')
            ->count('id_transaksi');

        // 5. Total Transaksi dengan Status Proses
        $totalProses = DB::table('detail_transaksi')
            ->where('status_pembayaran', 'Proses')
            ->distinct('id_transaksi')
            ->count('id_transaksi');

        // 6. Total Transaksi dengan Status Lunas
        $totalLunas = DB::table('detail_transaksi')
            ->where('status_pembayaran', 'Lunas')
            ->distinct('id_transaksi')
            ->count('id_transaksi');

        // Return view dashboard admin beserta variabel statistiknya
        return view('admin.dashboard', compact(
            'totalProduk',
            'totalTransaksi',
            'totalPendapatan',
            'totalPending',
            'totalProses',
            'totalLunas'
        ));
    }
}
