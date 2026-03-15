<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'schedule_id',
        'student_id',
        'status',
        'check_in_time',
        'note'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'check_in_time' => 'datetime',
    ];

    /**
     * Get the schedule that owns the attendance.
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Get the student that owns the attendance.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the enrollment for this attendance
     */
    public function enrollment()
    {
        return $this->hasOneThrough(
            Enrollment::class,
            Schedule::class,
            'id',
            'course_id',
            'schedule_id',
            'course_id'
        )->where('student_id', $this->student_id);
    }

    /**
     * Scope present
     */
    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope absent
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Scope late
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    /**
     * Scope by date
     */
    public function scopeOnDate($query, $date)
    {
        return $query->whereHas('schedule', function($q) use ($date) {
            $q->whereDate('date', $date);
        });
    }

    /**
     * Mark as present
     */
    public function markAsPresent()
    {
        $this->update([
            'status' => 'present',
            'check_in_time' => now()
        ]);
    }

    /**
     * Mark as absent
     */
    public function markAsAbsent()
    {
        $this->update(['status' => 'absent']);
    }

    /**
     * Mark as late
     */
    public function markAsLate()
    {
        $this->update([
            'status' => 'late',
            'check_in_time' => now()
        ]);
    }

    /**
     * Get status color
     */
    public function getStatusColorAttribute()
    {
        return [
            'present' => 'success',
            'absent' => 'danger',
            'late' => 'warning'
        ][$this->status] ?? 'secondary';
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return [
            'present' => 'Có mặt',
            'absent' => 'Vắng mặt',
            'late' => 'Đi trễ'
        ][$this->status] ?? $this->status;
    }
}