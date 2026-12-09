<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pelanggan') && ! $this->hasIndex('pelanggan', 'uk_pelanggan_telepon')) {
            $hasDuplicatePhones = DB::table('pelanggan')
                ->select('no_telepon')
                ->groupBy('no_telepon')
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if (! $hasDuplicatePhones) {
                Schema::table('pelanggan', function (Blueprint $table) {
                    $table->unique('no_telepon', 'uk_pelanggan_telepon');
                });
            }
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS uk_users_username_ci ON users (LOWER(username))');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS uk_mobil_kode_ci ON mobil (LOWER(kode_mobil))');
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS uk_mobil_plat_ci ON mobil (LOWER(REGEXP_REPLACE(no_plat, '\\s+', '', 'g')))");
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS uk_pelanggan_kode_ci ON pelanggan (LOWER(kode_pelanggan))');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS uk_pelanggan_ktp_ci ON pelanggan (LOWER(no_ktp))');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS uk_transaksi_kode_ci ON transaksi_rental (LOWER(kode_rental))');
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS uk_transaksi_mobil_berjalan ON transaksi_rental (id_mobil) WHERE status = 'Berjalan'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS uk_transaksi_mobil_berjalan');
            DB::statement('DROP INDEX IF EXISTS uk_transaksi_kode_ci');
            DB::statement('DROP INDEX IF EXISTS uk_pelanggan_ktp_ci');
            DB::statement('DROP INDEX IF EXISTS uk_pelanggan_kode_ci');
            DB::statement('DROP INDEX IF EXISTS uk_mobil_plat_ci');
            DB::statement('DROP INDEX IF EXISTS uk_mobil_kode_ci');
            DB::statement('DROP INDEX IF EXISTS uk_users_username_ci');
        }

        if (Schema::hasTable('pelanggan') && $this->hasIndex('pelanggan', 'uk_pelanggan_telepon')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->dropUnique('uk_pelanggan_telepon');
            });
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            return DB::table('pg_indexes')
                ->where('schemaname', 'public')
                ->where('tablename', $table)
                ->where('indexname', $indexName)
                ->exists();
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);

            return count($rows) > 0;
        }

        if ($driver === 'sqlite') {
            $rows = DB::select("PRAGMA index_list('{$table}')");
            foreach ($rows as $row) {
                if (($row->name ?? '') === $indexName) {
                    return true;
                }
            }
        }

        return false;
    }
};
