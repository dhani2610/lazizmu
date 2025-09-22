<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'images';
    protected $fillable = [
        'file_path',
        'file_name',
        'file_size',
        'mime_type'
    ];
    public function donasi()
    {
        return $this->hasOne(Donasi::class, 'images_id');
    }
    public function berita()
    {
        return $this->hasOne(Berita::class, 'images_id');
    }
    public function Bank()
    {
        return $this->hasOne(Bank::class, 'images_id');
    }
}
