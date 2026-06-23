<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengembalian extends Model
{
    use SoftDeletes;
    
    protected $table = 'pengembalian';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id_peminjaman', 
        'id_buku', 
        'nisn', 
        'id_admin', 
        'buku_kembali', 
        'keterlambatan', 
        'denda',
        'status_denda'
    ];
    
    protected $casts = [
        'buku_kembali' => 'date',
        'denda' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    const STATUS_DENDA_LUNAS = 'Lunas';
    const STATUS_DENDA_BELUM_LUNAS = 'Belum Lunas';
    const KETERLAMBATAN_YA = 'YA';
    const KETERLAMBATAN_TIDAK = 'TIDAK';
    
    public function scopeDendaBelumLunas($query)
    {
        return $query->where('status_denda', self::STATUS_DENDA_BELUM_LUNAS);
    }
    
    public function scopeDendaLunas($query)
    {
        return $query->where('status_denda', self::STATUS_DENDA_LUNAS);
    }
    
    public function scopeTerlambat($query)
    {
        return $query->where('keterlambatan', self::KETERLAMBATAN_YA);
    }
    
    public function scopeTepatWaktu($query)
    {
        return $query->where('keterlambatan', self::KETERLAMBATAN_TIDAK);
    }
    
    public function isDendaLunas()
    {
        return $this->status_denda === self::STATUS_DENDA_LUNAS;
    }
    
    public function isTerlambat()
    {
        return $this->keterlambatan === self::KETERLAMBATAN_YA;
    }
    
    public function getDendaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->denda, 0, ',', '.');
    }
    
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