<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('id_buku');
            $table->integer('nisn');
            $table->unsignedBigInteger('id_admin');
            $table->date('tgl_peminjaman');
            $table->date('tgl_pengembalian');
            $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
            $table->timestamps();
            $table->softDeletes();
            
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
        Schema::dropIfExists('peminjaman');
    }
};