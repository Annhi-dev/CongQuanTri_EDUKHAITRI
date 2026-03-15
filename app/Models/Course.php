<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'course_name',
        'description',
        'price',
        'duration',
        'level',
        'category',
        'thumbnail',
        'requirements',
        'objectives',
        'status'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'duration' => 'integer',
    ];

    /**
     * Get the enrollments for the course.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the schedules for the course.
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Get the reviews for the course.
     */
    public function reviews()
    {
        return $this->hasMany(CourseReview::class);
    }

    /**
     * Get the students enrolled in the course.
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
                    ->withPivot('status', 'created_at')
                    ->withTimestamps();
    }

    /**
     * Get the teachers teaching the course.
     */
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'schedules')
                    ->withPivot('date', 'start_time', 'end_time', 'room')
                    ->withTimestamps();
    }

    /**
     * Get active enrollments count
     */
    public function getActiveStudentsCountAttribute()
    {
        return $this->enrollments()->where('status', 'active')->count();
    }

    /**
     * Get completed students count
     */
    public function getCompletedStudentsCountAttribute()
    {
        return $this->enrollments()->where('status', 'completed')->count();
    }

    /**
     * Get average rating
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: 0;
    }

    /**
     * Get total reviews count
     */
    public function getTotalReviewsAttribute()
    {
        return $this->reviews()->count();
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', '.') . 'đ';
    }

    /**
     * Check if course is free
     */
    public function getIsFreeAttribute()
    {
        return $this->price == 0;
    }

    /**
     * Scope active courses
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope by level
     */
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Scope by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}