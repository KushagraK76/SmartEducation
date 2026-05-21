<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Notifications\QuizSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * List quizzes available to the student, showing attempted status.
     */
    public function index(Request $request)
    {
        $student = Auth::user();
        $subjectIds = $student->studentSubjects()->pluck('subjects.id');
        $attemptedQuizIds = $student->quizAttempts()->pluck('quiz_id');

        // Quizzes not yet attempted, deadline in future or null
        $quizzes = Quiz::whereIn('subject_id', $subjectIds)
            ->whereNotIn('id', $attemptedQuizIds)
            ->where(function ($query) {
                $query->whereNull('deadline')
                      ->orWhere('deadline', '>', now());
            })
            ->with(['subject', 'educator'])
            ->withCount('questions')
            ->when($request->query('subject_id'), function ($query, $subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->latest()
            ->get();

        // Attempts history
        $attempts = QuizAttempt::where('student_id', $student->id)
            ->with(['quiz.subject', 'quiz.questions'])
            ->latest()
            ->get();

        $subjects = $student->studentSubjects;

        return view('student.quizzes.index', compact('quizzes', 'attempts', 'subjects'));
    }

    /**
     * Show quiz details (questions count, time limit, deadline).
     */
    public function show(Quiz $quiz)
    {
        $student = Auth::user();
        $subjectIds = $student->studentSubjects()->pluck('subjects.id');

        abort_unless($subjectIds->contains($quiz->subject_id), 403, 'You are not enrolled in this subject.');

        $quiz->load('subject', 'educator');
        $quiz->loadCount('questions');

        $existingAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->first();

        return view('student.quizzes.show', compact('quiz', 'existingAttempt'));
    }

    /**
     * Show the quiz attempt page with questions.
     */
    public function attempt(Quiz $quiz)
    {
        $student = Auth::user();

        // Check if already attempted
        $alreadyAttempted = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($alreadyAttempted) {
            return redirect()->route('student.quizzes.show', $quiz)
                ->with('error', 'You have already attempted this quiz.');
        }

        // Check if deadline has passed
        if ($quiz->deadline && $quiz->deadline->isPast()) {
            return redirect()->route('student.quizzes.show', $quiz)
                ->with('error', 'The deadline for this quiz has passed.');
        }

        $quiz->load('questions');

        return view('student.quizzes.attempt', compact('quiz'));
    }

    /**
     * Submit quiz answers and calculate score.
     */
    public function submit(Request $request, Quiz $quiz)
    {
        $student = Auth::user();

        // Check if already attempted
        $alreadyAttempted = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($alreadyAttempted) {
            return redirect()->route('student.quizzes.show', $quiz)
                ->with('error', 'You have already attempted this quiz.');
        }

        $validated = $request->validate([
            'answers'   => 'nullable|array',
            'answers.*' => 'nullable|in:a,b,c,d',
        ]);

        $quiz->load('questions');

        $attempt = DB::transaction(function () use ($quiz, $student, $validated) {
            $attempt = QuizAttempt::create([
                'quiz_id'      => $quiz->id,
                'student_id'   => $student->id,
                'score'        => 0,
                'submitted_at' => now(),
            ]);

            $totalScore = 0;

            foreach ($quiz->questions as $question) {
                $selectedAnswer = $validated['answers'][$question->id] ?? null;
                $isCorrect = $selectedAnswer !== null && strtolower($selectedAnswer) === strtolower($question->correct_option);

                if ($isCorrect) {
                    $totalScore += $question->marks;
                }

                QuizAnswer::create([
                    'attempt_id'      => $attempt->id,
                    'question_id'     => $question->id,
                    'selected_option' => $selectedAnswer,
                ]);
            }

            $attempt->update(['score' => $totalScore]);

            return $attempt;
        });

        // Notify the educator who created the quiz
        $quiz->educator->notify(new QuizSubmitted($attempt));

        return redirect()->route('student.quizzes.index')
            ->with('success', 'Quiz submitted successfully! Your score has been recorded.');
    }

    /**
     * Show the result of a quiz attempt.
     */
    public function result(Quiz $quiz, QuizAttempt $attempt)
    {
        abort_unless($attempt->student_id === Auth::id() || Auth::user()->role === 'educator', 403, 'Unauthorized access.');
        abort_unless($attempt->quiz_id === $quiz->id, 404, 'Attempt does not belong to this quiz.');

        $attempt->load([
            'answers' => function ($query) {
                $query->with('question');
            },
        ]);

        $quiz->load(['subject', 'questions']);

        return view('student.quizzes.result', compact('quiz', 'attempt'));
    }
}
