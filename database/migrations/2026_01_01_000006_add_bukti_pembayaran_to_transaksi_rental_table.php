<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transaksi_rental') && ! Schema::hasColumn('transaksi_rental', 'bukti_pembayaran')) {
            Schema::table('transaksi_rental', function (Blueprint $table) {
                $table->string('bukti_pembayaran', 500)->nullable()->after('metode_pembayaran');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transaksi_rental') && Schema::hasColumn('transaksi_rental', 'bukti_pembayaran')) {
            Schema::table('transaksi_rental', function (Blueprint $table) {
                $table->dropColumn('bukti_pembayaran');
            });
        }
    }
};
