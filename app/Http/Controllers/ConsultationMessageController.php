<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationMessageRequest;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Notifications\ConsultationActivityNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ConsultationMessageController extends Controller
{
    public function store(
        StoreConsultationMessageRequest $request,
        Consultation $consultation,
    ): RedirectResponse {
        $sender = $request->user();
        $consultation->loadMissing(['bidan.user', 'familyUser']);
        $recipient = $sender === null || $sender->getKey() === $consultation->family_user_id
            ? $consultation->bidan->user
            : $consultation->familyUser;

        if ($recipient === null && $sender?->isBidan() !== true) {
            return back()->with('error', 'Penerima pesan tidak memiliki akun aktif. Hubungi administrator.');
        }

        DB::transaction(function () use ($request, $consultation, $sender, $recipient): void {
            ConsultationMessage::query()->create([
                'consultation_id' => $consultation->getKey(),
                'sender_user_id' => $sender?->getKey(),
                'recipient_user_id' => $recipient?->getKey(),
                'sender_name' => $sender?->isBidan()
                    ? ($sender->bidan?->nama_bidan ?? $sender->name)
                    : ($sender?->name ?? $consultation->family_name),
                'body' => $request->validated('body'),
            ]);
        });

        $recipient?->notify(new ConsultationActivityNotification(
            'Pesan baru dalam konsultasi',
            $consultation->getKey(),
        ));

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Pesan tersimpan dan dikirim melalui GIZIMOO.');
    }
}
