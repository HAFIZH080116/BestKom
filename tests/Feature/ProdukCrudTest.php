<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProdukCrudTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Admin dapat membuat produk baru.
     */
    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $productData = [
            'nama_produk' => 'Test Laptop gaming super',
            'harga_satuan' => 12500000.00,
            'stock' => 15,
            'deskripsi' => 'Spesifikasi Core i7, RAM 16GB, SSD 512GB',
        ];

        $response = $this->actingAs($admin)
            ->post(route('admin.produk.store'), $productData);

        $response->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Test Laptop gaming super',
            'harga_satuan' => 12500000.00,
            'stock' => 15,
        ]);
    }

    /**
     * Admin dapat memperbarui rincian produk.
     */
    public function test_admin_can_update_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $produk = Produk::factory()->create();

        $updatedData = [
            'nama_produk' => 'Test Laptop gaming update',
            'harga_satuan' => 14000000.00,
            'stock' => 10,
            'deskripsi' => 'Spesifikasi terupdate',
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.produk.update', $produk->id_produk), $updatedData);

        $response->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseHas('produk', [
            'id_produk' => $produk->id_produk,
            'nama_produk' => 'Test Laptop gaming update',
            'harga_satuan' => 14000000.00,
            'stock' => 10,
        ]);
    }

    /**
     * Admin dapat menghapus produk.
     */
    public function test_admin_can_delete_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $produk = Produk::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.produk.destroy', $produk->id_produk));

        $response->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseMissing('produk', [
            'id_produk' => $produk->id_produk,
        ]);
    }

    /**
     * Pelanggan biasa (role user) tidak diizinkan memanipulasi produk.
     */
    public function test_regular_user_cannot_manipulate_product(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $produk = Produk::factory()->create();

        // Create
        $responseCreate = $this->actingAs($user)
            ->post(route('admin.produk.store'), [
                'nama_produk' => 'Hack Product',
                'harga_satuan' => 1000,
                'stock' => 5,
            ]);
        $responseCreate->assertStatus(403);

        // Update
        $responseUpdate = $this->actingAs($user)
            ->put(route('admin.produk.update', $produk->id_produk), [
                'nama_produk' => 'Hack Product Update',
                'harga_satuan' => 2000,
                'stock' => 2,
            ]);
        $responseUpdate->assertStatus(403);

        // Delete
        $responseDelete = $this->actingAs($user)
            ->delete(route('admin.produk.destroy', $produk->id_produk));
        $responseDelete->assertStatus(403);
    }
}
