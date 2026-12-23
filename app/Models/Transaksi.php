<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'no_sbg',
        'pelanggan_id',
        'layanan_id',
        'nama_barang',
        'berat_gram',
        'nilai_taksiran',
        'pinjaman_pokok',
        'estimasi_sewa_modal',
        'tanggal_gadai',
        'tanggal_jatuh_tempo',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_gadai' => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
}
