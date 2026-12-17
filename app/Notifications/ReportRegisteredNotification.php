<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportRegisteredNotification extends Notification
{
    use Queueable;

    public function __construct(public Report $report) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Reporte registrado exitosamente',
            'message' => "Tu reporte {$this->report->code} ({$this->report->title}) ha sido recibido y está pendiente de revisión.",
            'report_id' => $this->report->id,
            'report_code' => $this->report->code,
            'type' => 'report_registered',
            'url' => route('reports.show', $this->report),
        ];
    }
}
