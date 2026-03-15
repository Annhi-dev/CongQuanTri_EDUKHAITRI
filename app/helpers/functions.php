<?php

use App\Models\Course;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Enrollment;
use App\Models\CourseReview;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

if (!function_exists('getFeaturedCourses')) {
    /**
     * Lấy danh sách khóa học nổi bật
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getFeaturedCourses($limit = 6)
    {
        return Course::withCount(['enrollments as student_count' => function($query) {
                $query->select(DB::raw('count(distinct student_id)'));
            }])
            ->withAvg('reviews', 'rating')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}

if (!function_exists('getUpcomingSchedules')) {
    /**
     * Lấy lịch học sắp tới
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getUpcomingSchedules($limit = 5)
    {
        return Schedule::with(['course', 'teacher.user'])
            ->where('date', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit($limit)
            ->get();
    }
}

if (!function_exists('getCourseStats')) {
    /**
     * Lấy thống kê tổng quan về khóa học
     *
     * @return array
     */
    function getCourseStats()
    {
        $stats = [];
        
        // Tổng số khóa học đang active
        $stats['total_courses'] = Course::where('status', 'active')->count();
        
        // Tổng số học viên (dựa trên enrollments)
        $stats['total_students'] = DB::table('enrollments')
            ->distinct('student_id')
            ->count('student_id');
        
        // Tổng số giảng viên
        $stats['total_teachers'] = Teacher::count();
        
        // Tổng số enrollment (lượt đăng ký)
        $stats['total_enrollments'] = Enrollment::count();
        
        // Số lượng khóa học theo cấp độ
        $stats['courses_by_level'] = Course::where('status', 'active')
            ->select('level', DB::raw('count(*) as total'))
            ->groupBy('level')
            ->pluck('total', 'level')
            ->toArray();
        
        return $stats;
    }
}

if (!function_exists('getRecentReviews')) {
    /**
     * Lấy đánh giá gần đây
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getRecentReviews($limit = 6)
    {
        return CourseReview::with(['course', 'student.user'])
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}

if (!function_exists('getPopularCourses')) {
    /**
     * Lấy khóa học phổ biến (nhiều học viên nhất)
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getPopularCourses($limit = 4)
    {
        return Course::withCount('enrollments')
            ->withAvg('reviews', 'rating')
            ->where('status', 'active')
            ->orderBy('enrollments_count', 'desc')
            ->limit($limit)
            ->get();
    }
}

if (!function_exists('getFeaturedTeachers')) {
    /**
     * Lấy giảng viên tiêu biểu
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getFeaturedTeachers($limit = 4)
    {
        return Teacher::with('user')
            ->withCount('schedules')
            ->having('schedules_count', '>', 0)
            ->orderBy('schedules_count', 'desc')
            ->limit($limit)
            ->get();
    }
}

if (!function_exists('formatPrice')) {
    /**
     * Định dạng giá tiền
     *
     * @param float $price
     * @return string
     */
    function formatPrice($price)
    {
        if ($price == 0) {
            return 'Miễn phí';
        }
        return number_format($price, 0, ',', '.') . 'đ';
    }
}

if (!function_exists('formatDate')) {
    /**
     * Định dạng ngày tháng
     *
     * @param string|Carbon $date
     * @param string $format
     * @return string
     */
    function formatDate($date, $format = 'd/m/Y')
    {
        if (!$date) {
            return '';
        }
        
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }
        
        return $date->format($format);
    }
}

if (!function_exists('formatDateTime')) {
    /**
     * Định dạng ngày giờ
     *
     * @param string|Carbon $datetime
     * @param string $format
     * @return string
     */
    function formatDateTime($datetime, $format = 'd/m/Y H:i')
    {
        if (!$datetime) {
            return '';
        }
        
        if (is_string($datetime)) {
            $datetime = Carbon::parse($datetime);
        }
        
        return $datetime->format($format);
    }
}

