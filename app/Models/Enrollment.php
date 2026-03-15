<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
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
        'status',
        'enrolled_at',
        'completed_at',
        'progress',
        'note'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'progress' => 'integer',
    ];

    /**
     * Get the student that owns the enrollment.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course that owns the enrollment.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the scores for the enrollment.
     */
    public function scores()
    {
        return $this->hasMany(Score::class, 'student_id', 'student_id')
                    ->where('course_id', $this->course_id);
    }

    /**
     * Get attendances for this enrollment
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'student_id')
                    ->whereIn('schedule_id', function($query) {
                        $query->select('id')
                              ->from('schedules')
                              ->where('course_id', $this->course_id);
                    });
    }

    /**
     * Mark enrollment as completed
     */
    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'progress' => 100
        ]);
    }

    /**
     * Update progress
     */
    public function updateProgress()
    {
        $totalSchedules = Schedule::where('course_id', $this->course_id)->count();
        if ($totalSchedules === 0) return;
        
        $attendedSchedules = Attendance::where('student_id', $this->student_id)
            ->whereIn('schedule_id', function($query) {
                $query->select('id')
                      ->from('schedules')
                      ->where('course_id', $this->course_id);
            })
            ->where('status', 'present')
            ->count();
        
        $progress = round(($attendedSchedules / $totalSchedules) * 100);
        
        $this->update(['progress' => $progress]);
        
        if ($progress >= 80 && $this->status === 'active') {
            // Đủ điều kiện hoàn thành
        }
    }

    /**
     * Get average score
     */
    public function getAverageScoreAttribute()
    {
        return $this->scores()->avg('score') ?: 0;
    }

    /**
     * Get attendance rate
     */
    public function getAttendanceRateAttribute()
    {
        $total = $this->attendances()->count();
        if ($total === 0) return 0;
        
        $present = $this->attendances()->where('status', 'present')->count();
        return round(($present / $total) * 100, 2);
    }

    /**
     * Scope active enrollments
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope completed enrollments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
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
}