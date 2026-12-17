<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AnnouncementPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public Announcement $announcement) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Nuevo aviso comunitario',
            'message' => "{$this->announcement->type->label()}: {$this->announcement->title}",
            'announcement_id' => $this->announcement->id,
            'type' => 'announcement',
            'url' => route('announcements.public.show', $this->announcement),
        ];
    }
}
