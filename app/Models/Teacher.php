<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'specialization',
        'bio',
        'qualification',
        'experience_years',
        'certificate'
    ];

    /**
     * Get the user that owns the teacher.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the schedules for the teacher.
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Get the courses for the teacher.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'schedules')
                    ->withPivot('date', 'start_time', 'end_time')
                    ->withTimestamps();
    }

    /**
     * Get the scores given by the teacher.
     */
    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    /**
     * Get the schedule requests for the teacher.
     */
    public function scheduleRequests()
    {
        return $this->hasMany(ScheduleRequest::class);
    }

    /**
     * Get upcoming schedules
     */
    public function upcomingSchedules()
    {
        return $this->schedules()
                    ->with('course')
                    ->where('date', '>=', now()->toDateString())
                    ->orderBy('date')
                    ->orderBy('start_time');
    }

    /**
     * Get today's schedules
     */
    public function todaySchedules()
    {
        return $this->schedules()
                    ->with('course')
                    ->whereDate('date', now()->toDateString())
                    ->orderBy('start_time');
    }

    /**
     * Get teacher's rating
     */
    public function getRatingAttribute()
    {
        $reviews = CourseReview::whereIn('course_id', function($query) {
            $query->select('course_id')
                  ->from('schedules')
                  ->where('teacher_id', $this->id);
        })->avg('rating');
        
        return $reviews ? round($reviews, 1) : 0;
    }

    /**
     * Get total students taught
     */
    public function getTotalStudentsAttribute()
    {
        return Enrollment::whereIn('course_id', function($query) {
            $query->select('course_id')
                  ->from('schedules')
                  ->where('teacher_id', $this->id);
        })->distinct('student_id')->count('student_id');
    }

    /**
     * Get teacher's full name
     */
    public function getFullNameAttribute()
    {
        return $this->user->name;
    }
}