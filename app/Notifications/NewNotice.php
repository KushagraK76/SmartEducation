<?php

namespace App\Notifications;

use App\Models\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewNotice extends Notification
{
    use Queueable;

    protected $notice;

    /**
     * Create a new notification instance.
     */
    public function __construct(Notice $notice)
    {
        $this->notice = $notice;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $url = route('student.notices.index');
        if ($notifiable->role === 'educator') {
            $url = route('educator.dashboard');
        } elseif ($notifiable->role === 'admin') {
            $url = route('admin.dashboard');
        }

        return [
            'type' => 'new_notice',
            'message' => "New announcement posted: '{$this->notice->title}'.",
            'url' => $url,
        ];
    }
}
