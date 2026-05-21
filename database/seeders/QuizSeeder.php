<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $educator = User::where('email', 'educator@demo.com')->first();
        if (!$educator) {
            return;
        }

        $math = Subject::where('name', 'Math')->first();
        $physics = Subject::where('name', 'Physics')->first();

        // 1. Math Quiz
        if ($math) {
            $quiz1 = Quiz::firstOrCreate(
                [
                    'educator_id' => $educator->id,
                    'subject_id' => $math->id,
                    'title' => 'Math Fundamentals',
                ],
                [
                    'time_limit' => 30,
                    'deadline' => now()->addDays(7),
                    'display_mode' => 'all',
                ]
            );

            // Add Questions
            $q1Data = [
                [
                    'question_text' => 'What is 15% of 200?',
                    'option_a' => '15',
                    'option_b' => '30',
                    'option_c' => '45',
                    'option_d' => '60',
                    'correct_option' => 'b',
                    'marks' => 2,
                ],
                [
                    'question_text' => 'Solve for x: 3x - 7 = 14',
                    'option_a' => 'x = 5',
                    'option_b' => 'x = 6',
                    'option_c' => 'x = 7',
                    'option_d' => 'x = 8',
                    'correct_option' => 'c',
                    'marks' => 3,
                ],
                [
                    'question_text' => 'What is the square root of 144?',
                    'option_a' => '10',
                    'option_b' => '11',
                    'option_c' => '12',
                    'option_d' => '13',
                    'correct_option' => 'c',
                    'marks' => 2,
                ]
            ];

            foreach ($q1Data as $q) {
                Question::firstOrCreate(
                    [
                        'quiz_id' => $quiz1->id,
                        'question_text' => $q['question_text'],
                    ],
                    $q
                );
            }
        }

        // 2. Physics Quiz
        if ($physics) {
            $quiz2 = Quiz::firstOrCreate(
                [
                    'educator_id' => $educator->id,
                    'subject_id' => $physics->id,
                    'title' => 'Basic Physics',
                ],
                [
                    'time_limit' => 20,
                    'deadline' => now()->addDays(5),
                    'display_mode' => 'single',
                ]
            );

            $q2Data = [
                [
                    'question_text' => 'What is the SI unit of force?',
                    'option_a' => 'Joule',
                    'option_b' => 'Newton',
                    'option_c' => 'Watt',
                    'option_d' => 'Pascal',
                    'correct_option' => 'b',
                    'marks' => 2,
                ],
                [
                    'question_text' => 'What is the acceleration due to gravity on Earth?',
                    'option_a' => '8.9 m/s²',
                    'option_b' => '9.8 m/s²',
                    'option_c' => '10.5 m/s²',
                    'option_d' => '9.5 m/s²',
                    'correct_option' => 'b',
                    'marks' => 2,
                ],
                [
                    'question_text' => 'Which of the following is a scalar quantity?',
                    'option_a' => 'Velocity',
                    'option_b' => 'Acceleration',
                    'option_c' => 'Force',
                    'option_d' => 'Speed',
                    'correct_option' => 'd',
                    'marks' => 2,
                ]
            ];

            foreach ($q2Data as $q) {
                Question::firstOrCreate(
                    [
                        'quiz_id' => $quiz2->id,
                        'question_text' => $q['question_text'],
                    ],
                    $q
                );
            }
        }
    }
}
