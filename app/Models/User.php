<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'grade',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Subjects this educator teaches.
     */
    public function educatorSubjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'educator_subjects', 'educator_id');
    }

    /**
     * Subjects this student is enrolled in.
     */
    public function studentSubjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'student_subjects', 'student_id');
    }

    /**
     * Quizzes created by this educator.
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'educator_id');
    }

    /**
     * Quiz attempts made by this student.
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }

    /**
     * Doubts raised by this student.
     */
    public function doubts(): HasMany
    {
        return $this->hasMany(Doubt::class, 'student_id');
    }

    /**
     * Doubt replies given by this educator.
     */
    public function doubtReplies(): HasMany
    {
        return $this->hasMany(DoubtReply::class, 'educator_id');
    }

    /**
     * Online classes created by this educator.
     */
    public function onlineClasses(): HasMany
    {
        return $this->hasMany(OnlineClass::class, 'educator_id');
    }

    /**
     * Notices posted by this user (educator).
     */
    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class, 'posted_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Check if the user is an educator.
     */
    public function isEducator(): bool
    {
        return $this->role === 'educator';
    }

    /**
     * Check if the user is a student.
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
