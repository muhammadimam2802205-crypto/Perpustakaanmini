// database/migrations/2024_01_01_000004_create_member_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member', function (Blueprint $table) {
            $table->integer('nisn')->primary();
            $table->string('kode_member')->unique();
            $table->string('nama');
            $table->string('password');
            $table->string('jenis_kelamin', 20);
            $table->string('kelas', 5);
            $table->string('jurusan', 50);
            $table->string('no_tlp', 15);
            $table->date('tgl_pendaftaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member');
    }
};