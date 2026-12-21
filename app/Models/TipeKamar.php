<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';

    protected $fillable = [
        'nama_tipe',
        'deskripsi',
    ];

    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'tipe_kamar_id');
    }
}
