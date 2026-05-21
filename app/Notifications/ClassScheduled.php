<?php

namespace App\Notifications;

use App\Models\OnlineClass;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ClassScheduled extends Notification
{
    use Queueable;

    protected $class;

    /**
     * Create a new notification instance.
     */
    public function __construct(OnlineClass $class)
    {
        $this->class = $class;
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
        $dateStr = $this->class->scheduled_at->format('M d, Y h:i A');
        $subjectName = $this->class->subject ? $this->class->subject->name : 'General';
        return [
            'type' => 'class_scheduled',
            'message' => "New online class: '{$this->class->title}' in {$subjectName} scheduled for {$dateStr}.",
            'url' => route('student.classes.index'),
        ];
    }
}
