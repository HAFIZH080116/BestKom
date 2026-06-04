<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use Carbon\Carbon;

class LaporanPenjualanTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Laporan penjualan menghitung pendapatan dengan benar tanpa hitung ganda (double-counting)
     * dan menerapkan filter tanggal dengan benar.
     */
    public function test_sales_report_calculates_correctly_and_filters_by_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Get baseline revenue for today
        $responseBase = $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'tanggal_mulai' => Carbon::now()->toDateString(),
                'tanggal_selesai' => Carbon::now()->toDateString(),
            ]));
        $baselineRevenue = $responseBase->viewData('totalPendapatan') ?? 0;

        $user = User::factory()->create();
        $produk1 = Produk::factory()->create(['harga_satuan' => 500000]);
        $produk2 = Produk::factory()->create(['harga_satuan' => 1000000]);

        // Transaksi 1: LUNAS di tanggal hari ini (Total belanja: 1.500.000)
        // Memiliki 2 detail transaksi (seharusnya tidak dihitung ganda sebagai 3.000.000)
        $transaksi1 = Transaksi::create([
            'id_user' => $user->id_user,
            'tanggal_transaksi' => Carbon::now()->toDateString(),
        ]);
        
        DetailTransaksi::create([
            'id_transaksi' => $transaksi1->id_transaksi,
            'id_produk' => $produk1->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 500000,
            'total_pembayaran' => 1500000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'Lunas',
        ]);
        
        DetailTransaksi::create([
            'id_transaksi' => $transaksi1->id_transaksi,
            'id_produk' => $produk2->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 1000000,
            'total_pembayaran' => 1500000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'Lunas',
        ]);

        // Transaksi 2: PROSES di tanggal hari ini (Tidak boleh masuk laporan)
        $transaksi2 = Transaksi::create([
            'id_user' => $user->id_user,
            'tanggal_transaksi' => Carbon::now()->toDateString(),
        ]);
        
        DetailTransaksi::create([
            'id_transaksi' => $transaksi2->id_transaksi,
            'id_produk' => $produk1->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 500000,
            'total_pembayaran' => 500000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'Proses',
        ]);

        // Transaksi 3: LUNAS tetapi di luar rentang tanggal (Bulan lalu)
        $transaksi3 = Transaksi::create([
            'id_user' => $user->id_user,
            'tanggal_transaksi' => Carbon::now()->subMonth()->toDateString(),
        ]);
        
        DetailTransaksi::create([
            'id_transaksi' => $transaksi3->id_transaksi,
            'id_produk' => $produk1->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 500000,
            'total_pembayaran' => 500000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'Lunas',
        ]);

        // Akses laporan penjualan dengan filter tanggal HARI INI saja
        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'tanggal_mulai' => Carbon::now()->toDateString(),
                'tanggal_selesai' => Carbon::now()->toDateString(),
            ]));

        $response->assertStatus(200);

        // Verifikasi data laporan yang dikirim ke view
        $dataLaporan = $response->viewData('dataLaporan');
        $totalPendapatan = $response->viewData('totalPendapatan');

        // Pastikan Transaksi 1 (Lunas hari ini) muncul di laporan
        $containsTx1 = $dataLaporan->contains('id_transaksi', $transaksi1->id_transaksi);
        $this->assertTrue($containsTx1, 'Transaksi 1 (Lunas hari ini) harus ada dalam laporan.');

        // Pastikan Transaksi 2 (Proses hari ini) TIDAK muncul di laporan
        $containsTx2 = $dataLaporan->contains('id_transaksi', $transaksi2->id_transaksi);
        $this->assertFalse($containsTx2, 'Transaksi 2 (Proses) tidak boleh ada dalam laporan.');

        // Pastikan Transaksi 3 (Lunas bulan lalu) TIDAK muncul di laporan
        $containsTx3 = $dataLaporan->contains('id_transaksi', $transaksi3->id_transaksi);
        $this->assertFalse($containsTx3, 'Transaksi 3 (luar rentang tanggal) tidak boleh ada dalam laporan.');

        // Selisih pendapatan baru dengan baseline harus tepat 1.500.000 (tidak double-counting)
        $this->assertEquals(1500000, $totalPendapatan - $baselineRevenue, 'Peningkatan pendapatan harus tepat 1.500.000 (menandakan tidak ada double-counting).');
    }
}
