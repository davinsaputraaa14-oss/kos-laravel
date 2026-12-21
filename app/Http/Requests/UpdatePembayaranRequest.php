<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pengajuan_id' => ['required', 'exists:pengajuan,id'],
            'bulan_tagihan' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'tgl_bayar' => ['nullable', 'date'],
            'status' => ['required', 'in:belum_bayar,menunggu_verifikasi,lunas,ditolak'],
            'bukti_transfer' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ];
    }
}
