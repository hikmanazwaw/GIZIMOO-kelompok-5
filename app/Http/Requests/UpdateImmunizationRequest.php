<?php

namespace App\Http\Requests;

use App\Models\Balita;
use App\Models\Immunization;
use App\Models\ImmunizationSchedule;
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
            'immunization_schedule_id' => ['nullable', 'integer', 'exists:immunization_schedules,id'],
            'nama_imunisasi' => ['required', 'string', 'max:100'],
            'jenis_imunisasi' => ['required', 'string', 'max:50'],
            'dosis' => ['nullable', 'string', 'max:50'],
            'tanggal_pemberian' => ['nullable', 'date', 'before_or_equal:today'],
            'usia_pemberian' => ['nullable', 'string', 'max:50'],
            'lokasi_pemberian' => ['nullable', 'string', 'max:100'],
            'tanggal_imunisasi_berikutnya' => ['nullable', 'date'],
            'tanggal_jadwal' => ['nullable', 'date'],
            'pengingat_hari' => ['nullable', 'integer', 'in:0,1,3,7'],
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
                if ($validator->errors()->hasAny(['balita_id', 'dosis', 'tanggal_pemberian', 'tanggal_imunisasi_berikutnya', 'tanggal_jadwal', 'status', 'immunization_schedule_id'])) {
                    return;
                }

                $status = (string) $this->input('status');
                $balita = Balita::query()->find($this->integer('balita_id'));
                $scheduleId = $this->integer('immunization_schedule_id') ?: null;
                $schedule = $scheduleId === null
                    ? null
                    : ImmunizationSchedule::query()->with('immunizationType')->find($scheduleId);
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
                        $validator->errors()->add('tanggal_pemberian', 'Imunisasi terlambat tidak boleh sudah memiliki tanggal pemberian.');
                    }
                }

                if ($balita !== null && $givenDate
                    && Carbon::parse($givenDate)->lt($balita->tanggal_lahir)) {
                    $validator->errors()->add('tanggal_pemberian', 'Tanggal pemberian tidak boleh sebelum tanggal lahir balita.');
                }

                if ($balita !== null && $scheduledDate
                    && Carbon::parse($scheduledDate)->lt($balita->tanggal_lahir)) {
                    $validator->errors()->add('tanggal_jadwal', 'Tanggal jadwal tidak boleh sebelum tanggal lahir balita.');
                }

                if ($givenDate && $nextDate
                    && Carbon::parse($nextDate)->lt(Carbon::parse($givenDate))) {
                    $validator->errors()->add('tanggal_imunisasi_berikutnya', 'Tanggal imunisasi berikutnya tidak boleh sebelum tanggal pemberian.');
                }

                $dose = trim((string) ($schedule?->dose ?? $this->input('dosis')));
                $duplicateDoseQuery = Immunization::query()
                    ->where('balita_id', $this->integer('balita_id'))
                    ->where('nama_imunisasi', $schedule?->record_name ?? $this->input('nama_imunisasi'))
                    ->where('dosis', $dose);
                $currentImmunization = $this->route('immunization');

                if ($currentImmunization instanceof Immunization) {
                    $duplicateDoseQuery->whereKeyNot($currentImmunization->getKey());
                }

                if ($dose !== '' && $duplicateDoseQuery->exists()) {
                    $validator->errors()->add('dosis', 'Dosis imunisasi ini sudah tercatat untuk balita tersebut.');
                }

                if ($scheduleId !== null) {
                    $currentScheduleId = $currentImmunization instanceof Immunization
                        ? $currentImmunization->immunization_schedule_id
                        : null;

                    if (($schedule?->is_active !== true && (int) $currentScheduleId !== $scheduleId)
                        || $schedule?->immunizationType?->category !== 'balita') {
                        $validator->errors()->add('immunization_schedule_id', 'Jadwal yang dipilih tidak aktif atau bukan jadwal imunisasi balita.');
                    } else {
                        $duplicateScheduleQuery = Immunization::query()
                            ->where('balita_id', $this->integer('balita_id'))
                            ->where('immunization_schedule_id', $scheduleId);

                        if ($currentImmunization instanceof Immunization) {
                            $duplicateScheduleQuery->whereKeyNot($currentImmunization->getKey());
                        }

                        if ($duplicateScheduleQuery->exists()) {
                            $validator->errors()->add('immunization_schedule_id', 'Jadwal dosis ini sudah tercatat untuk balita tersebut.');
                        }
                    }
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
            'dosis.max' => 'Dosis imunisasi maksimal 50 karakter.',
            'tanggal_pemberian.date' => 'Tanggal pemberian harus berupa tanggal yang valid.',
            'tanggal_pemberian.before_or_equal' => 'Tanggal pemberian tidak boleh melebihi hari ini.',
            'usia_pemberian.max' => 'Usia pemberian maksimal 50 karakter.',
            'lokasi_pemberian.max' => 'Lokasi pemberian maksimal 100 karakter.',
            'tanggal_imunisasi_berikutnya.date' => 'Tanggal jadwal berikutnya harus berupa tanggal yang valid.',
            'tanggal_jadwal.date' => 'Tanggal jadwal harus berupa tanggal yang valid.',
            'pengingat_hari.in' => 'Pilihan pengingat harus 7, 3, 1, atau 0 hari sebelum jadwal.',
            'status.required' => 'Status imunisasi wajib dipilih.',
            'status.in' => 'Status imunisasi tidak valid.',
            'catatan.string' => 'Catatan harus berupa teks.',
        ];
    }
}
