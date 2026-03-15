<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'course_id',
        'teacher_id',
        'schedule_code',
        'room',
        'date',
        'start_time',
        'end_time',
        'status',
        'max_students',
        'note'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'max_students' => 'integer',
    ];

    /**
     * Get the course that owns the schedule.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher that owns the schedule.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the attendances for the schedule.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the requests for the schedule.
     */
    public function requests()
    {
        return $this->hasMany(ScheduleRequest::class);
    }

    /**
     * Get students attended this schedule
     */
    public function attendedStudents()
    {
        return $this->belongsToMany(Student::class, 'attendances')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    /**
     * Check if schedule is ongoing
     */
    public function getIsOngoingAttribute()
    {
        $now = now();
        return $this->date->isToday() && 
               $now->between($this->start_time, $this->end_time);
    }

    /**
     * Check if schedule is completed
     */
    public function getIsCompletedAttribute()
    {
        return $this->date->isPast() || 
               ($this->date->isToday() && now()->gt($this->end_time));
    }

    /**
     * Get attendance count
     */
    public function getAttendanceCountAttribute()
    {
        return $this->attendances()->count();
    }

    /**
     * Get present count
     */
    public function getPresentCountAttribute()
    {
        return $this->attendances()->where('status', 'present')->count();
    }

    /**
     * Get absent count
     */
    public function getAbsentCountAttribute()
    {
        return $this->attendances()->where('status', 'absent')->count();
    }

    /**
     * Get late count
     */
    public function getLateCountAttribute()
    {
        return $this->attendances()->where('status', 'late')->count();
    }

    /**
     * Generate unique schedule code
     */
    public static function generateScheduleCode()
    {
        $date = now()->format('Ymd');
        $lastSchedule = self::where('schedule_code', 'like', "SCH{$date}%")
                           ->orderBy('schedule_code', 'desc')
                           ->first();
        
        if ($lastSchedule) {
            $lastNumber = intval(substr($lastSchedule->schedule_code, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return "SCH{$date}{$newNumber}";
    }

    /**
     * Scope upcoming schedules
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())
                     ->orderBy('date')
                     ->orderBy('start_time');
    }

    /**
     * Scope by date
     */
    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope by teacher
     */
    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }
}