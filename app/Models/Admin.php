<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    public $incrementing = true;
    
    protected $fillable = [
        'nama_admin', 'password', 'kode_admin', 'no_tlp'
    ];
    
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_admin');
    }
    
    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'id_admin');
    }
}