<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table = 'bank';
    protected $fillable = [
        'nama_bank',
        'nomor_rekening',
        'nama_pemilik_rekening',
        'cabang',
        'images_id',
    ];
    public function image()
    {
        return $this->belongsTo(Image::class, 'images_id');
    }
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'bank_id');
    }
}
