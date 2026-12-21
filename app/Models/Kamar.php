<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $fillable = [
        'tipe_kamar_id',
        'nomor_kamar',
        'harga_bulanan',
        'fasilitas',
        'status',
        'foto',
    ];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_kamar_id');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'kamar_id');
    }
}
