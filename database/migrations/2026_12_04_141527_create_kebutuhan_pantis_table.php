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
        Schema::create('kebutuhan_pantis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kebutuhan', 100);
            $table->string('kategori', 50);
            $table->unsignedInteger('jumlah_dibutuhkan');
            $table->string('satuan', 30);
            $table->string('status', 30)->default('belum_terpenuhi');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kebutuhan_pantis');
    }
};
