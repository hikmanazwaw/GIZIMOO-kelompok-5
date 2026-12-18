<?php

namespace App\Http\Requests;

use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class UpdateIbuImmunizationRequest extends FormRequest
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
            'dosis' => ['nullable', 'string', 'max:50'],
            'tanggal_pemberian' => ['nullable', 'date', 'before_or_equal:today'],
            'usia_kehamilan_saat_imunisasi' => ['nullable', 'string', 'max:50'],
            'lokasi_pemberian' => ['nullable', 'string', 'max:100'],
            'tanggal_imunisasi_berikutnya' => ['nullable', 'date'],
            'tanggal_jadwal' => ['nullable', 'date'],
            'pengingat_hari' => ['nullable', 'integer', 'in:0,1,3,7'],
            'status' => ['required', 'in:Sudah Diberikan,Terjadwal,Terlambat'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['ibu_hamil_id', 'dosis', 'tanggal_pemberian', 'tanggal_imunisasi_berikutnya', 'tanggal_jadwal', 'status'])) {
                    return;
                }

                $status = (string) $this->input('status');
                $ibuHamil = IbuHamil::query()->find($this->integer('ibu_hamil_id'));
                $givenDate = $this->input('tanggal_pemberian');
                $nextDate = $this->input('tanggal_imunisasi_berikutnya');
                $scheduledDate = $this->input('tanggal_jadwal') ?: $nextDate;

                if ($status === 'Sudah Diberikan' && ! $givenDate) {
                    $validator->errors()->add('tanggal_pemberian', 'Tanggal pemberian wajib diisi untuk status Sudah Diberikan.');
                }

                if ($status === 'Terjadwal' && ! $scheduledDate) {
                    $validator->errors()->add('tanggal_jadwal', 'Tanggal jadwal imunisasi wajib diisi untuk status Terjadwal.');
                }

                if ($status === 'Terlambat') {
                    if (! $scheduledDate) {
                        $validator->errors()->add('tanggal_jadwal', 'Tanggal jadwal imunisasi wajib diisi untuk status Terlambat.');
                    } elseif (! Carbon::parse($scheduledDate)->lt(now()->startOfDay())) {
                        $validator->errors()->add('tanggal_jadwal', 'Jadwal imunisasi untuk status Terlewat harus sudah melewati hari ini.');
                    }

                    if ($givenDate) {
                        $validator->errors()->add('tanggal_pemberian', 'Imunisasi status Terlambat belum boleh memiliki tanggal pemberian.');
                    }
                }

                if ($ibuHamil !== null && $givenDate) {
                    $given = Carbon::parse($givenDate);
                    $enteredAge = trim((string) $this->input('usia_kehamilan_saat_imunisasi'));
                    if ($given->lt($ibuHamil->hpht) && $enteredAge !== '') {
                        $validator->errors()->add(
                            'usia_kehamilan_saat_imunisasi',
                            'Usia kehamilan tidak berlaku untuk imunisasi yang diberikan sebelum HPHT.'
                        );
                    } elseif (! $given->lt($ibuHamil->hpht)
                        && $enteredAge !== ''
                        && strcasecmp($enteredAge, $this->calculatePregnancyAge($ibuHamil->hpht, $given)) !== 0) {
                        $pregnancyAge = $this->calculatePregnancyAge($ibuHamil->hpht, $given);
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

                $dose = trim((string) $this->input('dosis'));
                $duplicateDoseQuery = IbuImmunization::query()
                    ->where('ibu_hamil_id', $this->integer('ibu_hamil_id'))
                    ->where('nama_imunisasi', $this->input('nama_imunisasi'))
                    ->where('dosis', $dose);
                $currentImmunization = $this->route('ibu_immunization');

                if ($currentImmunization instanceof IbuImmunization) {
                    $duplicateDoseQuery->whereKeyNot($currentImmunization->getKey());
                }

                if ($dose !== '' && $duplicateDoseQuery->exists()) {
                    $validator->errors()->add('dosis', 'Dosis imunisasi ini sudah tercatat untuk ibu tersebut.');
                }
            },
        ];
    }

    private function calculatePregnancyAge(Carbon $hpht, Carbon $givenDate): string
    {
        $days = max(0, $hpht->diffInDays($givenDate, false));

        return sprintf('%d minggu %d hari', intdiv($days, 7), $days % 7);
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
            'dosis.max' => 'Dosis imunisasi maksimal 50 karakter.',
            'tanggal_pemberian.date' => 'Tanggal pemberian harus berupa tanggal yang valid.',
            'tanggal_pemberian.before_or_equal' => 'Tanggal pemberian tidak boleh melebihi tanggal hari ini.',
            'usia_kehamilan_saat_imunisasi.max' => 'Usia kehamilan saat imunisasi maksimal 50 karakter.',
            'lokasi_pemberian.max' => 'Lokasi pemberian maksimal 100 karakter.',
            'tanggal_imunisasi_berikutnya.date' => 'Tanggal imunisasi berikutnya harus berupa tanggal yang valid.',
            'tanggal_jadwal.date' => 'Tanggal jadwal harus berupa tanggal yang valid.',
            'pengingat_hari.in' => 'Pilihan pengingat harus 7, 3, 1, atau 0 hari sebelum jadwal.',
            'status.required' => 'Status imunisasi wajib dipilih.',
            'status.in' => 'Status imunisasi tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
        ];
    }
}
