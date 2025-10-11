<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambulance extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user', 'nik', 'tanggal_waktu_pemesanan', 'nama', 'tempat_lahir',
        'tgl_lahir', 'no_tlp', 'deskripsi_sakit', 'alamat_penjemputan',
        'alamat_rujukan', 'type', 'alamat_rumah', 'status',
        'id_driver', 'id_unit', 'tanggal_waktu_perjalanan'
    ];
}
