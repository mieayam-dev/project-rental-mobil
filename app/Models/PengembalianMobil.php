<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengembalianMobil extends Model
{
    protected $table = 'pengembalian_mobil';

    protected $primaryKey = 'id_pengembalian';

    public $timestamps = false;

    protected $fillable = [
        'id_rental',
        'tanggal_kembali_aktual',
        'kondisi_mobil',
        'denda',
        'catatan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kembali_aktual' => 'date',
            'denda' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiRental::class, 'id_rental', 'id_rental');
    }

    public function displayKondisi(): string
    {
        return $this->kondisi_mobil !== '' ? $this->kondisi_mobil : '-';
    }
}
