<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailTransaksi extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     *
     * @var string
     */
    protected $table = 'detail_transaksi';

    /**
     * Menonaktifkan primary key auto-increment bawaan.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Primary key untuk model ini.
     * Karena detail_transaksi menggunakan composite key (id_transaksi, id_produk),
     * Eloquent tidak mendukung properti string tunggal untuk primary key.
     *
     * @var string|null
     */
    protected $primaryKey = null;

    /**
     * Menonaktifkan timestamps bawaan Laravel (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Kolom yang dapat diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_transaksi',
        'id_produk',
        'jumlah',
        'harga_satuan',
        'total_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
    ];

    /**
     * Relasi ke model Transaksi.
     * Rincian item merujuk ke transaksi induknya.
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Relasi ke model Produk.
     * Setiap baris rincian merujuk ke produk yang dibeli.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
