<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'member';
    protected $primaryKey = 'nisn';
    public $incrementing = false;
    protected $keyType = 'integer';
    
    protected $fillable = [
        'nisn', 'kode_member', 'nama', 'password', 
        'jenis_kelamin', 'kelas', 'jurusan', 'no_tlp', 'tgl_pendaftaran'
    ];
    
    protected $hidden = ['password'];
    
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'nisn', 'nisn');
    }
    
    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'nisn', 'nisn');
    }
}