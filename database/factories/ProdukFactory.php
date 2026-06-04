<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    public function definition(): array
    {
        return [
            'nama_produk' => fake()->words(3, true),
            'harga_satuan' => fake()->randomFloat(2, 50000, 15000000),
            'deskripsi' => fake()->sentence(),
            'stock' => fake()->numberBetween(1, 50),
        ];
    }
}
