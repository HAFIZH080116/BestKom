<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TransaksiStatusFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function createTestTransaksi($statusInitial = 'Pending')
    {
        $user = User::factory()->create();
        $produk = Produk::factory()->create();
        $transaksi = Transaksi::create([
            'id_user' => $user->id_user,
            'tanggal_transaksi' => now(),
        ]);
        $detail = DetailTransaksi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'id_produk' => $produk->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 500000,
            'total_pembayaran' => 500000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => $statusInitial,
        ]);

        return $transaksi;
    }

    /**
     * Dilarang melompat dari Pending langsung ke Lunas.
     */
    public function test_cannot_bypass_pending_to_lunas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTestTransaksi('Pending');

        $response = $this->actingAs($admin)
            ->put(route('admin.transaksi.update_status', $transaksi->id_transaksi), [
                'status_pembayaran' => 'Lunas',
            ]);

        $response->assertSessionHas('error');
        
        // Pastikan status di database tetap Pending
        $detail = DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)->first();
        $this->assertEquals('Pending', $detail->status_pembayaran);
    }

    /**
     * Dilarang membatalkan transaksi yang sudah Lunas.
     */
    public function test_cannot_change_status_after_lunas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTestTransaksi('Lunas');

        $response = $this->actingAs($admin)
            ->put(route('admin.transaksi.update_status', $transaksi->id_transaksi), [
                'status_pembayaran' => 'Proses',
            ]);

        $response->assertSessionHas('error');

        // Pastikan status di database tetap Lunas
        $detail = DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)->first();
        $this->assertEquals('Lunas', $detail->status_pembayaran);
    }

    /**
     * Dilarang mengembalikan status Proses ke Pending.
     */
    public function test_cannot_revert_proses_to_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTestTransaksi('Proses');

        $response = $this->actingAs($admin)
            ->put(route('admin.transaksi.update_status', $transaksi->id_transaksi), [
                'status_pembayaran' => 'Pending',
            ]);

        $response->assertSessionHas('error');

        // Pastikan status di database tetap Proses
        $detail = DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)->first();
        $this->assertEquals('Proses', $detail->status_pembayaran);
    }

    /**
     * Alur transisi status yang valid (Pending -> Proses -> Lunas) diizinkan.
     */
    public function test_valid_status_transitions_are_allowed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTestTransaksi('Pending');

        // 1. Pending -> Proses
        $responseProses = $this->actingAs($admin)
            ->put(route('admin.transaksi.update_status', $transaksi->id_transaksi), [
                'status_pembayaran' => 'Proses',
            ]);
        $responseProses->assertSessionHas('success');
        
        $detail = DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)->first();
        $this->assertEquals('Proses', $detail->status_pembayaran);

        // 2. Proses -> Lunas
        $responseLunas = $this->actingAs($admin)
            ->put(route('admin.transaksi.update_status', $transaksi->id_transaksi), [
                'status_pembayaran' => 'Lunas',
            ]);
        $responseLunas->assertSessionHas('success');

        $detail = DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)->first();
        $this->assertEquals('Lunas', $detail->status_pembayaran);
    }
}
