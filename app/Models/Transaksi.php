<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $fillable = [
        'donatur_id',
        'donasi_id',
        'bank_id',
        'jumlah',
        'kode_unik',
        'total',
        'jumlah_transfer',
        'status',
        'komisi',
        'id_reff',
        'konten_id',
    ];
    public function donatur()
    {
        return $this->belongsTo(Donatur::class, 'donatur_id');
    }
    public function donasi()
    {
        return $this->belongsTo(Donasi::class, 'donasi_id');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }
    public function history()
    {
        return $this->hasOne(History::class, 'transaksi_id');
    }
}
