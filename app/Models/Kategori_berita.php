<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori_berita extends Model
{
    protected $table = 'kategori_berita';
    protected $fillable = ['nama'];
    public function berita()
    {
        return $this->hasMany(Berita::class, 'kategori_berita_id');
    }
}
