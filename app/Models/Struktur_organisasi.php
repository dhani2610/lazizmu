<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Struktur_organisasi extends Model
{
    protected $table = 'struktur_organisai';
    protected $fillable = ['images_id'];
    public function image()
    {
        return $this->belongsTo(Image::class, 'images_id');
    }
}
