<?php

namespace App\Notifications;

use App\Models\Jurnal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class JournalCreatedNotification extends Notification
{
    use Queueable;

    protected Jurnal $jurnal;

    public function __construct(Jurnal $jurnal)
    {
        $this->jurnal = $jurnal;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'jurnal_id' => $this->jurnal->id,
            'murid_name' => $this->jurnal->murid->user->name,
            'tanggal' => $this->jurnal->tanggal_kegiatan->format('Y-m-d'),
            'message' => 'Murid bimbingan Anda ' . $this->jurnal->murid->user->name . ' telah mengisi jurnal baru untuk tanggal ' . $this->jurnal->tanggal_kegiatan->format('d-m-Y') . '.',
            'type' => 'jurnal_created',
        ];
    }
}