if (!function_exists('getTimeAgo')) {
    /**
     * Lấy thời gian trước đây
     *
     * @param string|Carbon $date
     * @return string
     */
    function getTimeAgo($date)
    {
        if (!$date) {
            return '';
        }
        
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }
        
        return $date->diffForHumans();
    }
}

if (!function_exists('generateStudentCode')) {
    /**
     * Tạo mã học viên tự động
     *
     * @return string
     */
    function generateStudentCode()
    {
        $year = date('Y');
        $month = date('m');
        $lastStudent = Student::where('student_code', 'like', "HV{$year}{$month}%")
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
}

if (!function_exists('generateScheduleCode')) {
    /**
     * Tạo mã lịch học tự động
     *
     * @return string
     */
    function generateScheduleCode()
    {
        $date = now()->format('Ymd');
        $lastSchedule = Schedule::where('schedule_code', 'like', "SCH{$date}%")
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
}

if (!function_exists('calculateProgress')) {
    /**
     * Tính tiến độ học tập của học viên
     *
     * @param int $studentId
     * @param int $courseId
     * @return float
     */
    function calculateProgress($studentId, $courseId)
    {
        $totalSchedules = Schedule::where('course_id', $courseId)->count();
        if ($totalSchedules === 0) {
            return 0;
        }
        
        $attendedSchedules = DB::table('attendances')
            ->join('schedules', 'attendances.schedule_id', '=', 'schedules.id')
            ->where('attendances.student_id', $studentId)
            ->where('schedules.course_id', $courseId)
            ->where('attendances.status', 'present')
            ->count();
        
        return round(($attendedSchedules / $totalSchedules) * 100, 2);
    }
}

if (!function_exists('getRatingStars')) {
    /**
     * Tạo HTML sao đánh giá
     *
     * @param float $rating
     * @param int $maxStars
     * @return string
     */
    function getRatingStars($rating, $maxStars = 5)
    {
        $fullStars = floor($rating);
        $halfStar = ($rating - $fullStars) >= 0.5;
        $emptyStars = $maxStars - $fullStars - ($halfStar ? 1 : 0);
        
        $html = '';
        
        // Full stars
        for ($i = 0; $i < $fullStars; $i++) {
            $html .= '<i class="fas fa-star"></i>';
        }
        
        // Half star
        if ($halfStar) {
            $html .= '<i class="fas fa-star-half-alt"></i>';
        }
        
        // Empty stars
        for ($i = 0; $i < $emptyStars; $i++) {
            $html .= '<i class="far fa-star"></i>';
        }
        
        return $html;
    }
}

if (!function_exists('getStatusBadge')) {
    /**
     * Tạo HTML badge cho trạng thái
     *
     * @param string $status
     * @return string
     */
    function getStatusBadge($status)
    {
        $badges = [
            'active' => '<span class="badge bg-success">Hoạt động</span>',
            'inactive' => '<span class="badge bg-secondary">Không hoạt động</span>',
            'pending' => '<span class="badge bg-warning">Chờ duyệt</span>',
            'approved' => '<span class="badge bg-success">Đã duyệt</span>',
            'rejected' => '<span class="badge bg-danger">Từ chối</span>',
            'scheduled' => '<span class="badge bg-info">Đã lên lịch</span>',
            'ongoing' => '<span class="badge bg-primary">Đang diễn ra</span>',
            'completed' => '<span class="badge bg-success">Hoàn thành</span>',
            'cancelled' => '<span class="badge bg-danger">Đã hủy</span>',
            'present' => '<span class="badge bg-success">Có mặt</span>',
            'absent' => '<span class="badge bg-danger">Vắng mặt</span>',
            'late' => '<span class="badge bg-warning">Đi trễ</span>',
        ];
        
        return $badges[$status] ?? '<span class="badge bg-secondary">' . $status . '</span>';
    }
}

if (!function_exists('getLevelLabel')) {
    /**
     * Lấy nhãn cho cấp độ khóa học
     *
     * @param string $level
     * @return string
     */
    function getLevelLabel($level)
    {
        $levels = [
            'beginner' => 'Cơ bản',
            'intermediate' => 'Trung cấp',
            'advanced' => 'Nâng cao',
        ];
        
        return $levels[$level] ?? $level;
    }
}

if (!function_exists('getLevelBadge')) {
    /**
     * Tạo HTML badge cho cấp độ khóa học
     *
     * @param string $level
     * @return string
     */
    function getLevelBadge($level)
    {
        $badges = [
            'beginner' => '<span class="badge bg-success">Cơ bản</span>',
            'intermediate' => '<span class="badge bg-warning">Trung cấp</span>',
            'advanced' => '<span class="badge bg-danger">Nâng cao</span>',
        ];
        
        return $badges[$level] ?? '<span class="badge bg-secondary">' . $level . '</span>';
    }
}

if (!function_exists('getRoleLabel')) {
    /**
     * Lấy nhãn cho vai trò người dùng
     *
     * @param string $role
     * @return string
     */
    function getRoleLabel($role)
    {
        $roles = [
            'admin' => 'Quản trị viên',
            'teacher' => 'Giảng viên',
            'student' => 'Học viên',
        ];
        
        return $roles[$role] ?? $role;
    }
}

if (!function_exists('getRoleBadge')) {
    /**
     * Tạo HTML badge cho vai trò người dùng
     *
     * @param string $role
     * @return string
     */
    function getRoleBadge($role)
    {
        $badges = [
            'admin' => '<span class="badge bg-danger">Admin</span>',
            'teacher' => '<span class="badge bg-primary">Giảng viên</span>',
            'student' => '<span class="badge bg-success">Học viên</span>',
        ];
        
        return $badges[$role] ?? '<span class="badge bg-secondary">' . $role . '</span>';
    }
}

if (!function_exists('getLetterGrade')) {
    /**
     * Lấy điểm chữ từ điểm số
     *
     * @param float $score
     * @return string
     */
    function getLetterGrade($score)
    {
        if ($score >= 9.0) return 'A+';
        if ($score >= 8.5) return 'A';
        if ($score >= 8.0) return 'B+';
        if ($score >= 7.0) return 'B';
        if ($score >= 6.5) return 'C+';
        if ($score >= 5.5) return 'C';
        if ($score >= 5.0) return 'D+';
        if ($score >= 4.0) return 'D';
        return 'F';
    }
}

if (!function_exists('getGradeColor')) {
    /**
     * Lấy màu sắc cho điểm
     *
     * @param float $score
     * @return string
     */
    function getGradeColor($score)
    {
        if ($score >= 8.5) return 'success';
        if ($score >= 7.0) return 'primary';
        if ($score >= 5.0) return 'warning';
        return 'danger';
    }
}

if (!function_exists('truncateText')) {
    /**
     * Cắt ngắn văn bản
     *
     * @param string $text
     * @param int $length
     * @param string $suffix
     * @return string
     */
    function truncateText($text, $length = 100, $suffix = '...')
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        
        return substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('slugify')) {
    /**
     * Tạo slug từ chuỗi
     *
     * @param string $text
     * @return string
     */
    function slugify($text)
    {
        // Chuyển đổi tiếng Việt không dấu
        $text = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $text);
        $text = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $text);
        $text = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $text);
        $text = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $text);
        $text = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $text);
        $text = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $text);
        $text = preg_replace("/(đ)/", 'd', $text);
        
        // Xóa ký tự đặc biệt
        $text = preg_replace('/[^a-zA-Z0-9\s]/', '', $text);
        
        // Thay thế khoảng trắng bằng dấu gạch ngang
        $text = preg_replace('/\s+/', '-', $text);
        
        // Chuyển sang chữ thường
        $text = strtolower($text);
        
        return $text;
    }
}

