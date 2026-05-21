<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 0. Create Admin
        User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 1. Create Educator
        $educator = User::firstOrCreate(
            ['email' => 'educator@demo.com'],
            [
                'name' => 'Demo Educator',
                'password' => Hash::make('password'),
                'role' => 'educator',
            ]
        );

        // Find subject IDs for Math, Science, Physics
        $subjectNames = ['Math', 'Science', 'Physics'];
        $subjectIds = Subject::whereIn('name', $subjectNames)->pluck('id')->toArray();
        $educator->educatorSubjects()->sync($subjectIds);

        // 2. Create Student
        $student = User::firstOrCreate(
            ['email' => 'student@demo.com'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('password'),
                'role' => 'student',
                'grade' => '10th',
            ]
        );
        $student->studentSubjects()->sync($subjectIds);
    }
}
