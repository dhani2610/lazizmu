<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{
    protected $table = 'donatur';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
    ];
    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'donatur_id');
    }
}
