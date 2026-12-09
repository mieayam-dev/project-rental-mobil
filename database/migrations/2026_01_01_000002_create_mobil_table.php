<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mobil')) {
            Schema::create('mobil', function (Blueprint $table) {
                $table->increments('id_mobil');
                $table->string('kode_mobil', 20)->unique('uk_mobil_kode');
                $table->string('nama_mobil', 100);
                $table->string('no_plat', 20)->unique('uk_mobil_plat');
                $table->string('jenis', 50);
                $table->decimal('harga_sewa', 12, 2)->default(0.00);
                $table->enum('status', ['Tersedia', 'Disewa'])->default('Tersedia');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
