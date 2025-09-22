<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil_lembaga extends Model
{
    protected $table = 'profil_lembaga';
    protected $fillable = [
        'logo',
        'title',
        'deskripsi',
        'alamat',
        'images_id',
    ];
    public function image()
    {
        return $this->belongsTo(Image::class, 'images_id');
    }
}
