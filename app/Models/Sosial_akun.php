<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sosial_akun extends Model
{
    protected $table = 'sosial_akun';
    protected $fillable = [
        'phone',
        'whatsapp',
        'instagram',
        'facebook',
        'youtobe',
        'telegram',
        'email',
    ];
}
