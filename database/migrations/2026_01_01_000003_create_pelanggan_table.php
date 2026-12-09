<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->increments('id_pelanggan');
                $table->string('kode_pelanggan', 20)->unique('uk_pelanggan_kode');
                $table->string('nama_pelanggan', 100);
                $table->string('no_telepon', 25);
                $table->text('alamat');
                $table->string('no_ktp', 30)->unique('uk_pelanggan_ktp');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
