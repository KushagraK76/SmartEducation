<?php

namespace App\Notifications;

use App\Models\Quiz;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuizAssigned extends Notification
{
    use Queueable;

    protected $quiz;

    /**
     * Create a new notification instance.
     */
    public function __construct(Quiz $quiz)
    {
        $this->quiz = $quiz;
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
        $subjectName = $this->quiz->subject ? $this->quiz->subject->name : 'General';
        return [
            'type' => 'quiz_assigned',
            'message' => "New quiz: '{$this->quiz->title}' assigned in {$subjectName}.",
            'url' => route('student.quizzes.show', $this->quiz->id),
        ];
    }
}
