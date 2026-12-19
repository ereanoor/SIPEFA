<?php

namespace App\Notifications;

use App\Models\Report;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ContactPetugasNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly User $sender,
        private readonly string $channel,
        private readonly string $subject,
        private readonly string $message,
        private readonly ?string $phone = null,
        private readonly ?Report $report = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $prefix = $this->channel === 'telepon'
            ? 'Permintaan Telepon'
            : 'Pesan Chat Masuk';

        return [
            'kind' => $this->channel,
            'title' => "{$prefix}: {$this->subject}",
            'message' => $this->message,
            'channel' => $this->channel,
            'phone' => $this->phone,
            'report_id' => $this->report?->id,
            'report_title' => $this->report?->title,
            'sender_name' => $this->sender->name,
            'sender_email' => $this->sender->email,
            'action_url' => $this->report ? route('reports.show', $this->report) : null,
        ];
    }
}
