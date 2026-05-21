<?php

namespace App\Http\Controllers\Educator;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\User;
use App\Notifications\QuizAssigned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * List all quizzes created by this educator.
     */
    public function index()
    {
        $quizzes = Quiz::where('educator_id', Auth::id())
            ->with('subject')
            ->withCount(['questions', 'attempts'])
            ->latest()
            ->get();

        return view('educator.quizzes.index', compact('quizzes'));
    }

    /**
     * Show the form for creating a new quiz.
     */
    public function create()
    {
        $subjects = Auth::user()->educatorSubjects;

        return view('educator.quizzes.create', compact('subjects'));
    }

    /**
     * Store a newly created quiz with questions.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                          => 'required|string|max:255',
            'subject_id'                     => 'required|exists:subjects,id',
            'description'                    => 'nullable|string',
            'time_limit'                     => 'nullable|integer|min:1',
            'deadline'                       => 'nullable|date|after:now',
            'display_mode'                   => 'nullable|in:all,single',
            'questions'                      => 'required|array|min:1',
            'questions.*.question_text'      => 'required|string',
            'questions.*.option_a'           => 'required|string',
            'questions.*.option_b'           => 'required|string',
            'questions.*.option_c'           => 'required|string',
            'questions.*.option_d'           => 'required|string',
            'questions.*.correct_option'     => 'required|in:a,b,c,d',
            'questions.*.marks'              => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $quiz = Quiz::create([
                'title'        => $validated['title'],
                'subject_id'   => $validated['subject_id'],
                'educator_id'  => Auth::id(),
                'description'  => $validated['description'] ?? null,
                'time_limit'   => $validated['time_limit'] ?? null,
                'deadline'     => $validated['deadline'] ?? null,
                'display_mode' => $validated['display_mode'] ?? 'all',
            ]);

            foreach ($validated['questions'] as $questionData) {
                $quiz->questions()->create([
                    'question_text' => $questionData['question_text'],
                    'option_a'      => $questionData['option_a'],
                    'option_b'      => $questionData['option_b'],
                    'option_c'      => $questionData['option_c'],
                    'option_d'      => $questionData['option_d'],
                    'correct_option'=> $questionData['correct_option'],
                    'marks'         => $questionData['marks'] ?? 1,
                ]);
            }

            // Notify all students enrolled in this subject
            $students = User::where('role', 'student')
                ->whereHas('studentSubjects', function ($query) use ($validated) {
                    $query->where('subjects.id', $validated['subject_id']);
                })
                ->get();

            foreach ($students as $student) {
                $student->notify(new QuizAssigned($quiz));
            }
        });

        return redirect()->route('educator.quizzes.index')
            ->with('success', 'Quiz created successfully and students have been notified.');
    }

    /**
     * Display a specific quiz with its questions and attempts.
     */
    public function show(Quiz $quiz)
    {
        abort_unless($quiz->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $quiz->load([
            'questions',
            'subject',
            'attempts' => function ($query) {
                $query->with('student')->latest();
            },
        ]);

        return view('educator.quizzes.show', compact('quiz'));
    }

    /**
     * Show the form for editing a quiz.
     */
    public function edit(Quiz $quiz)
    {
        abort_unless($quiz->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $quiz->load('questions');
        $subjects = Auth::user()->educatorSubjects;

        return view('educator.quizzes.edit', compact('quiz', 'subjects'));
    }

    /**
     * Update the quiz and replace its questions.
     */
    public function update(Request $request, Quiz $quiz)
    {
        abort_unless($quiz->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $validated = $request->validate([
            'title'                          => 'required|string|max:255',
            'subject_id'                     => 'required|exists:subjects,id',
            'description'                    => 'nullable|string',
            'time_limit'                     => 'nullable|integer|min:1',
            'deadline'                       => 'nullable|date|after:now',
            'display_mode'                   => 'nullable|in:all,single',
            'questions'                      => 'required|array|min:1',
            'questions.*.question_text'      => 'required|string',
            'questions.*.option_a'           => 'required|string',
            'questions.*.option_b'           => 'required|string',
            'questions.*.option_c'           => 'required|string',
            'questions.*.option_d'           => 'required|string',
            'questions.*.correct_option'     => 'required|in:a,b,c,d',
            'questions.*.marks'              => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($quiz, $validated) {
            $quiz->update([
                'title'        => $validated['title'],
                'subject_id'   => $validated['subject_id'],
                'description'  => $validated['description'] ?? null,
                'time_limit'   => $validated['time_limit'] ?? null,
                'deadline'     => $validated['deadline'] ?? null,
                'display_mode' => $validated['display_mode'] ?? 'all',
            ]);

            // Remove old questions and create new ones
            $quiz->questions()->delete();

            foreach ($validated['questions'] as $questionData) {
                $quiz->questions()->create([
                    'question_text' => $questionData['question_text'],
                    'option_a'      => $questionData['option_a'],
                    'option_b'      => $questionData['option_b'],
                    'option_c'      => $questionData['option_c'],
                    'option_d'      => $questionData['option_d'],
                    'correct_option'=> $questionData['correct_option'],
                    'marks'         => $questionData['marks'] ?? 1,
                ]);
            }
        });

        return redirect()->route('educator.quizzes.index')
            ->with('success', 'Quiz updated successfully.');
    }

    /**
     * Delete a quiz (cascades to questions and attempts).
     */
    public function destroy(Quiz $quiz)
    {
        abort_unless($quiz->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $quiz->delete();

        return redirect()->route('educator.quizzes.index')
            ->with('success', 'Quiz deleted successfully.');
    }
}
