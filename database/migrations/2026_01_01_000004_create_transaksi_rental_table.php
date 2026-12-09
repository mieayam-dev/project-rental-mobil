<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('transaksi_rental')) {
            Schema::create('transaksi_rental', function (Blueprint $table) {
                $table->increments('id_rental');
                $table->string('kode_rental', 30)->unique('uk_transaksi_kode');
                $table->unsignedInteger('id_mobil')->index('idx_transaksi_mobil');
                $table->unsignedInteger('id_pelanggan')->index('idx_transaksi_pelanggan');
                $table->date('tanggal_rental');
                $table->date('tanggal_kembali');
                $table->unsignedInteger('lama_rental')->default(1);
                $table->decimal('total_harga', 14, 2)->default(0.00);
                $table->string('metode_pembayaran', 60)->default('Transfer Bank BCA');
                $table->string('layanan_pengambilan', 50)->default('Ambil di Showroom');
                $table->text('catatan_pelanggan')->nullable();
                $table->enum('status', ['Menunggu Konfirmasi', 'Berjalan', 'Selesai', 'Ditolak'])
                    ->default('Menunggu Konfirmasi');

                $table->foreign('id_mobil', 'fk_rental_mobil')
                    ->references('id_mobil')
                    ->on('mobil')
                    ->cascadeOnUpdate();

                $table->foreign('id_pelanggan', 'fk_rental_pelanggan')
                    ->references('id_pelanggan')
                    ->on('pelanggan')
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_rental');
    }
};
