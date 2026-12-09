<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pelanggan extends Authenticatable
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'id_pelanggan';

    public $timestamps = false;

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'no_telepon',
        'alamat',
        'no_ktp',
    ];

    public function getRememberTokenName(): string
    {
        return '';
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiRental::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function scopeCari(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return $query->where(function (Builder $q) use ($term, $operator) {
            $q->where('kode_pelanggan', $operator, "%{$term}%")
                ->orWhere('nama_pelanggan', $operator, "%{$term}%")
                ->orWhere('no_telepon', $operator, "%{$term}%")
                ->orWhere('no_ktp', $operator, "%{$term}%");
        });
    }

    public function waNumber(): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->no_telepon) ?? '';
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}
