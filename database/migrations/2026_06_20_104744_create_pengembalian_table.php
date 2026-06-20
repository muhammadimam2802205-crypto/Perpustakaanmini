// database/migrations/2024_01_01_000006_create_pengembalian_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_peminjaman');
            $table->string('id_buku');
            $table->integer('nisn');
            $table->unsignedBigInteger('id_admin');
            $table->date('buku_kembali');
            $table->enum('keterlambatan', ['YA', 'TIDAK']);
            $table->integer('denda');
            $table->timestamps();
            
            $table->foreign('id_peminjaman')->references('id')->on('peminjaman')->onDelete('cascade');
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onDelete('cascade');
            $table->foreign('nisn')->references('nisn')->on('member')->onDelete('cascade');
            $table->foreign('id_admin')->references('id')->on('admin')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};