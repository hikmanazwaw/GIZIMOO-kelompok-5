<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

class ConsultationActivityNotification extends Notification
{
    public function __construct(
        public readonly string $title,
        public readonly int $consultationId,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array{title: string, consultation_id: int, url: string}
     */
    public function toDatabase(User $notifiable): array
    {
        return [
            'title' => $this->title,
            'consultation_id' => $this->consultationId,
            'url' => route('consultations.show', $this->consultationId),
        ];
    }
}
