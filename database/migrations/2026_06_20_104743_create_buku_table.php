// database/migrations/2024_01_01_000003_create_buku_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->string('cover')->nullable();
            $table->string('id_buku')->primary();
            $table->string('kategori');
            $table->string('judul');
            $table->string('pengarang');
            $table->string('penerbit');
            $table->date('tahun_terbit');
            $table->integer('jumlah_halaman');
            $table->text('buku_deskripsi');
            $table->timestamps();
            
            $table->foreign('kategori')->references('kategori')->on('kategori_buku')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};