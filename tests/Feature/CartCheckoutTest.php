<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Pelanggan dapat menambahkan produk ke keranjang belanja (session).
     */
    public function test_user_can_add_product_to_cart(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $produk = Produk::factory()->create(['stock' => 10]);

        $response = $this->actingAs($user)
            ->post(route('user.cart.store'), [
                'id_produk' => $produk->id_produk,
                'jumlah' => 2,
            ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertEquals(2, session('cart')[$produk->id_produk]['jumlah']);
    }

    /**
     * Pelanggan dapat mengubah kuantitas produk di keranjang.
     */
    public function test_user_can_update_cart_quantity(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $produk = Produk::factory()->create(['stock' => 10]);

        // Masukkan ke session cart terlebih dahulu
        $cart = [
            $produk->id_produk => [
                'id_produk' => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga_satuan' => $produk->harga_satuan,
                'jumlah' => 2,
                'stock' => $produk->stock,
            ]
        ];
        session(['cart' => $cart]);

        $response = $this->actingAs($user)
            ->put(route('user.cart.update', $produk->id_produk), [
                'jumlah' => 5,
            ]);

        $response->assertRedirect();
        $this->assertEquals(5, session('cart')[$produk->id_produk]['jumlah']);
    }

    /**
     * Pelanggan dapat menghapus produk dari keranjang.
     */
    public function test_user_can_remove_item_from_cart(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $produk = Produk::factory()->create(['stock' => 10]);

        $cart = [
            $produk->id_produk => [
                'id_produk' => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga_satuan' => $produk->harga_satuan,
                'jumlah' => 2,
                'stock' => $produk->stock,
            ]
        ];
        session(['cart' => $cart]);

        $response = $this->actingAs($user)
            ->delete(route('user.cart.destroy', $produk->id_produk));

        $response->assertRedirect();
        $this->assertArrayNotHasKey($produk->id_produk, session('cart', []));
    }

    /**
     * Proses checkout sukses mengurangi stok dan membuat record transaksi.
     */
    public function test_checkout_decrements_stock_and_creates_records(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $produk1 = Produk::factory()->create(['stock' => 10, 'harga_satuan' => 1000]);
        $produk2 = Produk::factory()->create(['stock' => 5, 'harga_satuan' => 2000]);

        // Isi cart
        $cart = [
            $produk1->id_produk => [
                'id_produk' => $produk1->id_produk,
                'nama_produk' => $produk1->nama_produk,
                'harga_satuan' => $produk1->harga_satuan,
                'jumlah' => 3,
                'stock' => $produk1->stock,
            ],
            $produk2->id_produk => [
                'id_produk' => $produk2->id_produk,
                'nama_produk' => $produk2->nama_produk,
                'harga_satuan' => $produk2->harga_satuan,
                'jumlah' => 2,
                'stock' => $produk2->stock,
            ]
        ];
        session(['cart' => $cart]);

        $response = $this->actingAs($user)
            ->post(route('user.checkout.process'), [
                'metode_pembayaran' => 'Transfer Bank',
            ]);

        $response->assertRedirect(route('user.dashboard'));
        $response->assertSessionHas('success');

        // Pastikan keranjang kosong
        $this->assertNull(session('cart'));

        // Cek stok ter-update
        $produk1->refresh();
        $produk2->refresh();
        $this->assertEquals(7, $produk1->stock);
        $this->assertEquals(3, $produk2->stock);

        // Cek record transaksi di database
        $this->assertDatabaseHas('transaksi', [
            'id_user' => $user->id_user,
        ]);

        // Cek detail transaksi
        $this->assertDatabaseHas('detail_transaksi', [
            'id_produk' => $produk1->id_produk,
            'jumlah' => 3,
            'status_pembayaran' => 'Pending',
        ]);
    }

    /**
     * Jika stok tidak mencukupi saat checkout, transaksi dibatalkan (rollback)
     * dan tidak ada record baru yang disimpan.
     */
    public function test_checkout_fails_and_rolls_back_if_stock_insufficient(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $produk = Produk::factory()->create(['stock' => 2, 'harga_satuan' => 1000]);

        // Isi cart dengan jumlah melebihi stok yang saat ini ada
        $cart = [
            $produk->id_produk => [
                'id_produk' => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga_satuan' => $produk->harga_satuan,
                'jumlah' => 3, // Lebih banyak dari stok 2
                'stock' => 10,  // Nilai stok lama di session
            ]
        ];
        session(['cart' => $cart]);

        $response = $this->actingAs($user)
            ->post(route('user.checkout.process'), [
                'metode_pembayaran' => 'Transfer Bank',
            ]);

        $response->assertRedirect(route('user.cart.index'));
        $response->assertSessionHas('error');

        // Cek stok tidak berkurang
        $produk->refresh();
        $this->assertEquals(2, $produk->stock);

        // Pastikan tidak ada transaksi baru
        $this->assertDatabaseMissing('transaksi', [
            'id_user' => $user->id_user,
        ]);
    }
}
