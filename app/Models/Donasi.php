<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

class Donasi extends Model
{
    protected $table = 'donasi';
    protected $fillable = [
        'nama',
        'deskripsi',
        'target',
        'terkumpul',
        'status',
        'kategori_donasi_id',
        'images_id',
    ];
    public function image()
    {
        return $this->belongsTo(Image::class, 'images_id');
    }
    public function kategori_donasi()
    {
        return $this->belongsTo(Kategori_donasi::class, 'kategori_donasi_id');
    }
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'donasi_id');
    }

    public static function getDonasiAll()
    {
        $data = \DB::select("SELECT donasi.*, images.file_path, kategori_donasi.nama as kategori_donasi FROM donasi 
                            JOIN images ON images.id = donasi.images_id
                            JOIN kategori_donasi ON kategori_donasi.id = donasi.kategori_donasi_id 
                            ORDER BY donasi.created_at DESC
                            LIMIT 30");
        foreach ($data as $key => $value) {
            $data[$key]->id = Crypt::encrypt($value->id);
        }
        return $data;
    }

    public static function getDonasi($id = null)
    {
        $sql = "SELECT donasi.*, images.file_path, kategori_donasi.nama as kategori_donasi FROM donasi 
                JOIN images ON images.id = donasi.images_id
                JOIN kategori_donasi ON kategori_donasi.id = donasi.kategori_donasi_id";

        if ($id) {
            $sql .= " WHERE kategori_donasi_id = ?";
        }
        $sql .= " ORDER BY donasi.created_at DESC";

        $sql .= " LIMIT 3";

        $data = $id ? \DB::select($sql, [$id]) : \DB::select($sql);

        foreach ($data as $key => $value) {
            $data[$key]->id = Crypt::encrypt($value->id);
        }
        return $data;
    }

    public static function getDetailDOnasi($id)
    {
        $data = \DB::select("SELECT donasi.*, images.file_path, kategori_donasi.nama as kategori_donasi FROM donasi 
                            JOIN images ON images.id = donasi.images_id
                            JOIN kategori_donasi ON kategori_donasi.id = donasi.kategori_donasi_id 
                            WHERE donasi.id = ?", [$id]);

        foreach ($data as $key => $value) {
            $data[$key]->id = Crypt::encrypt($value->id);
        }

        return $data[0] ? $data[0] : null;
    }
}
