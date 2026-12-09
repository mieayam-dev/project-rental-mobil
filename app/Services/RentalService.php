<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\PengembalianMobil;
use App\Models\TransaksiRental;
use DomainException;
use Illuminate\Support\Facades\DB;

class RentalService
{
    public function __construct(
        private readonly BuktiStorageService $buktiStorage
    ) {
    }
    public function ajukanSewaPelanggan(Pelanggan $pelanggan, array $data): TransaksiRental
    {
        return DB::transaction(function () use ($pelanggan, $data): TransaksiRental {
            $mobil = Mobil::query()
                ->whereKey($data['id_mobil'])
                ->lockForUpdate()
                ->first();

            if (! $mobil || ! $mobil->isTersedia()) {
                throw new DomainException('Mobil sudah disewa atau tidak tersedia.');
            }

            $sudahMengajukan = TransaksiRental::query()
                ->where('id_mobil', $mobil->id_mobil)
                ->where('id_pelanggan', $pelanggan->id_pelanggan)
                ->where('status', 'Menunggu Konfirmasi')
                ->exists();

            if ($sudahMengajukan) {
                throw new DomainException('Anda sudah memiliki pengajuan sewa yang menunggu konfirmasi untuk mobil ini. Cek halaman Riwayat.');
            }

            $lama = max(1, (int) $data['lama_rental']);
            $total = (float) $mobil->harga_sewa * $lama;
            $kode = $this->generateKodeRental();

            return TransaksiRental::create([
                'kode_rental' => $kode,
                'id_mobil' => $mobil->id_mobil,
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'tanggal_rental' => $data['tanggal_rental'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'lama_rental' => $lama,
                'total_harga' => $total,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_pembayaran' => $data['bukti_pembayaran'] ?? null,
                'layanan_pengambilan' => $data['layanan_pengambilan'],
                'catatan_pelanggan' => trim((string) ($data['catatan_pelanggan'] ?? '')),
                'status' => 'Menunggu Konfirmasi',
            ]);
        });
    }

    public function konfirmasiTransaksi(TransaksiRental $transaksi, string $aksi): void
    {
        DB::transaction(function () use ($transaksi, $aksi): void {
            $locked = TransaksiRental::query()
                ->whereKey($transaksi->id_rental)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'Menunggu Konfirmasi') {
                throw new DomainException("Transaksi ini sudah diproses sebelumnya (status: {$locked->status}).");
            }

            if ($aksi === 'setujui') {
                $mobil = Mobil::query()
                    ->whereKey($locked->id_mobil)
                    ->lockForUpdate()
                    ->first();

                if (! $mobil) {
                    throw new DomainException('Data mobil tidak ditemukan.');
                }

                if (! $mobil->isTersedia()) {
                    throw new DomainException("Mobil {$mobil->nama_mobil} sedang disewa oleh transaksi lain.");
                }

                $locked->update(['status' => 'Berjalan']);
                $mobil->update(['status' => 'Disewa']);

                return;
            }

            if ($aksi === 'tolak') {
                $locked->update(['status' => 'Ditolak']);

                return;
            }

            throw new DomainException('Aksi konfirmasi tidak valid.');
        });
    }

