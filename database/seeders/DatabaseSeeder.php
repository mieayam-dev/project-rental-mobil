<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            [
                'id_user' => 1,
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama_lengkap' => 'Administrator',
            ],
        ]);

        DB::table('mobil')->insertOrIgnore([
            ['id_mobil' => 1, 'kode_mobil' => 'MBL001', 'nama_mobil' => 'Toyota Avanza', 'no_plat' => 'B 1021 ABC', 'jenis' => 'MPV', 'harga_sewa' => 350000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 2, 'kode_mobil' => 'MBL002', 'nama_mobil' => 'Toyota Innova', 'no_plat' => 'B 1022 DEF', 'jenis' => 'MPV', 'harga_sewa' => 500000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 3, 'kode_mobil' => 'MBL003', 'nama_mobil' => 'Toyota Alphard', 'no_plat' => 'B 1023 GHI', 'jenis' => 'Luxury', 'harga_sewa' => 1500000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 4, 'kode_mobil' => 'MBL004', 'nama_mobil' => 'Honda Brio', 'no_plat' => 'B 1024 JKL', 'jenis' => 'Hatchback', 'harga_sewa' => 250000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 5, 'kode_mobil' => 'MBL005', 'nama_mobil' => 'Honda Mobilio', 'no_plat' => 'B 1025 MNO', 'jenis' => 'MPV', 'harga_sewa' => 325000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 6, 'kode_mobil' => 'MBL006', 'nama_mobil' => 'Honda HR-V', 'no_plat' => 'B 1026 PQR', 'jenis' => 'SUV', 'harga_sewa' => 450000.00, 'status' => 'Disewa'],
            ['id_mobil' => 7, 'kode_mobil' => 'MBL007', 'nama_mobil' => 'Mitsubishi Xpander', 'no_plat' => 'B 1027 STU', 'jenis' => 'MPV', 'harga_sewa' => 400000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 8, 'kode_mobil' => 'MBL008', 'nama_mobil' => 'Mitsubishi Pajero', 'no_plat' => 'B 1028 VWX', 'jenis' => 'SUV', 'harga_sewa' => 750000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 9, 'kode_mobil' => 'MBL009', 'nama_mobil' => 'Suzuki Ertiga', 'no_plat' => 'B 1029 YZA', 'jenis' => 'MPV', 'harga_sewa' => 325000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 10, 'kode_mobil' => 'MBL010', 'nama_mobil' => 'Suzuki XL7', 'no_plat' => 'B 1030 BCD', 'jenis' => 'SUV', 'harga_sewa' => 375000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 11, 'kode_mobil' => 'MBL011', 'nama_mobil' => 'Daihatsu Xenia', 'no_plat' => 'B 1031 EFG', 'jenis' => 'MPV', 'harga_sewa' => 300000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 12, 'kode_mobil' => 'MBL012', 'nama_mobil' => 'Daihatsu Terios', 'no_plat' => 'B 1032 HIJ', 'jenis' => 'SUV', 'harga_sewa' => 350000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 13, 'kode_mobil' => 'MBL013', 'nama_mobil' => 'Toyota Fortuner', 'no_plat' => 'B 1033 KLM', 'jenis' => 'SUV', 'harga_sewa' => 700000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 14, 'kode_mobil' => 'MBL014', 'nama_mobil' => 'Toyota Calya', 'no_plat' => 'B 1034 NOP', 'jenis' => 'MPV', 'harga_sewa' => 250000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 15, 'kode_mobil' => 'MBL015', 'nama_mobil' => 'Honda Jazz', 'no_plat' => 'B 1035 QRS', 'jenis' => 'Hatchback', 'harga_sewa' => 300000.00, 'status' => 'Tersedia'],
            ['id_mobil' => 16, 'kode_mobil' => 'MBL016', 'nama_mobil' => 'Nissan Skyline GTR', 'no_plat' => 'B 4    TAK', 'jenis' => 'Sedan', 'harga_sewa' => 3500000.00, 'status' => 'Tersedia'],
        ]);

        DB::table('pelanggan')->insertOrIgnore([
            ['id_pelanggan' => 3, 'kode_pelanggan' => 'PL003', 'nama_pelanggan' => 'Airlangga Risqi', 'no_telepon' => '081200000001', 'alamat' => 'Jakarta Selatan', 'no_ktp' => '3171000000000001'],
            ['id_pelanggan' => 4, 'kode_pelanggan' => 'PL004', 'nama_pelanggan' => 'Deen Pratama', 'no_telepon' => '081200000002', 'alamat' => 'Jakarta Timur', 'no_ktp' => '3171000000000002'],
            ['id_pelanggan' => 5, 'kode_pelanggan' => 'PLG002', 'nama_pelanggan' => 'Aldi Prasetyo', 'no_telepon' => '081200000003', 'alamat' => 'Depok, Jawa Barat', 'no_ktp' => '3171000000000003'],
            ['id_pelanggan' => 6, 'kode_pelanggan' => 'PLG003', 'nama_pelanggan' => 'Aldi Dean Steven', 'no_telepon' => '081200000004', 'alamat' => 'Jakarta Pusat', 'no_ktp' => '3171000000000004'],
        ]);

        DB::table('transaksi_rental')->insertOrIgnore([
            [
                'id_rental' => 15,
                'kode_rental' => 'RNT20261019075355903',
                'id_mobil' => 15,
                'id_pelanggan' => 3,
                'tanggal_rental' => '2026-10-19',
                'tanggal_kembali' => '2026-10-20',
                'lama_rental' => 1,
                'total_harga' => 300000.00,
                'metode_pembayaran' => 'Transfer Bank BCA',
                'layanan_pengambilan' => 'Ambil di Showroom',
                'catatan_pelanggan' => null,
                'status' => 'Selesai',
            ],
            [
                'id_rental' => 16,
                'kode_rental' => 'RNT26102007244741',
                'id_mobil' => 15,
                'id_pelanggan' => 4,
                'tanggal_rental' => '2026-10-20',
                'tanggal_kembali' => '2026-10-21',
                'lama_rental' => 1,
                'total_harga' => 300000.00,
                'metode_pembayaran' => 'Transfer Bank BCA',
                'layanan_pengambilan' => 'Ambil di Showroom',
                'catatan_pelanggan' => null,
                'status' => 'Selesai',
            ],
            [
                'id_rental' => 17,
                'kode_rental' => 'RNT26120208043048',
                'id_mobil' => 6,
                'id_pelanggan' => 6,
                'tanggal_rental' => '2026-12-02',
                'tanggal_kembali' => '2026-12-03',
                'lama_rental' => 40,
                'total_harga' => 18000000.00,
                'metode_pembayaran' => 'Transfer Bank BCA',
                'layanan_pengambilan' => 'Ambil di Showroom',
                'catatan_pelanggan' => null,
                'status' => 'Berjalan',
            ],
            [
                'id_rental' => 18,
                'kode_rental' => 'RNT26120208172559',
                'id_mobil' => 8,
                'id_pelanggan' => 6,
                'tanggal_rental' => '2026-12-02',
                'tanggal_kembali' => '2026-12-03',
                'lama_rental' => 1,
                'total_harga' => 750000.00,
                'metode_pembayaran' => 'Transfer Bank BCA',
                'layanan_pengambilan' => 'Ambil di Showroom',
                'catatan_pelanggan' => '',
                'status' => 'Menunggu Konfirmasi',
            ],
            [
                'id_rental' => 20,
                'kode_rental' => 'RNT26120208274039',
                'id_mobil' => 16,
                'id_pelanggan' => 6,
                'tanggal_rental' => '2026-12-02',
                'tanggal_kembali' => '2026-12-03',
                'lama_rental' => 2,
                'total_harga' => 7000000.00,
                'metode_pembayaran' => 'Transfer Bank BCA',
                'layanan_pengambilan' => 'Ambil di Showroom',
                'catatan_pelanggan' => '',
                'status' => 'Menunggu Konfirmasi',
            ],
        ]);

        DB::table('pengembalian_mobil')->insertOrIgnore([
            [
                'id_pengembalian' => 1,
                'id_rental' => 15,
                'tanggal_kembali_aktual' => '2026-10-20',
                'kondisi_mobil' => 'Rusak',
                'denda' => 24000000.00,
                'catatan' => 'Spakbor depan pecah',
                'created_at' => '2026-10-19 05:55:30',
            ],
        ]);

        if (DB::getDriverName() === 'pgsql') {
            $tables = [
                'users' => 'id_user',
                'mobil' => 'id_mobil',
                'pelanggan' => 'id_pelanggan',
                'transaksi_rental' => 'id_rental',
                'pengembalian_mobil' => 'id_pengembalian',
            ];

            foreach ($tables as $table => $pk) {
                DB::statement(
                    "SELECT setval(pg_get_serial_sequence('{$table}', '{$pk}'), COALESCE((SELECT MAX({$pk}) FROM {$table}), 1), true)"
                );
            }
        }
    }
}
