<?php

namespace App\Notifications;

use App\Models\QuizAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuizSubmitted extends Notification
{
    use Queueable;

    protected $attempt;

    /**
     * Create a new notification instance.
     */
    public function __construct(QuizAttempt $attempt)
    {
        $this->attempt = $attempt;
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
        $studentName = $this->attempt->student ? $this->attempt->student->name : 'A student';
        $quizTitle = $this->attempt->quiz ? $this->attempt->quiz->title : 'Quiz';
        $quizId = $this->attempt->quiz_id;
        return [
            'type' => 'quiz_submitted',
            'message' => "{$studentName} submitted quiz: '{$quizTitle}' with score {$this->attempt->score}.",
            'url' => route('educator.quizzes.show', $quizId),
        ];
    }
}
