<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidanRequest extends FormRequest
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
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_bidan' => ['required', 'string', 'max:100'],
            'nomor_str' => ['nullable', 'string', 'max:30', 'unique:bidans,nomor_str'],
            'nomor_sipb' => ['nullable', 'string', 'max:30', 'unique:bidans,nomor_sipb'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100', 'unique:bidans,email'],
            'tempat_praktik' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'jadwal_praktik' => ['nullable', 'string', 'max:150'],
            'status_aktif' => ['required', 'in:Aktif,Nonaktif,Cuti'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_bidan.required' => 'Nama bidan wajib diisi.',
            'nama_bidan.string' => 'Nama bidan harus berupa teks.',
            'nama_bidan.max' => 'Nama bidan maksimal 100 karakter.',
            'nomor_str.string' => 'Nomor STR harus berupa teks.',
            'nomor_str.max' => 'Nomor STR maksimal 30 karakter.',
            'nomor_str.unique' => 'Nomor STR ini sudah terdaftar.',
            'nomor_sipb.string' => 'Nomor SIPB harus berupa teks.',
            'nomor_sipb.max' => 'Nomor SIPB maksimal 30 karakter.',
            'nomor_sipb.unique' => 'Nomor SIPB ini sudah terdaftar.',
            'no_telepon.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'no_telepon.string' => 'Nomor telepon/WhatsApp harus berupa teks.',
            'no_telepon.max' => 'Nomor telepon/WhatsApp maksimal 20 karakter.',
            'email.email' => 'Format email belum benar.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'tempat_praktik.required' => 'Tempat praktik wajib diisi.',
            'tempat_praktik.string' => 'Tempat praktik harus berupa teks.',
            'tempat_praktik.max' => 'Tempat praktik maksimal 100 karakter.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'jadwal_praktik.string' => 'Jadwal praktik harus berupa teks.',
            'jadwal_praktik.max' => 'Jadwal praktik maksimal 150 karakter.',
            'status_aktif.required' => 'Status aktif wajib dipilih.',
            'status_aktif.in' => 'Status aktif harus Aktif, Cuti, atau Nonaktif.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'catatan.string' => 'Catatan harus berupa teks.',
        ];
    }
}