if (!function_exists('getAvatarUrl')) {
    /**
     * Lấy URL avatar
     *
     * @param string|null $avatar
     * @param string $name
     * @return string
     */
    function getAvatarUrl($avatar = null, $name = 'User')
    {
        if ($avatar) {
            return asset('storage/avatars/' . $avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&color=7F9CF5&background=EBF4FF';
    }
}

if (!function_exists('isActiveRoute')) {
    /**
     * Kiểm tra route hiện tại có đang active không
     *
     * @param string|array $routes
     * @param string $output
     * @return string
     */
    function isActiveRoute($routes, $output = 'active')
    {
        if (is_array($routes)) {
            foreach ($routes as $route) {
                if (request()->routeIs($route)) {
                    return $output;
                }
            }
        } else {
            if (request()->routeIs($routes)) {
                return $output;
            }
        }
        
        return '';
    }
}

if (!function_exists('getYouTubeEmbedUrl')) {
    /**
     * Lấy URL nhúng từ YouTube link
     *
     * @param string $url
     * @return string|null
     */
    function getYouTubeEmbedUrl($url)
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
        
        if (preg_match($pattern, $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }
        
        return null;
    }
}

if (!function_exists('getFileIcon')) {
    /**
     * Lấy icon cho file dựa trên extension
     *
     * @param string $extension
     * @return string
     */
    function getFileIcon($extension)
    {
        $icons = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'xls' => 'fa-file-excel',
            'xlsx' => 'fa-file-excel',
            'ppt' => 'fa-file-powerpoint',
            'pptx' => 'fa-file-powerpoint',
            'jpg' => 'fa-file-image',
            'jpeg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'gif' => 'fa-file-image',
            'mp4' => 'fa-file-video',
            'mp3' => 'fa-file-audio',
            'zip' => 'fa-file-archive',
            'rar' => 'fa-file-archive',
        ];
        
        return $icons[strtolower($extension)] ?? 'fa-file';
    }
}

if (!function_exists('formatFileSize')) {
    /**
     * Định dạng kích thước file
     *
     * @param int $bytes
     * @return string
     */
    function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

if (!function_exists('getDaysOfWeek')) {
    /**
     * Lấy danh sách các ngày trong tuần
     *
     * @return array
     */
    function getDaysOfWeek()
    {
        return [
            'Monday' => 'Thứ 2',
            'Tuesday' => 'Thứ 3',
            'Wednesday' => 'Thứ 4',
            'Thursday' => 'Thứ 5',
            'Friday' => 'Thứ 6',
            'Saturday' => 'Thứ 7',
            'Sunday' => 'Chủ nhật',
        ];
    }
}

if (!function_exists('getMonths')) {
    /**
     * Lấy danh sách các tháng
     *
     * @return array
     */
    function getMonths()
    {
        return [
            1 => 'Tháng 1',
            2 => 'Tháng 2',
            3 => 'Tháng 3',
            4 => 'Tháng 4',
            5 => 'Tháng 5',
            6 => 'Tháng 6',
            7 => 'Tháng 7',
            8 => 'Tháng 8',
            9 => 'Tháng 9',
            10 => 'Tháng 10',
            11 => 'Tháng 11',
            12 => 'Tháng 12',
        ];
    }
}

if (!function_exists('sendNotification')) {
    /**
     * Gửi thông báo
     *
     * @param int $userId
     * @param string $type
     * @param string $message
     * @param array $data
     * @return void
     */
    function sendNotification($userId, $type, $message, $data = [])
    {
        // Logic gửi thông báo (có thể lưu vào database notifications)
        // Hoặc gửi email, SMS, push notification...
    }
}

if (!function_exists('logActivity')) {
    /**
     * Ghi log hoạt động
     *
     * @param string $action
     * @param string $description
     * @param array $properties
     * @return void
     */
    function logActivity($action, $description, $properties = [])
    {
        // Logic ghi log hoạt động
        // Có thể lưu vào bảng activity_logs
    }
}

// Thêm functions vào autoload
if (!function_exists('dd2')) {
    /**
     * Debug helper tương tự dd() nhưng không dừng execution
     */
    function dd2(...$vars)
    {
        foreach ($vars as $var) {
            dump($var);
        }
    }
}