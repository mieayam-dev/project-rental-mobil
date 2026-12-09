<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->increments('id_user');
                $table->string('username', 50)->unique('uk_users_username');
                $table->string('password', 255);
                $table->string('nama_lengkap', 100);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
