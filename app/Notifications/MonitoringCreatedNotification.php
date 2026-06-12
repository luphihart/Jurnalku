<?php

namespace App\Notifications;

use App\Models\Monitoring;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MonitoringCreatedNotification extends Notification
{
    use Queueable;

    protected Monitoring $monitoring;

    public function __construct(Monitoring $monitoring)
    {
        $this->monitoring = $monitoring;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'monitoring_id' => $this->monitoring->id,
            'guru_name' => $this->monitoring->guru->user->name,
            'tanggal' => $this->monitoring->tanggal_kunjungan->format('Y-m-d'),
            'message' => 'Guru pembimbing Anda ' . $this->monitoring->guru->user->name . ' telah mencatatkan monitoring kunjungan pada tanggal ' . $this->monitoring->tanggal_kunjungan->format('d-m-Y') . '.',
            'type' => 'monitoring_created',
        ];
    }
}
