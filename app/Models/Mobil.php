<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mobil extends Model
{
    protected $table = 'mobil';

    protected $primaryKey = 'id_mobil';

    public $timestamps = false;

    protected $fillable = [
        'kode_mobil',
        'nama_mobil',
        'no_plat',
        'jenis',
        'harga_sewa',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'decimal:2',
        ];
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiRental::class, 'id_mobil', 'id_mobil');
    }

    public function scopeTersedia(Builder $query): Builder
    {
        return $query->where('status', 'Tersedia');
    }

    public function scopeCari(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return $query->where(function (Builder $q) use ($term, $operator) {
            $q->where('kode_mobil', $operator, "%{$term}%")
                ->orWhere('nama_mobil', $operator, "%{$term}%")
                ->orWhere('no_plat', $operator, "%{$term}%")
                ->orWhere('jenis', $operator, "%{$term}%");
        });
    }

    public function isTersedia(): bool
    {
        return $this->status === 'Tersedia';
    }

    /**
     * Resolve studio or fallback car image URL matching the original asset naming convention.
     *
     * @return array{src: string, studio: bool}
     */
    public function fotoInfo(): array
    {
        $dir = public_path('assets/mobil');
        $name = strtolower((string) $this->nama_mobil);
        $normalized = preg_replace('/[^a-z0-9]+/', '', $name) ?? '';
        $words = array_filter(
            preg_split('/[^a-z0-9]+/', $name) ?: [],
            static fn (string $w): bool => strlen($w) >= 3
        );

        if (is_dir($dir)) {
            foreach (scandir($dir) ?: [] as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }
                $base = strtolower(pathinfo($file, PATHINFO_FILENAME));
                if ($base === 'hero') {
                    continue;
                }
                $baseNorm = preg_replace('/[^a-z0-9]+/', '', $base) ?? '';
                if ($baseNorm !== '' && (str_contains($normalized, $baseNorm) || in_array($base, $words, true))) {
                    $v = @filemtime($dir . DIRECTORY_SEPARATOR . $file);

                    return [
                        'src' => asset('assets/mobil/' . $file) . ($v ? '?v=' . $v : ''),
                        'studio' => true,
                    ];
                }
            }
        }

        return [
            'src' => asset('assets/mobil/hero.jpg'),
            'studio' => false,
        ];
    }
}
