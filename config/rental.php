<?php

return [
    'business_name' => env('RENTAL_BUSINESS_NAME', 'Rental Mobil'),
    'admin_wa' => env('RENTAL_ADMIN_WA', '6281218003620'),
    'admin_wa_display' => env('RENTAL_ADMIN_WA_DISPLAY', '0812-1800-3620'),

    'jenis_mobil' => [
        'MPV',
        'SUV',
        'Hatchback',
        'City Car',
        'Sedan',
        'Luxury',
        'Pickup',
    ],

    'kategori_katalog' => [
        '',
        'MPV',
        'SUV',
        'Hatchback',
        'Sedan',
        'Luxury',
        'City Car',
    ],

    'status_transaksi' => [
        'Menunggu Konfirmasi',
        'Berjalan',
        'Selesai',
        'Ditolak',
    ],

    'kondisi_mobil' => [
        'Baik',
        'Perlu Perawatan',
        'Rusak',
    ],

    'layanan_pengambilan' => [
        'Ambil di Showroom',
        'Antar ke Alamat',
    ],

    'metode_pembayaran' => [
        'Transfer Bank BCA' => [
            'code' => 'bca',
            'label' => 'Transfer Bank BCA',
            'short_label' => 'Bank BCA',
            'short_sub' => 'Transfer Bank',
            'kategori' => 'Transfer Bank',
            'tujuan' => '1234-5678-90',
            'atas_nama' => 'Rental Mobil Indonesia',
            'instruksi' => 'Transfer sesuai total pembayaran ke rekening BCA di atas, lalu unggah bukti transfer dan konfirmasi lewat WhatsApp admin.',
        ],
        'Transfer Bank Mandiri' => [
            'code' => 'mandiri',
            'label' => 'Transfer Bank Mandiri',
            'short_label' => 'Bank Mandiri',
            'short_sub' => 'Transfer Bank',
            'kategori' => 'Transfer Bank',
            'tujuan' => '1300-0123-4567-8',
            'atas_nama' => 'Rental Mobil Indonesia',
            'instruksi' => 'Transfer sesuai total pembayaran ke rekening Mandiri di atas, lalu unggah bukti transfer dan konfirmasi lewat WhatsApp admin.',
        ],
        'Transfer Bank BRI' => [
            'code' => 'bri',
            'label' => 'Transfer Bank BRI',
            'short_label' => 'Bank BRI',
            'short_sub' => 'Transfer Bank',
            'kategori' => 'Transfer Bank',
            'tujuan' => '0123-01-004567-50-1',
            'atas_nama' => 'Rental Mobil Indonesia',
            'instruksi' => 'Transfer sesuai total pembayaran ke rekening BRI di atas, lalu unggah bukti transfer dan konfirmasi lewat WhatsApp admin.',
        ],
        'E-Wallet (DANA / OVO / GoPay)' => [
            'code' => 'ewallet',
            'label' => 'E-Wallet (DANA / OVO / GoPay)',
            'short_label' => 'E-Wallet',
            'short_sub' => 'DANA / OVO / GoPay',
            'kategori' => 'E-Wallet',
            'tujuan' => '0812-3456-7890',
            'atas_nama' => 'Rental Mobil Indonesia',
            'instruksi' => 'Kirim pembayaran ke nomor E-Wallet di atas, lalu unggah screenshot bukti transaksi dan konfirmasi via WhatsApp admin.',
        ],
        'QRIS' => [
            'code' => 'qris',
            'label' => 'QRIS',
            'short_label' => 'QRIS',
            'short_sub' => 'Scan QR Pembayaran',
            'kategori' => 'Scan QR',
            'tujuan' => 'Scan QRIS Sampel',
            'atas_nama' => 'Rental Mobil Indonesia',
            'instruksi' => 'Pindai kode QRIS di samping menggunakan mobile banking atau e-wallet, lalu unggah screenshot bukti bayar dan lanjutkan ke WhatsApp admin.',
        ],
        'Bayar di Tempat (COD / Tunai)' => [
            'code' => 'cod',
            'label' => 'Bayar di Tempat (COD / Tunai)',
            'short_label' => 'Bayar di Tempat',
            'short_sub' => 'COD / Tunai',
            'kategori' => 'Tunai',
            'tujuan' => 'Bayar saat serah terima unit',
            'atas_nama' => 'Showroom Rental Mobil',
            'instruksi' => 'Konfirmasikan jadwal pengambilan unit melalui WhatsApp agar admin menyetujui dan menyiapkan mobil Anda.',
        ],
    ],
];
