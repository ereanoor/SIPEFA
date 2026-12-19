<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReportSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Report $report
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
        $this->report->loadMissing(['user', 'location']);

        return [
            'kind' => 'laporan_baru',
            'title' => "Laporan Baru #{$this->report->id}: {$this->report->title}",
            'message' => "{$this->report->user->name} melaporkan kerusakan {$this->report->category} di {$this->report->location->full_name}.",
            'report_id' => $this->report->id,
            'priority' => $this->report->priority,
            'sender_name' => $this->report->user->name,
            'sender_email' => $this->report->user->email,
            'action_url' => route('reports.show', $this->report),
        ];
    }
}