    public function buatTransaksiAdmin(array $data): TransaksiRental
    {
        return DB::transaction(function () use ($data): TransaksiRental {
            $mobil = Mobil::query()
                ->whereKey($data['id_mobil'])
                ->lockForUpdate()
                ->first();

            if (! $mobil || ! $mobil->isTersedia()) {
                throw new DomainException('Mobil sudah disewa atau tidak tersedia.');
            }

            $lama = max(1, (int) $data['lama_rental']);
            $total = isset($data['total_harga']) && (float) $data['total_harga'] > 0
                ? (float) $data['total_harga']
                : (float) $mobil->harga_sewa * $lama;

            $transaksi = TransaksiRental::create([
                'kode_rental' => trim((string) $data['kode_rental']),
                'id_mobil' => $mobil->id_mobil,
                'id_pelanggan' => (int) $data['id_pelanggan'],
                'tanggal_rental' => $data['tanggal_rental'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'lama_rental' => $lama,
                'total_harga' => $total,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'layanan_pengambilan' => $data['layanan_pengambilan'],
                'catatan_pelanggan' => trim((string) ($data['catatan_pelanggan'] ?? '')),
                'status' => 'Berjalan',
            ]);

            $mobil->update(['status' => 'Disewa']);

            return $transaksi;
        });
    }

    public function perbaruiTransaksiAdmin(TransaksiRental $transaksi, array $data): TransaksiRental
    {
        return DB::transaction(function () use ($transaksi, $data): TransaksiRental {
            $locked = TransaksiRental::query()
                ->whereKey($transaksi->id_rental)
                ->lockForUpdate()
                ->firstOrFail();

            $idMobilLama = (int) $locked->id_mobil;
            $idMobilBaru = (int) $data['id_mobil'];
            $statusLama = $locked->status;
            $statusBaru = $data['status'];

            if ($idMobilLama !== $idMobilBaru) {
                if ($statusBaru === 'Berjalan') {
                    $mobilBaru = Mobil::query()
                        ->whereKey($idMobilBaru)
                        ->lockForUpdate()
                        ->first();

                    if (! $mobilBaru) {
                        throw new DomainException('Mobil baru tidak ditemukan.');
                    }

                    if (! $mobilBaru->isTersedia()) {
                        throw new DomainException('Mobil baru sedang disewa.');
                    }

                    $mobilBaru->update(['status' => 'Disewa']);
                }

                if ($statusLama === 'Berjalan') {
                    Mobil::query()->whereKey($idMobilLama)->update(['status' => 'Tersedia']);
                }
            } else {
                if ($statusBaru === 'Berjalan' && $statusLama !== 'Berjalan') {
                    $mobilCur = Mobil::query()
                        ->whereKey($idMobilBaru)
                        ->lockForUpdate()
                        ->first();

                    if (! $mobilCur || ! $mobilCur->isTersedia()) {
                        throw new DomainException('Mobil sedang disewa oleh transaksi lain.');
                    }

                    $mobilCur->update(['status' => 'Disewa']);
                } elseif ($statusBaru !== 'Berjalan' && $statusLama === 'Berjalan') {
                    Mobil::query()->whereKey($idMobilLama)->update(['status' => 'Tersedia']);
                }
            }

            $locked->update([
                'kode_rental' => trim((string) $data['kode_rental']),
                'id_mobil' => $idMobilBaru,
                'id_pelanggan' => (int) $data['id_pelanggan'],
                'tanggal_rental' => $data['tanggal_rental'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'lama_rental' => max(1, (int) $data['lama_rental']),
                'total_harga' => (float) $data['total_harga'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'layanan_pengambilan' => $data['layanan_pengambilan'],
                'catatan_pelanggan' => trim((string) ($data['catatan_pelanggan'] ?? '')),
                'status' => $statusBaru,
            ]);

            return $locked->fresh();
        });
    }

    public function hapusTransaksiAdmin(TransaksiRental $transaksi): void
    {
        DB::transaction(function () use ($transaksi): void {
            $locked = TransaksiRental::query()
                ->whereKey($transaksi->id_rental)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->pengembalian()->exists()) {
                throw new DomainException('Transaksi tidak dapat dihapus karena sudah memiliki catatan pengembalian. Hapus catatan pengembalian terlebih dahulu.');
            }

            $idMobil = (int) $locked->id_mobil;
            $wasBerjalan = $locked->status === 'Berjalan';
            $buktiPath = $locked->bukti_pembayaran;

            $locked->delete();

            if ($wasBerjalan) {
                Mobil::query()->whereKey($idMobil)->update(['status' => 'Tersedia']);
            }

            if (! empty($buktiPath)) {
                $this->buktiStorage->delete($buktiPath);
            }
        });
    }

    public function catatPengembalian(array $data): PengembalianMobil
    {
        return DB::transaction(function () use ($data): PengembalianMobil {
            $rental = TransaksiRental::query()
                ->whereKey($data['id_rental'])
                ->lockForUpdate()
                ->first();

            if (! $rental || $rental->status !== 'Berjalan') {
                throw new DomainException('Transaksi tidak ditemukan atau sudah selesai.');
            }

            if (PengembalianMobil::query()->where('id_rental', $rental->id_rental)->exists()) {
                throw new DomainException('Pengembalian untuk transaksi ini sudah tercatat.');
            }

            $pengembalian = PengembalianMobil::create([
                'id_rental' => $rental->id_rental,
                'tanggal_kembali_aktual' => $data['tanggal_kembali_aktual'],
                'kondisi_mobil' => $data['kondisi_mobil'],
                'denda' => (float) $data['denda'],
                'catatan' => trim((string) ($data['catatan'] ?? '')),
            ]);

            $rental->update(['status' => 'Selesai']);
            Mobil::query()->whereKey($rental->id_mobil)->update(['status' => 'Tersedia']);

            return $pengembalian;
        });
    }

    private function generateKodeRental(): string
    {
        do {
            $kode = 'RNT' . now()->format('ymdHis') . random_int(1000, 9999);
        } while (TransaksiRental::query()->where('kode_rental', $kode)->exists());

        return $kode;
    }
}
