<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pengajuan_id',
        'bulan_tagihan',
        'jumlah',
        'bukti_transfer',
        'tgl_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
        ];
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }

    public function getBulanLabelAttribute(): string
    {
        if (!$this->bulan_tagihan) {
            return '-';
        }

        $tanggal = Carbon::parse($this->bulan_tagihan);

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return $namaBulan[(int) $tanggal->format('n')] . ' ' . $tanggal->format('Y');
    }
}
