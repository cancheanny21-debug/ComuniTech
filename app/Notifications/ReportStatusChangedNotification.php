<?php

namespace App\Notifications;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Report $report,
        public ReportStatus $previousStatus,
        public ReportStatus $newStatus,
        public ?string $observations = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $isResolved = $this->newStatus === ReportStatus::RESUELTO;

        return [
            'title' => $isResolved ? '¡Problema resuelto!' : 'Actualización de estado de reporte',
            'message' => "El reporte {$this->report->code} cambió de {$this->previousStatus->shortLabel()} a {$this->newStatus->label()}."
                . ($this->observations ? " Observación: {$this->observations}" : ''),
            'report_id' => $this->report->id,
            'report_code' => $this->report->code,
            'type' => $isResolved ? 'report_resolved' : 'status_changed',
            'url' => route('reports.show', $this->report),
        ];
    }
}
