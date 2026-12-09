<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class TransaksiRental extends Model
{
    protected $table = 'transaksi_rental';

    protected $primaryKey = 'id_rental';

    public $timestamps = false;

    protected $fillable = [
        'kode_rental',
        'id_mobil',
        'id_pelanggan',
        'tanggal_rental',
        'tanggal_kembali',
        'lama_rental',
        'total_harga',
        'metode_pembayaran',
        'bukti_pembayaran',
        'layanan_pengambilan',
        'catatan_pelanggan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rental' => 'date',
            'tanggal_kembali' => 'date',
            'lama_rental' => 'integer',
            'total_harga' => 'decimal:2',
        ];
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'id_mobil', 'id_mobil');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(PengembalianMobil::class, 'id_rental', 'id_rental');
    }

    public function pelangganBadgeClass(): string
    {
        return match ($this->status) {
            'Menunggu Konfirmasi' => 'badge-pending',
            'Berjalan' => 'badge-warn',
            'Ditolak' => 'badge-err',
            default => 'badge-ok',
        };
    }

    public function adminStatusClass(): string
    {
        return match ($this->status) {
            'Menunggu Konfirmasi' => 'status-menunggu',
            'Berjalan' => 'status-berjalan',
            'Ditolak' => 'status-ditolak',
            default => 'status-selesai',
        };
    }

    public function hariTerlambat(?Carbon $referensi = null): int
    {
        if (! $this->tanggal_kembali) {
            return 0;
        }

        $ref = ($referensi ?? now())->copy()->startOfDay();
        $batas = $this->tanggal_kembali->copy()->startOfDay();

        if ($ref->lte($batas)) {
            return 0;
        }

        return (int) $batas->diffInDays($ref);
    }

    public function isTerlambat(?Carbon $referensi = null): bool
    {
        return $this->status === 'Berjalan' && $this->hariTerlambat($referensi) > 0;
    }

    public function isPendingKadaluarsa(?Carbon $referensi = null): bool
    {
        if ($this->status !== 'Menunggu Konfirmasi' || ! $this->tanggal_rental) {
            return false;
        }

        $ref = ($referensi ?? now())->copy()->startOfDay();

        return $ref->gt($this->tanggal_rental->copy()->startOfDay());
    }

    public function estimasiDendaKeterlambatan(?Carbon $referensi = null): float
    {
        $hari = $this->hariTerlambat($referensi);
        if ($hari <= 0) {
            return 0.0;
        }

        return (float) ($this->mobil?->harga_sewa ?? 0) * $hari;
    }

    public function paymentInfo(): ?array
    {
        $methods = config('rental.metode_pembayaran', []);

        return $methods[$this->metode_pembayaran] ?? null;
    }

    public function hasBuktiPembayaran(): bool
    {
        return ! empty($this->bukti_pembayaran);
    }

    public function buktiPembayaranUrl(): ?string
    {
        if (! $this->hasBuktiPembayaran()) {
            return null;
        }

        $path = trim((string) $this->bukti_pembayaran);
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('uploads/' . ltrim($path, '/'));
    }

    public function whatsappBookingUrl(): string
    {
        $businessName = config('rental.business_name', 'Rental Mobil');
        $adminWa = config('rental.admin_wa', '6281218003620');

        $namaMobil = $this->mobil?->nama_mobil ?? '-';
        $noPlat = $this->mobil?->no_plat ?? '-';
        $namaPelanggan = $this->pelanggan?->nama_pelanggan ?? '-';
        $noTelp = $this->pelanggan?->no_telepon ?? '-';
        $tglRental = $this->tanggal_rental ? $this->tanggal_rental->format('d-m-Y') : '-';
        $tglKembali = $this->tanggal_kembali ? $this->tanggal_kembali->format('d-m-Y') : '-';
        $total = number_format((float) $this->total_harga, 0, ',', '.');
        $metode = $this->metode_pembayaran ?: 'Transfer Bank BCA';
        $layanan = $this->layanan_pengambilan ?: 'Ambil di Showroom';
        $catatan = trim((string) $this->catatan_pelanggan);

        $lines = [
            "Halo Admin {$businessName},",
            'Saya ingin mengonfirmasi pengajuan sewa mobil berikut:',
            '',
            '*Kode Booking:* ' . $this->kode_rental,
            '*Nama Penyewa:* ' . $namaPelanggan . ($noTelp !== '-' ? " ({$noTelp})" : ''),
            "*Unit Mobil:* {$namaMobil} ({$noPlat})",
            "*Jadwal Sewa:* {$tglRental} s/d {$tglKembali} ({$this->lama_rental} hari)",
            "*Total Pembayaran:* Rp {$total}",
            "*Metode Pembayaran:* {$metode}",
            "*Pengambilan Unit:* {$layanan}",
        ];

        if ($this->hasBuktiPembayaran()) {
            $lines[] = '*Bukti Pembayaran:* Sudah diunggah di sistem';
        }

        if ($catatan !== '') {
            $lines[] = '*Catatan:* ' . $catatan;
        }

        $lines[] = '';
        $lines[] = $this->hasBuktiPembayaran()
            ? 'Mohon dicek bukti pembayarannya di panel admin dan disetujui ya Admin. Terima kasih!'
            : 'Mohon dicek dan disetujui ya Admin. Bukti pembayaran / konfirmasi akan saya kirimkan di chat ini. Terima kasih!';

        return 'https://wa.me/' . $adminWa . '?text=' . rawurlencode(implode("\n", $lines));
    }
}
