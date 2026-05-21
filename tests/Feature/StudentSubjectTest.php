<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentSubjectTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private array $subjects;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $this->subjects = [
            Subject::create(['name' => 'Math']),
            Subject::create(['name' => 'Science']),
            Subject::create(['name' => 'English']),
        ];
    }

    /**
     * Test student can view subjects index page.
     */
    public function test_student_can_view_subjects_index_page(): void
    {
        $response = $this->actingAs($this->student)->get(route('student.subjects.index'));

        $response->assertStatus(200);
        $response->assertSee('Manage My Subjects');
        $response->assertSee('Math');
        $response->assertSee('Science');
        $response->assertSee('English');
    }

    /**
     * Test student can update subjects successfully.
     */
    public function test_student_can_update_subjects_successfully(): void
    {
        $subjectIds = [
            $this->subjects[0]->id,
            $this->subjects[1]->id,
        ];

        $response = $this->actingAs($this->student)->post(route('student.subjects.update'), [
            'subjects' => $subjectIds,
        ]);

        $response->assertRedirect(route('student.subjects.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(2, $this->student->studentSubjects()->count());
        $this->assertTrue($this->student->studentSubjects()->pluck('subjects.id')->contains($this->subjects[0]->id));
        $this->assertTrue($this->student->studentSubjects()->pluck('subjects.id')->contains($this->subjects[1]->id));
        $this->assertFalse($this->student->studentSubjects()->pluck('subjects.id')->contains($this->subjects[2]->id));
    }

    /**
     * Test validation error when no subjects are selected.
     */
    public function test_student_cannot_update_subjects_with_empty_array(): void
    {
        $response = $this->actingAs($this->student)->post(route('student.subjects.update'), [
            'subjects' => [],
        ]);

        $response->assertSessionHasErrors('subjects');
        $this->assertEquals(0, $this->student->studentSubjects()->count());
    }
}
