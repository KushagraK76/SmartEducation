<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use App\Models\OnlineClass;
use Illuminate\Database\Seeder;

class OnlineClassSeeder extends Seeder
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
        $science = Subject::where('name', 'Science')->first();

        if ($math) {
            OnlineClass::firstOrCreate(
                [
                    'educator_id' => $educator->id,
                    'subject_id' => $math->id,
                    'title' => 'Algebra Basics',
                ],
                [
                    'description' => 'Introduction to basic algebraic concepts, equations, and solving for variables.',
                    'meeting_link' => 'https://meet.google.com/abc-defg-hij',
                    'scheduled_at' => now()->addDays(1)->setHour(10)->setMinute(0)->setSecond(0),
                    'duration_mins' => 45,
                ]
            );
        }

        if ($physics) {
            OnlineClass::firstOrCreate(
                [
                    'educator_id' => $educator->id,
                    'subject_id' => $physics->id,
                    'title' => 'Newton Laws of Motion',
                ],
                [
                    'description' => 'Detailed session on Newton\'s Three Laws of Motion with real-world examples.',
                    'meeting_link' => 'https://meet.google.com/klm-nopq-rst',
                    'scheduled_at' => now()->addDays(2)->setHour(14)->setMinute(30)->setSecond(0),
                    'duration_mins' => 60,
                ]
            );
        }

        if ($science) {
            OnlineClass::firstOrCreate(
                [
                    'educator_id' => $educator->id,
                    'subject_id' => $science->id,
                    'title' => 'Chemical Reactions Lab',
                ],
                [
                    'description' => 'Discussion on types of chemical reactions, balancing equations, and virtual lab demonstration.',
                    'meeting_link' => 'https://meet.google.com/uvw-xyza-bcd',
                    'scheduled_at' => now()->subDays(1)->setHour(11)->setMinute(0)->setSecond(0),
                    'duration_mins' => 45,
                ]
            );
        }
    }
}
