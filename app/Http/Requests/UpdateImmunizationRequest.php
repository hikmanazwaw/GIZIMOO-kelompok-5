<?php

namespace App\Http\Requests;

use App\Models\Balita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class UpdateImmunizationRequest extends FormRequest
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
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'balita_id' => ['required', 'exists:balitas,id'],
            'nama_imunisasi' => ['required', 'string', 'max:100'],
            'jenis_imunisasi' => ['required', 'string', 'max:50'],
            'tanggal_pemberian' => ['nullable', 'date', 'before_or_equal:today'],
            'usia_pemberian' => ['nullable', 'string', 'max:50'],
            'lokasi_pemberian' => ['nullable', 'string', 'max:100'],
            'tanggal_imunisasi_berikutnya' => ['nullable', 'date'],
            'status' => ['required', 'in:Sudah Diberikan,Terjadwal,Terlambat'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['balita_id', 'tanggal_pemberian', 'tanggal_imunisasi_berikutnya', 'status'])) {
                    return;
                }

                $status = (string) $this->input('status');
                $balita = Balita::query()->find($this->integer('balita_id'));
                $givenDate = $this->input('tanggal_pemberian');
                $nextDate = $this->input('tanggal_imunisasi_berikutnya');

                if ($status === 'Sudah Diberikan' && ! $givenDate) {
                    $validator->errors()->add('tanggal_pemberian', 'Tanggal pemberian wajib diisi untuk status Sudah Diberikan.');
                }

                if ($status === 'Terjadwal' && ! $nextDate) {
                    $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Jadwal imunisasi berikutnya wajib diisi untuk status Terjadwal.');
                }

                if ($status === 'Terlambat') {
                    if (! $nextDate) {
                        $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Tanggal jadwal imunisasi wajib diisi untuk status Terlambat.');
                    } elseif (! Carbon::parse($nextDate)->lt(now()->startOfDay())) {
                        $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Jadwal imunisasi untuk status Terlambat harus sudah melewati hari ini.');
                    }

                    if ($givenDate) {
                        $validator->errors()->add('tanggal_pemberian', 'Imunisasi terlambat tidak boleh sudah memiliki tanggal pemberian.');
                    }
                }

                if ($balita !== null && $givenDate
                    && Carbon::parse($givenDate)->lt($balita->tanggal_lahir)) {
                    $validator->errors()->add('tanggal_pemberian', 'Tanggal pemberian tidak boleh sebelum tanggal lahir balita.');
                }

                if ($givenDate && $nextDate
                    && Carbon::parse($nextDate)->lt(Carbon::parse($givenDate))) {
                    $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Tanggal imunisasi berikutnya tidak boleh sebelum tanggal pemberian.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'balita_id.required' => 'Balita wajib dipilih.',
            'balita_id.exists' => 'Balita yang dipilih tidak ditemukan atau tidak terdaftar.',
            'nama_imunisasi.required' => 'Nama imunisasi wajib diisi.',
            'nama_imunisasi.max' => 'Nama imunisasi maksimal 100 karakter.',
            'jenis_imunisasi.required' => 'Jenis imunisasi wajib dipilih atau diisi.',
            'jenis_imunisasi.max' => 'Jenis imunisasi maksimal 50 karakter.',
            'tanggal_pemberian.date' => 'Tanggal pemberian harus berupa tanggal yang valid.',
            'tanggal_pemberian.before_or_equal' => 'Tanggal pemberian tidak boleh melebihi hari ini.',
            'usia_pemberian.max' => 'Usia pemberian maksimal 50 karakter.',
            'lokasi_pemberian.max' => 'Lokasi pemberian maksimal 100 karakter.',
            'tanggal_imunisasi_berikutnya.date' => 'Tanggal jadwal berikutnya harus berupa tanggal yang valid.',
            'status.required' => 'Status imunisasi wajib dipilih.',
            'status.in' => 'Status imunisasi tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
        ];
    }
}
