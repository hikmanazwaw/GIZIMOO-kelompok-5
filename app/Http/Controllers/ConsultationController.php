<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Models\Balita;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationCategory;
use App\Models\ConsultationSchedule;
use App\Models\IbuHamil;
use App\Notifications\ConsultationActivityNotification;
use App\Services\BidanAvatarGenerator;
use App\Services\ConsultationScheduleManager;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConsultationController extends Controller
{
    public function __construct(private readonly BidanAvatarGenerator $avatarGenerator) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        if ($user !== null) {
            $this->authorize('viewAny', Consultation::class);
        }

        $consultationsQuery = Consultation::query()->with(['category', 'bidan']);

        if ($user?->isBidan()) {
            $consultationsQuery->where('bidan_id', $user->bidan?->getKey() ?? 0);
        } elseif ($user?->isKeluarga()) {
            $consultationsQuery->where('family_user_id', $user->getKey());
        } elseif ($user === null) {
            $visitorConsultationIds = array_map(
                'intval',
                $request->session()->get(Consultation::VISITOR_SESSION_KEY, []),
            );
            $consultationsQuery->whereIn('id', $visitorConsultationIds);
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
        $bidans = $user === null || $user->isKeluarga()
            ? Bidan::query()->aktif()->whereNotNull('user_id')->with('user')->orderBy('nama_bidan')->get()
            : collect();
        foreach ($bidans as $bidan) {
            $this->ensureAvatar($bidan);
        }
        $notifications = $user?->unreadNotifications()->latest()->limit(5)->get() ?? collect();

        return view('consultations.index', compact('consultations', 'statistics', 'bidans', 'notifications'));
    }

    public function offlineIndex(Request $request): View
    {
        $bidans = Bidan::query()
            ->aktif()
            ->orderBy('nama_bidan')
            ->get();

        foreach ($bidans as $bidan) {
            $this->ensureAvatar($bidan);
        }

        $consultations = $this->consultationsForVisitor($request)
            ->where('method', '!=', 'pesan')
            ->latest('updated_at')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('consultations.offline', compact('bidans', 'consultations'));
    }

    public function onlineIndex(Request $request): View
    {
        $bidans = $this->onlineMidwivesQuery($request)->get();
        foreach ($bidans as $bidan) {
            $this->ensureAvatar($bidan);
        }

        $conversations = $this->consultationsForVisitor($request)
            ->where('method', 'pesan')
            ->with(['bidan', 'messages'])
            ->latest('updated_at')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('consultations.online.index', compact('bidans', 'conversations'));
    }

    public function onlineMidwives(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $query = Bidan::query()->with('user');

        if ($search !== '') {
            $query->where(function (Builder $bidanQuery) use ($search): void {
                $bidanQuery
                    ->where('nama_bidan', 'like', '%'.$search.'%')
                    ->orWhere('tempat_praktik', 'like', '%'.$search.'%')
                    ->orWhere('catatan', 'like', '%'.$search.'%');
            });
        }

        $bidans = $query->orderBy('nama_bidan')->get();
        foreach ($bidans as $bidan) {
            $this->ensureAvatar($bidan);
        }

        $balitas = $this->availableBalitas($request);
        $ibuHamils = $this->availableIbuHamils($request);

        return view('consultations.online.midwives', compact('bidans', 'balitas', 'ibuHamils', 'search'));
    }

    public function onlineMessages(Request $request): View
    {
        $conversations = $this->consultationsForVisitor($request)
            ->where('method', 'pesan')
            ->with(['bidan', 'messages' => fn (HasMany $query) => $query->latest()->limit(1)])
            ->latest('updated_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('consultations.online.messages', compact('conversations'));
    }

    public function onlineHistory(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $date = $request->string('date')->toString();

        $query = $this->consultationsForVisitor($request)
            ->where('method', 'pesan')
            ->with(['bidan', 'messages' => fn (HasMany $query) => $query->latest()->limit(1)]);

        if ($search !== '') {
            $query->whereHas('bidan', fn (Builder $bidanQuery) => $bidanQuery
                ->where('nama_bidan', 'like', '%'.$search.'%'));
        }
        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        $conversations = $query
            ->latest('updated_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('consultations.online.history', compact('conversations', 'search', 'date'));
    }

    public function startOnline(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bidan_id' => ['required', 'integer', Rule::exists('bidans', 'id')->where(function ($query): void {
                $query->where('status_aktif', 'Aktif')->whereNotNull('user_id');
            })],
            'balita_id' => ['nullable', 'integer', 'exists:balitas,id'],
            'ibu_hamil_id' => ['nullable', 'integer', 'exists:ibu_hamils,id'],
        ], [
            'bidan_id.required' => 'Pilih bidan untuk memulai chat.',
            'bidan_id.exists' => 'Bidan yang dipilih tidak tersedia untuk chat.',
        ]);

        if (isset($data['balita_id']) && isset($data['ibu_hamil_id'])) {
            throw ValidationException::withMessages([
                'balita_id' => 'Pilih satu profil untuk konsultasi.',
            ]);
        }

        $user = $request->user();
        if ($user !== null) {
            $this->authorize('create', Consultation::class);
        }

        $balita = null;
        if (isset($data['balita_id'])) {
            $balita = $user === null
                ? Balita::query()->findOrFail($data['balita_id'])
                : $user->balitas()->whereKey($data['balita_id'])->firstOrFail();
        }
        $ibuHamil = null;
        if (isset($data['ibu_hamil_id'])) {
            $ibuHamil = $user === null
                ? IbuHamil::query()->findOrFail($data['ibu_hamil_id'])
                : $user->ibuHamils()->whereKey($data['ibu_hamil_id'])->firstOrFail();
        }

        $bidan = Bidan::query()->with('user')->findOrFail($data['bidan_id']);
        $category = ConsultationCategory::query()
            ->active()
            ->orderByRaw("CASE WHEN slug = 'gizi' THEN 0 ELSE 1 END")
            ->orderBy('sort_order')
            ->firstOrFail();

        $consultation = Consultation::query()->create([
            'family_user_id' => $user?->getKey(),
            'family_name' => $user?->name ?? 'Pengunjung GIZIMOO',
            'bidan_id' => $bidan->getKey(),
            'consultation_category_id' => $category->getKey(),
            'balita_id' => $balita?->getKey(),
            'balita_name' => $balita?->nama_anak,
            'ibu_hamil_id' => $ibuHamil?->getKey(),
            'ibu_hamil_name' => $ibuHamil?->nama_ibu,
            'topic' => 'Konsultasi online',
            'description' => 'Percakapan konsultasi online.',
            'method' => 'pesan',
            'status' => Consultation::STATUS_PENDING,
        ]);

        if ($user === null) {
            $visitorIds = array_map(
                'intval',
                $request->session()->get(Consultation::VISITOR_SESSION_KEY, []),
            );
            $visitorIds[] = (int) $consultation->getKey();
            $request->session()->put(
                Consultation::VISITOR_SESSION_KEY,
                array_values(array_unique($visitorIds)),
            );
        }

        return redirect()->route('consultations.online.chat', $consultation);
    }

    public function onlineChat(Request $request, Consultation $consultation): View
    {
        abort_unless(
            $consultation->method === 'pesan',
            404,
        );
        $this->ensureConsultationOwner($request, $consultation);

        $this->ensureAvatar($consultation->bidan);
        $consultation->load([
            'bidan',
            'messages' => fn (HasMany $query) => $query->with('sender')->orderBy('created_at')->orderBy('id'),
            'balita',
            'ibuHamil',
        ]);

        $user = $request->user();
        if ($user !== null) {
            $consultation->messages()
                ->where('recipient_user_id', $user->getKey())
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $user->unreadNotifications
                ->filter(fn ($notification): bool => (int) ($notification->data['consultation_id'] ?? 0) === $consultation->getKey())
                ->each(fn ($notification) => $notification->markAsRead());
        }

        $conversations = $this->consultationsForVisitor($request)
            ->where('method', 'pesan')
            ->with(['bidan', 'messages' => fn (HasMany $query) => $query->latest()->limit(1)])
            ->latest('updated_at')
            ->latest('id')
            ->get();

        $canMessage = $request->user()?->can('sendMessage', $consultation) ?? (
            $this->isVisitorOwner($request, $consultation)
            && ! in_array($consultation->status, [Consultation::STATUS_COMPLETED, Consultation::STATUS_DECLINED], true)
        );

        return view('consultations.online.chat', compact('consultation', 'conversations', 'canMessage'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        if ($user !== null) {
            $this->authorize('create', Consultation::class);
        }

        $categories = ConsultationCategory::query()->active()->orderBy('sort_order')->orderBy('name')->get();
        $bidans = Bidan::query()->aktif()->whereNotNull('user_id')->orderBy('nama_bidan')->get();
        foreach ($bidans as $bidan) {
            $this->ensureAvatar($bidan);
        }
        $balitas = $user === null
            ? Balita::query()->orderBy('nama_anak')->get()
            : $user->balitas()->orderBy('nama_anak')->get();
        $ibuHamils = $user === null
            ? IbuHamil::query()->orderBy('nama_ibu')->get()
            : $user->ibuHamils()->orderBy('nama_ibu')->get();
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
            $balita = null;
            if (isset($data['balita_id'])) {
                $balita = $family === null
                    ? Balita::query()->findOrFail($data['balita_id'])
                    : $family->balitas()->whereKey($data['balita_id'])->firstOrFail();
            }
            $ibuHamil = null;
            if (isset($data['ibu_hamil_id'])) {
                $ibuHamil = $family === null
                    ? IbuHamil::query()->findOrFail($data['ibu_hamil_id'])
                    : $family->ibuHamils()->whereKey($data['ibu_hamil_id'])->firstOrFail();
            }

            $consultation = Consultation::query()->create([
                'family_user_id' => $family?->getKey(),
                'family_name' => $family?->name ?? $data['family_name'],
                'family_contact' => $data['family_contact'] ?? null,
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

        if ($family === null) {
            $visitorConsultationIds = array_map(
                'intval',
                $request->session()->get(Consultation::VISITOR_SESSION_KEY, []),
            );
            $visitorConsultationIds[] = (int) $consultation->getKey();
            $request->session()->put(
                Consultation::VISITOR_SESSION_KEY,
                array_values(array_unique($visitorConsultationIds)),
            );
        }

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
        if ($consultation->method === 'pesan') {
            return $this->onlineChat($request, $consultation);
        }

        $user = $request->user();
        $this->ensureAvatar($consultation->bidan);

        if ($user === null) {
            abort_unless(
                in_array(
                    (int) $consultation->getKey(),
                    array_map('intval', $request->session()->get(Consultation::VISITOR_SESSION_KEY, [])),
                    true,
                ),
                404,
            );
        } else {
            $this->authorize('view', $consultation);
            $consultation->messages()
                ->where('recipient_user_id', $user->getKey())
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $user->unreadNotifications
                ->filter(fn ($notification): bool => (int) ($notification->data['consultation_id'] ?? 0) === $consultation->getKey())
                ->each(fn ($notification) => $notification->markAsRead());
        }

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
        $canRespond = $user?->can('respond', $consultation) ?? false;
        $canRequestSchedule = $user?->can('requestSchedule', $consultation) ?? (
            $user === null
            && in_array($consultation->status, [Consultation::STATUS_PENDING, Consultation::STATUS_ACCEPTED], true)
            && ! $consultation->schedules()->whereIn('status', ['pending', 'confirmed'])->exists()
        );
        $canMessage = $user?->can('sendMessage', $consultation) ?? (
            $user === null
            && ! in_array($consultation->status, [Consultation::STATUS_COMPLETED, Consultation::STATUS_DECLINED], true)
        );
        $availableSlots = $canRespond || $canRequestSchedule
            ? ConsultationAvailabilitySlot::query()
                ->where('bidan_id', $consultation->bidan_id)
                ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->get()
            : collect();

        return view('consultations.offline-show', compact(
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

    private function onlineMidwivesQuery(Request $request): Builder
    {
        $search = trim((string) $request->string('q'));
        $query = Bidan::query()->with('user')->aktif()->whereNotNull('user_id');

        if ($search !== '') {
            $query->where(function (Builder $bidanQuery) use ($search): void {
                $bidanQuery
                    ->where('nama_bidan', 'like', '%'.$search.'%')
                    ->orWhere('tempat_praktik', 'like', '%'.$search.'%')
                    ->orWhere('catatan', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('nama_bidan');
    }

    private function consultationsForVisitor(Request $request): Builder
    {
        $user = $request->user();
        $query = Consultation::query();

        if ($user === null) {
            $visitorIds = array_map(
                'intval',
                $request->session()->get(Consultation::VISITOR_SESSION_KEY, []),
            );
            $query->whereIn('id', $visitorIds);
        } elseif ($user->isBidan()) {
            $query->where('bidan_id', $user->bidan?->getKey() ?? 0);
        } elseif ($user->isKeluarga()) {
            $query->where('family_user_id', $user->getKey());
        } elseif (! $user->isAdmin()) {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    private function availableBalitas(Request $request): Collection
    {
        $user = $request->user();

        return $user === null
            ? Balita::query()->orderBy('nama_anak')->get()
            : $user->balitas()->orderBy('nama_anak')->get();
    }

    private function availableIbuHamils(Request $request): Collection
    {
        $user = $request->user();

        return $user === null
            ? IbuHamil::query()->orderBy('nama_ibu')->get()
            : $user->ibuHamils()->orderBy('nama_ibu')->get();
    }

    private function isVisitorOwner(Request $request, Consultation $consultation): bool
    {
        if ($request->user() !== null) {
            return false;
        }

        return in_array(
            (int) $consultation->getKey(),
            array_map('intval', $request->session()->get(Consultation::VISITOR_SESSION_KEY, [])),
            true,
        );
    }

    private function ensureConsultationOwner(Request $request, Consultation $consultation): void
    {
        $user = $request->user();
        if ($user === null) {
            abort_unless($this->isVisitorOwner($request, $consultation), 404);

            return;
        }

        $this->authorize('view', $consultation);
    }

    private function ensureAvatar(Bidan $bidan): void
    {
        if ($bidan->foto !== null && Storage::disk('public')->exists($bidan->foto)) {
            return;
        }

        $result = $this->avatarGenerator->generate($bidan);

        if ($result['success'] && $result['path'] !== null) {
            $bidan->forceFill(['foto' => $result['path']])->save();
        }
    }
}
