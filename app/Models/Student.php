<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'student_code',
        'birthday',
        'address',
        'phone',
        'parent_name',
        'parent_phone',
        'note'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birthday' => 'date',
    ];

    /**
     * Get the user that owns the student.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the enrollments for the student.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the courses for the student.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('status', 'created_at')
                    ->withTimestamps();
    }

    /**
     * Get the attendances for the student.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the scores for the student.
     */
    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    /**
     * Get the reviews for the student.
     */
    public function reviews()
    {
        return $this->hasMany(CourseReview::class);
    }

    /**
     * Get active enrollments
     */
    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }

    /**
     * Get completed enrollments
     */
    public function completedEnrollments()
    {
        return $this->enrollments()->where('status', 'completed');
    }

    /**
     * Generate unique student code
     */
    public static function generateStudentCode()
    {
        $year = date('Y');
        $month = date('m');
        $lastStudent = self::where('student_code', 'like', "HV{$year}{$month}%")
                          ->orderBy('student_code', 'desc')
                          ->first();
        
        if ($lastStudent) {
            $lastNumber = intval(substr($lastStudent->student_code, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return "HV{$year}{$month}{$newNumber}";
    }

    /**
     * Get total courses count
     */
    public function getTotalCoursesAttribute()
    {
        return $this->enrollments()->count();
    }

    /**
     * Get completion rate
     */
    public function getCompletionRateAttribute()
    {
        $total = $this->enrollments()->count();
        if ($total === 0) return 0;
        
        $completed = $this->enrollments()->where('status', 'completed')->count();
        return round(($completed / $total) * 100, 2);
    }
}