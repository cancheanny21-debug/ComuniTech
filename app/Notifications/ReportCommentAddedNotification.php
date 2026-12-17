<?php

namespace App\Notifications;

use App\Models\Report;
use App\Models\ReportComment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportCommentAddedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Report $report,
        public ReportComment $comment
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Nueva observación en tu reporte',
            'message' => "{$this->comment->user->name} comentó en el reporte {$this->report->code}: \"" . str($this->comment->body)->limit(80) . '"',
            'report_id' => $this->report->id,
            'report_code' => $this->report->code,
            'type' => 'comment_added',
            'url' => route('reports.show', $this->report),
        ];
    }
}
