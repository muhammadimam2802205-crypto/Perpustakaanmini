<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'cover', 'id_buku', 'kategori', 'judul', 'pengarang', 
        'penerbit', 'tahun_terbit', 'jumlah_halaman', 'buku_deskripsi'
    ];
    
    public function kategoriBuku()
    {
        return $this->belongsTo(KategoriBuku::class, 'kategori', 'kategori');
    }
    
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_buku', 'id_buku');
    }
    
    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'id_buku', 'id_buku');
    }
}