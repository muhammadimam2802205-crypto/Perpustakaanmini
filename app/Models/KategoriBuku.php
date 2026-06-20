<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    protected $table = 'kategori_buku';
    protected $primaryKey = 'kategori';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['kategori'];
    
    public function buku()
    {
        return $this->hasMany(Buku::class, 'kategori', 'kategori');
    }
}