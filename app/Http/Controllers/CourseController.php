<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CourseReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    /**
     * Hiển thị danh sách khóa học
     */
    public function index(Request $request)
    {
        $query = Course::query();
        
        // Lọc theo danh mục (nếu có)
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }
        
        // Lọc theo mức giá
        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        // Sắp xếp
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->withCount('enrollments')->orderBy('enrollments_count', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $courses = $query->withCount('enrollments')
            ->withAvg('reviews', 'rating')
            ->paginate(12)
            ->withQueryString();
            
        // Lấy danh sách danh mục cho filter
        $categories = Course::select('category')->distinct()->pluck('category');
            
        return view('courses.index', compact('courses', 'categories'));
    }

    /**
     * Hiển thị chi tiết khóa học
     */
    public function show($id)
    {
        $course = Course::with(['reviews' => function($query) {
                $query->with('student.user')
                    ->orderBy('created_at', 'desc')
                    ->limit(10);
            }])
            ->withCount('enrollments')
            ->withAvg('reviews', 'rating')
            ->findOrFail($id);
            
        // Lấy lịch học của khóa học
        $schedules = $course->schedules()
            ->with('teacher.user')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();
            
        // Kiểm tra user đã đăng ký khóa học chưa
        $isEnrolled = false;
        if (Auth::check() && Auth::user()->student) {
            $isEnrolled = Enrollment::where('student_id', Auth::user()->student->id)
                ->where('course_id', $course->id)
                ->exists();
        }
        
        // Lấy khóa học liên quan
        $relatedCourses = Course::where('category', $course->category)
            ->where('id', '!=', $course->id)
            ->withCount('enrollments')
            ->limit(4)
            ->get();
            
        return view('courses.show', compact('course', 'schedules', 'isEnrolled', 'relatedCourses'));
    }

    /**
     * Đăng ký khóa học
     */
    public function enroll($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đăng ký khóa học');
        }
        
        $user = Auth::user();
        
        if (!$user->student) {
            return back()->with('error', 'Bạn cần hoàn tất thông tin học viên trước khi đăng ký');
        }
        
        $course = Course::findOrFail($id);
        
        // Kiểm tra đã đăng ký chưa
        $existingEnrollment = Enrollment::where('student_id', $user->student->id)
            ->where('course_id', $course->id)
            ->first();
            
        if ($existingEnrollment) {
            return back()->with('error', 'Bạn đã đăng ký khóa học này rồi');
        }
        
        // Tạo đăng ký mới
        Enrollment::create([
            'student_id' => $user->student->id,
            'course_id' => $course->id,
            'status' => 'active'
        ]);
        
        return redirect()->route('courses.show', $course->id)
            ->with('success', 'Đăng ký khóa học thành công!');
    }

    /**
     * Đánh giá khóa học
     */
    public function review(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000'
        ]);
        
        $user = Auth::user();
        
        if (!$user->student) {
            return back()->with('error', 'Chỉ học viên mới được đánh giá');
        }
        
        // Kiểm tra đã đăng ký khóa học chưa
        $enrollment = Enrollment::where('student_id', $user->student->id)
            ->where('course_id', $id)
            ->first();
            
        if (!$enrollment) {
            return back()->with('error', 'Bạn cần đăng ký khóa học để được đánh giá');
        }
        
        // Kiểm tra đã đánh giá chưa
        $existingReview = CourseReview::where('student_id', $user->student->id)
            ->where('course_id', $id)
            ->first();
            
        if ($existingReview) {
            return back()->with('error', 'Bạn đã đánh giá khóa học này rồi');
        }
        
        // Tạo đánh giá mới
        CourseReview::create([
            'student_id' => $user->student->id,
            'course_id' => $id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);
        
        return back()->with('success', 'Cảm ơn bạn đã đánh giá khóa học!');
    }
}