<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Latar_belakang extends Model
{
    protected $table = 'latar_belakang';
    protected $fillable = [
        'title',
        'deskripsi',
    ];
}
