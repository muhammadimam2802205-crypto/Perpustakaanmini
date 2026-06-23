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
            $table->enum('keterlambatan', ['YA', 'TIDAK'])->default('TIDAK');
            $table->integer('denda')->default(0);
            $table->enum('status_denda', ['Lunas', 'Belum Lunas'])->default('Lunas');
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('id_peminjaman')
                  ->references('id')
                  ->on('peminjaman')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
                  
            $table->foreign('id_buku')
                  ->references('id_buku')
                  ->on('buku')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
                  
            $table->foreign('nisn')
                  ->references('nisn')
                  ->on('member')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
                  
            $table->foreign('id_admin')
                  ->references('id')
                  ->on('admin')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};