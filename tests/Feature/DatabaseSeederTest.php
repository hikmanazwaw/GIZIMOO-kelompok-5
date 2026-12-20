<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\ConsultationSchedule;
use App\Models\GrowthRecord;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\Posyandu;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_complete_idempotent_simulation_data(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 10:00:00'));
        Storage::fake('public');

        $this->runDatabaseSeeder();
        $firstCounts = $this->simulationCounts();
        $this->assertSame([
            'balitas' => 15,
            'ibu_hamils' => 7,
            'bidans' => 2,
            'growth_records' => 75,
            'ibu_growth_records' => 28,
            'immunizations' => 45,
            'ibu_immunizations' => 21,
            'consultations' => 7,
            'consultation_schedules' => 4,
            'consultation_messages' => 12,
        ], $firstCounts);
        $this->runDatabaseSeeder();
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();

        $this->assertSame(
            0,
            DB::table('growth_records')
                ->select('balita_id', 'tanggal_pemeriksaan')
                ->groupBy('balita_id', 'tanggal_pemeriksaan')
                ->havingRaw('COUNT(*) > 1')
                ->get()
                ->count(),
        );
        $this->assertSame(
            0,
            DB::table('ibu_growth_records')
                ->select('ibu_hamil_id', 'tanggal_pemeriksaan')
                ->groupBy('ibu_hamil_id', 'tanggal_pemeriksaan')
                ->havingRaw('COUNT(*) > 1')
                ->get()
                ->count(),
        );

        $this->assertSame([
            'balitas' => 15,
            'ibu_hamils' => 7,
            'bidans' => 2,
            'growth_records' => 75,
            'ibu_growth_records' => 28,
            'immunizations' => 45,
            'ibu_immunizations' => 21,
            'consultations' => 7,
            'consultation_schedules' => 4,
            'consultation_messages' => 12,
        ], $firstCounts);
        $this->assertSame($firstCounts, $this->simulationCounts());

        foreach ($simulationPosyandu->balitas()->with('growthRecords')->get() as $balita) {
            $this->assertTrue($balita->is_public);
            $this->assertSame(5, $balita->growthRecords->count());

            $records = $balita->growthRecords->sortBy('tanggal_pemeriksaan')->values();
            for ($index = 1; $index < $records->count(); $index++) {
                $this->assertGreaterThan(
                    (float) $records[$index - 1]->berat_badan,
                    (float) $records[$index]->berat_badan,
                );
                $this->assertGreaterThan(
                    (float) $records[$index - 1]->tinggi_badan,
                    (float) $records[$index]->tinggi_badan,
                );
            }
        }

        foreach ($simulationPosyandu->ibuHamils()->with('ibuGrowthRecords')->get() as $ibuHamil) {
            $this->assertTrue($ibuHamil->is_public);
            $this->assertSame(280, (int) $ibuHamil->hpht->diffInDays($ibuHamil->hpl));
            $this->assertSame(4, $ibuHamil->ibuGrowthRecords->count());
        }

        $visitor = User::query()->where('email', 'pengunjung.simulasi@example.test')->firstOrFail();
        $this->assertSame(15, $visitor->balitas()->count());
        $this->assertSame(7, $visitor->ibuHamils()->count());
        $this->assertSame(7, $visitor->consultations()->count());

        $this->assertSame([], DB::select('PRAGMA foreign_key_check'));

        Auth::logout();

        $this->get(route('consultations.create'))
            ->assertOk()
            ->assertDontSeeText('Data simulasi.')
            ->assertSeeText('Balita terpublikasi')
            ->assertSeeText('Ibu terpublikasi')
            ->assertSeeText('Nirmala Puspasari');

        $this->get(route('balita.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeText('Aksa Wening');

        $this->get(route('ibu-hamils.index'))
            ->assertOk()
            ->assertSeeText('Nirmala Puspasari');

        $this->actingAs($visitor)
            ->get(route('consultations.index'))
            ->assertOk()
            ->assertDontSeeText('Data simulasi.')
            ->assertSeeText('SIMULASI: Informasi konsultasi kehamilan 01');
    }

    public function test_database_seeder_refuses_to_insert_simulation_data_in_production(): void
    {
        $this->app->detectEnvironment(static fn (): string => 'production');

        $this->expectException(RuntimeException::class);

        app(DatabaseSeeder::class)->run();
    }

    /**
     * @return array<string, int>
     */
    private function simulationCounts(): array
    {
        $simulationConsultations = Consultation::query()->where('topic', 'like', 'SIMULASI:%');
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();

        return [
            'balitas' => $simulationPosyandu->balitas()->count(),
            'ibu_hamils' => $simulationPosyandu->ibuHamils()->count(),
            'bidans' => Bidan::query()->where('nomor_str', 'like', 'STR-SIM-%')->count(),
            'growth_records' => GrowthRecord::query()->whereHas('balita', fn ($query) => $query->where('posyandu_id', $simulationPosyandu->getKey()))->count(),
            'ibu_growth_records' => IbuGrowthRecord::query()->whereHas('ibuHamil', fn ($query) => $query->where('posyandu_id', $simulationPosyandu->getKey()))->count(),
            'immunizations' => Immunization::query()->whereHas('balita', fn ($query) => $query->where('posyandu_id', $simulationPosyandu->getKey()))->count(),
            'ibu_immunizations' => IbuImmunization::query()->whereHas('ibuHamil', fn ($query) => $query->where('posyandu_id', $simulationPosyandu->getKey()))->count(),
            'consultations' => (clone $simulationConsultations)->count(),
            'consultation_schedules' => ConsultationSchedule::query()
                ->whereHas('consultation', fn ($query) => $query->where('topic', 'like', 'SIMULASI:%'))
                ->count(),
            'consultation_messages' => ConsultationMessage::query()
                ->whereHas('consultation', fn ($query) => $query->where('topic', 'like', 'SIMULASI:%'))
                ->count(),
        ];
    }

    private function runDatabaseSeeder(): void
    {
        $seeder = app(DatabaseSeeder::class);
        $seeder->setContainer(app());
        $seeder->run();
    }
}
