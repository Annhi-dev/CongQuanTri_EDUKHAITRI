<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Schedule;
use App\Models\CourseReview;
use App\Models\Teacher;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Hiển thị trang chủ
     */
    public function index()
    {
        // Lấy khóa học nổi bật (6 khóa học mới nhất)
        $featuredCourses = Course::withCount(['enrollments as student_count' => function($query) {
                $query->select(DB::raw('count(distinct student_id)'));
            }])
            ->withAvg('reviews', 'rating')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Lấy lịch học sắp tới (5 lịch học gần nhất)
        $upcomingSchedules = Schedule::with(['course', 'teacher.user'])
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        // Thống kê tổng quan
        $totalCourses = Course::count();
        $totalStudents = DB::table('enrollments')->distinct('student_id')->count('student_id');
        $totalTeachers = Teacher::count();
        $totalEnrollments = Enrollment::count();

        // Lấy đánh giá gần đây
        $recentReviews = CourseReview::with(['course', 'student.user'])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Lấy danh sách giảng viên tiêu biểu
        $featuredTeachers = Teacher::with('user')
            ->withCount('courses')
            ->having('courses_count', '>', 0)
            ->orderBy('courses_count', 'desc')
            ->limit(4)
            ->get();

        return view('home.index', compact(
            'featuredCourses',
            'upcomingSchedules',
            'totalCourses',
            'totalStudents',
            'totalTeachers',
            'totalEnrollments',
            'recentReviews',
            'featuredTeachers'
        ));
    }

    /**
     * Tìm kiếm khóa học
     */
    public function search(Request $request)
    {
        $keyword = $request->get('q');
        
        $courses = Course::where('course_name', 'like', "%{$keyword}%")
            ->orWhere('description', 'like', "%{$keyword}%")
            ->withCount('enrollments')
            ->paginate(12);

        return view('home.search', compact('courses', 'keyword'));
    }
}