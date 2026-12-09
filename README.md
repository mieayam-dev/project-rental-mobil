# Aplikasi Pengelolaan Stok Mobil pada Sistem Rental Berbasis Web

Aplikasi berbasis web untuk pengelolaan data dan stok mobil pada usaha rental kendaraan, mulai dari pendataan armada, pemesanan kendaraan oleh pelanggan, verifikasi bukti pembayaran, hingga pencatatan pengembalian unit secara terstruktur.

Repositori ini merupakan implementasi aplikasi web yang terhubung dengan dokumen perancangan sistem pada repositori:
- **Dokumentasi Perancangan (RPL):** [Perancangan-Aplikasi-Pengelolaan-Stok-Mobil-pada-Sistem-Rental-Berbasis-Web](https://github.com/mieayam-dev/Perancangan-Aplikasi-Pengelolaan-Stok-Mobil-pada-Sistem-Rental-Berbasis-Web)

## Akses Aplikasi Online

- **Portal Pelanggan:** https://project-rental-mobil-web.vercel.app
- **Panel Admin:** https://project-rental-mobil-web.vercel.app/admin/login

## Anggota Kelompok — Kelompok 1 RPL

1. **STEVEN JOHANES TAMPUBOLON** (`202343501207`)
2. **ALDI PRASETYO** (`202343501257`)
3. **ARDEAN HANU ARFARI GANDADIKUSUMAH** (`202343501277`)

## Fitur Utama

### Portal Pelanggan
- **Beranda (`/`):** Tampilan utama armada unggulan, form pemesanan cepat (*quick booking*) dengan pratinjau mobil, katalog armada tersedia dengan filter kategori kendaraan, serta profil layanan.
- **Daftar Mobil (`/mobil`):** Pencarian armada berdasarkan nama mobil, kode unit, nomor plat, atau jenis kendaraan, lengkap dengan filter kategori.
- **Autentikasi Pelanggan (`/masuk`, `/daftar`):** Registrasi akun pelanggan baru dan login menggunakan kode pelanggan serta nomor KTP.
- **Pengajuan Sewa (`/sewa/{mobil}`):** Perhitungan otomatis lama sewa dan total biaya, pilihan metode pembayaran (Transfer Bank BCA, Mandiri, BRI, E-Wallet DANA/OVO/GoPay, QRIS, dan COD/Tunai), unggah screenshot bukti pembayaran, serta pilihan pengambilan unit.
- **Konfirmasi WhatsApp (`/konfirmasi-wa/{kode}`):** Ringkasan pesanan, pratinjau bukti pembayaran, dan pengalihan otomatis ke pesan konfirmasi WhatsApp admin.
- **Riwayat Rental (`/riwayat`):** Pemantauan status pesanan pelanggan (*Menunggu Konfirmasi*, *Berjalan*, *Selesai*, atau *Ditolak*).

### Panel Admin (`/admin`)
- **Dashboard (`/admin/dashboard`):** Ringkasan total armada, stok unit tersedia, unit sedang disewa, pesanan menunggu konfirmasi, serta peringatan transaksi yang melewati jadwal pengembalian.
- **Data Mobil (`/admin/mobil`):** Pengelolaan data dan stok mobil (tambah, ubah, hapus, dan pemantauan status ketersediaan) dengan proteksi hapus bila unit terkait transaksi.
- **Data Pelanggan (`/admin/pelanggan`):** Pengelolaan data penyewa lengkap dengan pencarian dan validasi relasi transaksi.
- **Transaksi Rental (`/admin/transaksi`):** Filter transaksi berdasarkan status, pratinjau screenshot bukti pembayaran, persetujuan (*Setujui* / *Tolak*) yang memperbarui status stok mobil secara atomik, pemantauan keterlambatan realtime, serta CRUD transaksi.
- **Pengembalian Mobil (`/admin/pengembalian`):** Pencatatan pengembalian unit berjalan, perhitungan estimasi denda keterlambatan otomatis, dan pembaruan status armada kembali menjadi *Tersedia*.
- **Riwayat Rental (`/admin/riwayat`):** Arsip dan pencarian seluruh riwayat transaksi beserta bukti pembayaran.

## Cara Menjalankan Secara Lokal

1. Pastikan PHP (`>= 8.2`), Composer, dan database MySQL (XAMPP) sudah aktif.
2. Salin berkas contoh konfigurasi lingkungan:
   ```powershell
   copy .env.example .env
   ```
   Sesuaikan pengaturan database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada berkas `.env`.
3. Pasang dependensi, buat kunci aplikasi, lalu jalankan migrasi dan data awal:
   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Jalankan server lokal:
   ```powershell
   php artisan serve
   ```
5. Buka di browser:
   - Portal Pelanggan: `http://127.0.0.1:8000`
   - Panel Admin: `http://127.0.0.1:8000/admin/login`

## Pengujian Otomatis

```powershell
php artisan test
```

## Keamanan Repositori

Berkas dan folder sensitif maupun artefak runtime lokal dikecualikan melalui `.gitignore` agar tidak ikut terunggah ke GitHub, antara lain:
- Seluruh berkas lingkungan (`.env`, `.env.local`, `.env.production`)
- Konfigurasi deployment lokal (`.vercel/`)
- Dependensi pihak ketiga (`vendor/`, `node_modules/`)
- Berkas unggahan pengguna lokal (`public/uploads/`)
- Log, sesi, cache lokal, dan berkas database lokal (`storage/logs/`, `*.sql`, `*.sqlite`, `*.key`)
