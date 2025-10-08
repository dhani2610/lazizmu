<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Berita extends Model
{
    protected $table = 'berita';
    protected $fillable = [
        'judul',
        'isi',
        'status',
        'images_id',
        'kategori_berita_id',
        'created_by',
        'donasi_id',
        'persentase',
    ];
    public function image()
    {
        return $this->belongsTo(Image::class, 'images_id');
    }
    public function kategori_berita()
    {
        return $this->belongsTo(Kategori_berita::class, 'kategori_berita_id');
    }

    public static function getAllInfoTerkini()
    {
        $data = \DB::select('SELECT b.*, kb.nama as kategori_berita, i.file_path
                            FROM berita b
                            LEFT JOIN kategori_berita kb ON kb.id = b.kategori_berita_id
                            LEFT JOIN images i ON i.id = b.images_id
                            WHERE b.kategori_berita_id = 2 AND b.status = "active"
                            ORDER BY b.created_at DESC
                            LIMIT 20');
        foreach ($data as $key => $value) {
            $data[$key]->id = Crypt::encrypt($value->id);
        }

        return $data;
    }

    public static function getInfoTerkini()
    {
        $data = \DB::select('SELECT b.*, kb.nama as kategori_berita, i.file_path
                             FROM berita b
                             LEFT JOIN kategori_berita kb ON kb.id = b.kategori_berita_id
                             LEFT JOIN images i ON i.id = b.images_id
                             WHERE b.kategori_berita_id = 2 AND b.status = "active"
                             ORDER BY b.created_at DESC
                             LIMIT 3');
        foreach ($data as $key => $value) {
            $data[$key]->id = Crypt::encrypt($value->id);
        }

        return $data;
    }

    public static function getAllArtikel()
    {
        $data = \DB::select('SELECT b.*, kb.nama as kategori_berita, i.file_path
                            FROM berita b
                            LEFT JOIN kategori_berita kb ON kb.id = b.kategori_berita_id
                            LEFT JOIN images i ON i.id = b.images_id
                            WHERE b.kategori_berita_id = 3 AND b.status = "active"
                            ORDER BY b.created_at DESC');

        foreach ($data as $key => $value) {
            $data[$key]->id = Crypt::encrypt($value->id);
        }
        
        return $data;
    }
    public static function getArtikel()
    {
        $data = \DB::select('SELECT b.*, kb.nama as kategori_berita, i.file_path
                            FROM berita b
                            LEFT JOIN kategori_berita kb ON kb.id = b.kategori_berita_id
                            LEFT JOIN images i ON i.id = b.images_id
                            WHERE b.kategori_berita_id = 3 AND b.status = "active"
                            ORDER BY b.created_at DESC
                            LIMIT 5');

        return $data;
    }
}
