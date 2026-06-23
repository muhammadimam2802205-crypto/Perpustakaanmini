<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            // Tambahkan kolom stok
            if (!Schema::hasColumn('buku', 'stok')) {
                $table->integer('stok')->default(0)->after('judul');
            }
            
            // Tambahkan kolom status
            if (!Schema::hasColumn('buku', 'status')) {
                $table->enum('status', ['Tersedia', 'Sedang Dipinjam'])->default('Tersedia')->after('stok');
            }
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('stok');
            $table->dropColumn('status');
        });
    }
};