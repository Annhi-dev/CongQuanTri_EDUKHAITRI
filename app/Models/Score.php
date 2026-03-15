<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'course_id',
        'teacher_id',
        'score',
        'type',
        'comment',
        'graded_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'score' => 'float',
        'graded_at' => 'datetime',
    ];

    /**
     * Get the student that owns the score.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course that owns the score.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher that owns the score.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the enrollment for this score
     */
    public function enrollment()
    {
        return $this->hasOne(Enrollment::class)
            ->where('student_id', $this->student_id)
            ->where('course_id', $this->course_id);
    }

    /**
     * Scope by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope by student
     */
    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope by course
     */
    public function scopeByCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    /**
     * Get letter grade
     */
    public function getLetterGradeAttribute()
    {
        if ($this->score >= 9.0) return 'A+';
        if ($this->score >= 8.5) return 'A';
        if ($this->score >= 8.0) return 'B+';
        if ($this->score >= 7.0) return 'B';
        if ($this->score >= 6.5) return 'C+';
        if ($this->score >= 5.5) return 'C';
        if ($this->score >= 5.0) return 'D+';
        if ($this->score >= 4.0) return 'D';
        return 'F';
    }

    /**
     * Get grade color
     */
    public function getGradeColorAttribute()
    {
        if ($this->score >= 8.5) return 'success';
        if ($this->score >= 7.0) return 'info';
        if ($this->score >= 5.0) return 'warning';
        return 'danger';
    }

    /**
     * Check if passed
     */
    public function getIsPassedAttribute()
    {
        return $this->score >= 5.0;
    }

    /**
     * Get formatted score
     */
    public function getFormattedScoreAttribute()
    {
        return number_format($this->score, 1);
    }
}