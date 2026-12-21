<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKamarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $kamarId = $this->route('kamar')->id ?? $this->route('kamar');

        return [
            'tipe_kamar_id' => ['required', 'exists:tipe_kamar,id'],
            'nomor_kamar' => ['required', 'string', 'max:50', Rule::unique('kamar', 'nomor_kamar')->ignore($kamarId)],
            'harga_bulanan' => ['required', 'numeric', 'min:0'],
            'fasilitas' => ['required', 'string'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
