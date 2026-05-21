<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Educators who teach this subject.
     */
    public function educators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'educator_subjects', 'subject_id', 'educator_id');
    }

    /**
     * Students enrolled in this subject.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_subjects', 'subject_id', 'student_id');
    }

    /**
     * Quizzes for this subject.
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    /**
     * Online classes for this subject.
     */
    public function onlineClasses(): HasMany
    {
        return $this->hasMany(OnlineClass::class);
    }

    /**
     * Doubts raised for this subject.
     */
    public function doubts(): HasMany
    {
        return $this->hasMany(Doubt::class);
    }

    /**
     * Notices for this subject.
     */
    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class);
    }
}
