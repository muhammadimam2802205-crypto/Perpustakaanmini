<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peminjaman extends Model
{
    use SoftDeletes;
    
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id_buku', 
        'nisn', 
        'id_admin', 
        'tgl_peminjaman', 
        'tgl_pengembalian',
        'status'
    ];
    
    protected $casts = [
        'tgl_peminjaman' => 'date',
        'tgl_pengembalian' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    const STATUS_DIPINJAM = 'Dipinjam';
    const STATUS_DIKEMBALIKAN = 'Dikembalikan';
    
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_DIPINJAM);
    }
    
    public function scopeReturned($query)
    {
        return $query->where('status', self::STATUS_DIKEMBALIKAN);
    }
    
    public function isActive()
    {
        return $this->status === self::STATUS_DIPINJAM;
    }
    
    public function isReturned()
    {
        return $this->status === self::STATUS_DIKEMBALIKAN;
    }
    
    public function getHariKeterlambatanAttribute()
    {
        if ($this->status === self::STATUS_DIPINJAM) {
            $tenggat = \Carbon\Carbon::parse($this->tgl_pengembalian);
            $sekarang = \Carbon\Carbon::now();
            
            if ($sekarang->gt($tenggat)) {
                return $sekarang->diffInDays($tenggat);
            }
        }
        return 0;
    }
    
    public function getIsTerlambatAttribute()
    {
        if ($this->status === self::STATUS_DIPINJAM) {
            $tenggat = \Carbon\Carbon::parse($this->tgl_pengembalian);
            $sekarang = \Carbon\Carbon::now();
            
            return $sekarang->gt($tenggat);
        }
        return false;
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
    
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id');
    }
}