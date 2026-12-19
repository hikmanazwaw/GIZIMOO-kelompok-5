<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationCategory;
use App\Models\ConsultationSchedule;
use App\Notifications\ConsultationActivityNotification;
use App\Services\ConsultationScheduleManager;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Consultation::class);
        $user = $request->user();
        $consultationsQuery = Consultation::query()->with(['category', 'bidan']);

        if ($user->isBidan()) {
            $consultationsQuery->where('bidan_id', $user->bidan?->getKey() ?? 0);
        } elseif ($user->isKeluarga()) {
            $consultationsQuery->where('family_user_id', $user->getKey());
        }

        $statistics = [
            'total' => (clone $consultationsQuery)->count(),
            'pending' => (clone $consultationsQuery)->where('status', Consultation::STATUS_PENDING)->count(),
            'scheduled' => (clone $consultationsQuery)->where('status', Consultation::STATUS_SCHEDULED)->count(),
            'completed' => (clone $consultationsQuery)->where('status', Consultation::STATUS_COMPLETED)->count(),
        ];
        $consultations = $consultationsQuery
            ->latest('updated_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
        $bidans = $user->isKeluarga()
            ? Bidan::query()->aktif()->whereNotNull('user_id')->with('user')->orderBy('nama_bidan')->get()
            : collect();
        $notifications = $user->unreadNotifications()->latest()->limit(5)->get();

        return view('consultations.index', compact('consultations', 'statistics', 'bidans', 'notifications'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Consultation::class);
        $user = $request->user();
        $categories = ConsultationCategory::query()->active()->orderBy('sort_order')->orderBy('name')->get();
        $bidans = Bidan::query()->aktif()->whereNotNull('user_id')->orderBy('nama_bidan')->get();
        $balitas = $user->balitas()->orderBy('nama_anak')->get();
        $ibuHamils = $user->ibuHamils()->orderBy('nama_ibu')->get();
        $availabilitySlots = ConsultationAvailabilitySlot::query()
            ->with('bidan')
            ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE)
            ->where('starts_at', '>=', now())
            ->whereHas('bidan', fn (Builder $query) => $query->aktif()->whereNotNull('user_id'))
            ->orderBy('starts_at')
            ->limit(100)
            ->get();

        return view('consultations.create', compact(
            'categories',
            'bidans',
            'balitas',
            'ibuHamils',
            'availabilitySlots',
        ));
    }

    public function store(
        StoreConsultationRequest $request,
        ConsultationScheduleManager $scheduleManager,
    ): RedirectResponse {
        $data = $request->validated();
        $family = $request->user();
        $consultation = DB::transaction(function () use ($data, $family, $scheduleManager): Consultation {
            $bidan = Bidan::query()->with('user')->findOrFail($data['bidan_id']);
            $balita = isset($data['balita_id'])
                ? $family->balitas()->whereKey($data['balita_id'])->firstOrFail()
                : null;
            $ibuHamil = isset($data['ibu_hamil_id'])
                ? $family->ibuHamils()->whereKey($data['ibu_hamil_id'])->firstOrFail()
                : null;
            $consultation = Consultation::query()->create([
                'family_user_id' => $family->getKey(),
                'family_name' => $family->name,
                'bidan_id' => $bidan->getKey(),
                'consultation_category_id' => $data['consultation_category_id'],
                'balita_id' => $balita?->getKey(),
                'balita_name' => $balita?->nama_anak,
                'ibu_hamil_id' => $ibuHamil?->getKey(),
                'ibu_hamil_name' => $ibuHamil?->nama_ibu,
                'topic' => $data['topic'],
                'description' => $data['description'],
                'method' => $data['method'],
                'status' => Consultation::STATUS_PENDING,
            ]);

            if ($data['method'] !== 'pesan') {
                $slot = ConsultationAvailabilitySlot::query()->findOrFail($data['availability_slot_id']);
                $scheduleManager->request($consultation, $slot, $family, $data['method']);
            }

            return $consultation;
        });

        $consultation->load('bidan.user');
        $consultation->bidan->user?->notify(new ConsultationActivityNotification(
            'Permintaan konsultasi baru',
            $consultation->getKey(),
        ));

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Permintaan konsultasi tersimpan. Bidan akan meninjau dan membalas melalui GIZIMOO.');
    }

    public function show(Request $request, Consultation $consultation): View
    {
        $this->authorize('view', $consultation);
        $user = $request->user();

        $consultation->messages()
            ->where('recipient_user_id', $user->getKey())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $user->unreadNotifications
            ->filter(fn ($notification): bool => (int) ($notification->data['consultation_id'] ?? 0) === $consultation->getKey())
            ->each(fn ($notification) => $notification->markAsRead());

        $consultation->load([
            'category',
            'bidan',
            'familyUser',
            'messages' => fn (HasMany $query) => $query->with('sender')->orderBy('created_at')->orderBy('id'),
            'schedules' => fn (HasMany $query) => $query
                ->with(['availabilitySlot', 'requestedBy', 'respondedBy'])
                ->latest('id'),
        ]);
        $currentSchedule = $consultation->schedules->first();
        $availableSlots = $user->can('respond', $consultation) || $user->can('requestSchedule', $consultation)
            ? ConsultationAvailabilitySlot::query()
                ->where('bidan_id', $consultation->bidan_id)
                ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->get()
            : collect();
        $canMessage = $user->can('sendMessage', $consultation);
        $canRespond = $user->can('respond', $consultation);
        $canRequestSchedule = $user->can('requestSchedule', $consultation);

        return view('consultations.show', compact(
            'consultation',
            'currentSchedule',
            'availableSlots',
            'canMessage',
            'canRespond',
            'canRequestSchedule',
        ));
    }

    public function respond(Request $request, Consultation $consultation): RedirectResponse
    {
        $this->authorize('respond', $consultation);
        $data = $request->validate([
            'action' => ['required', Rule::in(['accept', 'decline', 'complete'])],
            'response_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $request, $consultation): void {
            $consultation = Consultation::query()->lockForUpdate()->findOrFail($consultation->getKey());
            $user = $request->user();
            $newStatus = match ($data['action']) {
                'accept' => Consultation::STATUS_ACCEPTED,
                'decline' => Consultation::STATUS_DECLINED,
                'complete' => Consultation::STATUS_COMPLETED,
            };
            $allowedStatuses = match ($data['action']) {
                'accept' => [Consultation::STATUS_PENDING],
                'decline' => [Consultation::STATUS_PENDING, Consultation::STATUS_ACCEPTED],
                'complete' => [Consultation::STATUS_ACCEPTED, Consultation::STATUS_SCHEDULED],
            };

            if (! in_array($consultation->status, $allowedStatuses, true)) {
                throw ValidationException::withMessages([
                    'action' => 'Status konsultasi tidak dapat diubah dengan tindakan tersebut.',
                ]);
            }

            if ($data['action'] === 'decline') {
                $pendingSchedules = $consultation->schedules()
                    ->where('status', ConsultationSchedule::STATUS_PENDING)
                    ->with('availabilitySlot')
                    ->get();

                foreach ($pendingSchedules as $schedule) {
                    ConsultationAvailabilitySlot::query()
                        ->whereKey($schedule->availability_slot_id)
                        ->where('status', ConsultationAvailabilitySlot::STATUS_REQUESTED)
                        ->update(['status' => ConsultationAvailabilitySlot::STATUS_AVAILABLE]);
                    $schedule->update([
                        'status' => ConsultationSchedule::STATUS_DECLINED,
                        'responded_by_user_id' => $user->getKey(),
                        'responded_at' => now(),
                        'response_note' => $data['response_note'] ?? null,
                    ]);
                }
            }

            $consultation->update(['status' => $newStatus]);
        });

        $consultation->load('familyUser');
        $consultation->familyUser?->notify(new ConsultationActivityNotification(
            'Status konsultasi diperbarui',
            $consultation->getKey(),
        ));

        return back()->with('success', 'Status konsultasi berhasil diperbarui.');
    }
}
