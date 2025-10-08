<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PencairanKomisi extends Model
{
    use HasFactory;

    protected $fillable = [
        'affiliator_user_id',
        'nominal',
        'status',
        'bukti_tf_pencairan',
    ];

    public function affiliator()
    {
        return $this->belongsTo(User::class, 'affiliator_user_id');
    }
}
