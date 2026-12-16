<?php

namespace App\Http\Requests;

use App\Models\IbuHamil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreIbuImmunizationRequest extends FormRequest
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
            'ibu_hamil_id' => ['required', 'integer', 'exists:ibu_hamils,id'],
            'nama_imunisasi' => ['required', 'string', 'max:100'],
            'jenis_imunisasi' => ['required', 'string', 'max:50'],
            'tanggal_pemberian' => ['nullable', 'date', 'before_or_equal:today'],
            'usia_kehamilan_saat_imunisasi' => ['nullable', 'string', 'max:50'],
            'lokasi_pemberian' => ['nullable', 'string', 'max:100'],
            'tanggal_imunisasi_berikutnya' => ['nullable', 'date'],
            'status' => ['required', 'in:Sudah Diberikan,Terjadwal,Terlambat'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['ibu_hamil_id', 'tanggal_pemberian', 'tanggal_imunisasi_berikutnya', 'status'])) {
                    return;
                }

                $status = (string) $this->input('status');
                $ibuHamil = IbuHamil::query()->find($this->integer('ibu_hamil_id'));
                $givenDate = $this->input('tanggal_pemberian');
                $nextDate = $this->input('tanggal_imunisasi_berikutnya');

                if ($status === 'Sudah Diberikan' && ! $givenDate) {
                    $validator->errors()->add('tanggal_pemberian', 'Tanggal pemberian wajib diisi untuk status Sudah Diberikan.');
                }

                if ($status === 'Terjadwal' && ! $nextDate) {
                    $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Tanggal jadwal imunisasi berikutnya wajib diisi untuk status Terjadwal.');
                }

                if ($status === 'Terlambat') {
                    if (! $nextDate) {
                        $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Tanggal jadwal imunisasi wajib diisi untuk status Terlambat.');
                    } elseif (! Carbon::parse($nextDate)->lt(now()->startOfDay())) {
                        $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Jadwal status Terlambat harus sudah melewati hari ini.');
                    }

                    if ($givenDate) {
                        $validator->errors()->add('tanggal_pemberian', 'Imunisasi status Terlambat belum boleh memiliki tanggal pemberian.');
                    }
                }

                if ($ibuHamil !== null && $givenDate) {
                    $given = Carbon::parse($givenDate);
                    if ($given->lt($ibuHamil->hpht)) {
                        $validator->errors()->add('tanggal_pemberian', 'Tanggal pemberian tidak boleh lebih awal daripada HPHT ibu.');
                    }

                    $pregnancyAge = $this->calculatePregnancyAge($ibuHamil->hpht, $given);
                    $enteredAge = trim((string) $this->input('usia_kehamilan_saat_imunisasi'));
                    if ($enteredAge !== '' && strcasecmp($enteredAge, $pregnancyAge) !== 0) {
                        $validator->errors()->add(
                            'usia_kehamilan_saat_imunisasi',
                            'Usia kehamilan saat imunisasi tidak sesuai perhitungan. Periksa kembali HPHT dan tanggal pemberian (perkiraan: '.$pregnancyAge.')'
                        );
                    }
                }

                if ($givenDate && $nextDate
                    && Carbon::parse($nextDate)->lt(Carbon::parse($givenDate))) {
                    $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Tanggal imunisasi berikutnya tidak boleh lebih awal daripada tanggal pemberian.');
                }
            },
        ];
    }

    private function calculatePregnancyAge(Carbon $hpht, Carbon $givenDate): string
    {
        $days = max(0, $hpht->diffInDays($givenDate, false));
        $weeks = intdiv($days, 7);
        $remainingDays = $days % 7;

        return sprintf('%d minggu %d hari', $weeks, $remainingDays);
    }

    public function messages(): array
    {
        return [
            'ibu_hamil_id.required' => 'Ibu hamil wajib dipilih.',
            'ibu_hamil_id.integer' => 'Ibu hamil yang dipilih tidak valid.',
            'ibu_hamil_id.exists' => 'Ibu hamil yang dipilih tidak tersedia.',
            'nama_imunisasi.required' => 'Nama imunisasi wajib diisi.',
            'nama_imunisasi.max' => 'Nama imunisasi maksimal 100 karakter.',
            'jenis_imunisasi.required' => 'Jenis imunisasi wajib diisi.',
            'jenis_imunisasi.max' => 'Jenis imunisasi maksimal 50 karakter.',
            'tanggal_pemberian.date' => 'Tanggal pemberian harus berupa tanggal yang valid.',
            'tanggal_pemberian.before_or_equal' => 'Tanggal pemberian tidak boleh melebihi tanggal hari ini.',
            'usia_kehamilan_saat_imunisasi.max' => 'Usia kehamilan saat imunisasi maksimal 50 karakter.',
            'lokasi_pemberian.max' => 'Lokasi pemberian maksimal 100 karakter.',
            'tanggal_imunisasi_berikutnya.date' => 'Tanggal imunisasi berikutnya harus berupa tanggal yang valid.',
            'status.required' => 'Status imunisasi wajib dipilih.',
            'status.in' => 'Status imunisasi tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
        ];
    }
}
