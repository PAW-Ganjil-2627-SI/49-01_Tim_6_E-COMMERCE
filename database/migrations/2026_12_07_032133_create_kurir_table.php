<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kurir', function (Blueprint $table) {
            $table->string('id_kurir')->primary();
            $table->string('nama_kurir');
            $table->string('no_hp', 20);
            $table->string('jasa_pengiriman');
            $table->enum('jenis_layanan', ['Reguler', 'Express'])->default('Reguler');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kurir');
    }
};
