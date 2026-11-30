<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('nama', 100);
                $table->string('email', 100);
                $table->string('no_hp', 20);
            });
        }
    }

    public function down(): void
    {
        // Tabel pelanggan tidak dihapus.
    }
};
