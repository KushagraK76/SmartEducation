<?php

namespace App\Notifications;

use App\Models\Doubt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DoubtAnswered extends Notification
{
    use Queueable;

    protected $doubt;

    /**
     * Create a new notification instance.
     */
    public function __construct(Doubt $doubt)
    {
        $this->doubt = $doubt;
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
        $subjectName = $this->doubt->subject ? $this->doubt->subject->name : 'General';
        return [
            'type' => 'doubt_answered',
            'message' => "Your doubt in {$subjectName} has been answered by an educator.",
            'url' => route('student.doubts.show', $this->doubt->id),
        ];
    }
}
