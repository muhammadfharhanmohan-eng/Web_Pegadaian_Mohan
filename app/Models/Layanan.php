<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'kategori_barang',
        'bunga_persen',
        'tenor_hari',
        'ltv_persen',
        'deskripsi',
    ];

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'layanan_id');
    }
}
