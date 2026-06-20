<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id_peminjaman', 'id_buku', 'nisn', 'id_admin', 
        'buku_kembali', 'keterlambatan', 'denda'
    ];
    
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id');
    }
    
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
    
    public function member()
    {
        return $this->belongsTo(Member::class, 'nisn', 'nisn');
    }
    
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id');
    }
}