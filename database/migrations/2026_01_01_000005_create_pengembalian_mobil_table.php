<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengembalian_mobil')) {
            Schema::create('pengembalian_mobil', function (Blueprint $table) {
                $table->increments('id_pengembalian');
                $table->unsignedInteger('id_rental')->unique('uk_pengembalian_rental');
                $table->date('tanggal_kembali_aktual');
                $table->enum('kondisi_mobil', ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Perlu Perawatan', 'Rusak'])
                    ->default('Baik');
                $table->decimal('denda', 12, 2)->default(0.00);
                $table->text('catatan')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('id_rental', 'fk_pengembalian_mobil_rental')
                    ->references('id_rental')
                    ->on('transaksi_rental')
                    ->cascadeOnUpdate();
            });
        } elseif (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE pengembalian_mobil
                MODIFY kondisi_mobil ENUM('Baik', 'Rusak Ringan', 'Rusak Berat', 'Perlu Perawatan', 'Rusak')
                NOT NULL DEFAULT 'Baik'
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian_mobil');
    }
};
