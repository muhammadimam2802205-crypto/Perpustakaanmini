<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id_buku', 'nisn', 'id_admin', 'tgl_peminjaman', 'tgl_pengembalian'
    ];
    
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
    
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id');
    }
}