<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori_donasi extends Model
{
    protected $fillable = [
        'nama',
    ];
    protected $table = 'kategori_donasi';
    public function donasi()
    {
        return $this->hasMany(Donasi::class, 'kategori_donasi_id');
    }
}
