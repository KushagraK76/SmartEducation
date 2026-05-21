<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use App\Models\Notice;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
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

        // 1. Global Notice
        Notice::firstOrCreate(
            [
                'posted_by' => $educator->id,
                'title' => 'Welcome to EduSmart Portal!',
            ],
            [
                'subject_id' => null,
                'message' => 'Hello Students! Welcome to the new EduSmart Web Platform. Here you can attend online classes, attempt quizzes, ask doubts, and view notices. Keep checking this space for updates.',
            ]
        );

        // 2. Math Notice
        if ($math) {
            Notice::firstOrCreate(
                [
                    'posted_by' => $educator->id,
                    'title' => 'Math Midterm Exam Schedule',
                ],
                [
                    'subject_id' => $math->id,
                    'message' => 'The Midterm Examination for Math will be conducted next Friday. The quiz will cover Algebra Basics and Fractions. Please prepare accordingly.',
                ]
            );
        }

        // 3. Physics Notice
        if ($physics) {
            Notice::firstOrCreate(
                [
                    'posted_by' => $educator->id,
                    'title' => 'Physics Lab Assignment submission guidelines',
                ],
                [
                    'subject_id' => $physics->id,
                    'message' => 'All students are requested to submit their Physics lab report on Newton\'s laws by this weekend. PDF format is preferred for uploads.',
                ]
            );
        }
    }
}
