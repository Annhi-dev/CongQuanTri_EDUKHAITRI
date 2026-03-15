@extends('layouts.header')

@section('title', $course->course_name . ' - EDUKHAITRI')
@section('meta_description', Str::limit($course->description, 160))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/course-detail.css') }}">
@endpush

@section('content')
    <section class="course-detail-header">
        <div class="container">
            <div class="course-header-content">
                <div class="course-header-info">
                    <h1>{{ $course->course_name }}</h1>
                    <div class="course-meta">
                        <span><i class="fas fa-clock"></i> {{ $course->duration }} tuần</span>
                        <span><i class="fas fa-users"></i> {{ number_format($course->enrollments_count ?? 0) }} học viên</span>
                        <span><i class="fas fa-signal"></i> {{ $course->level ?? 'Cơ bản' }}</span>
                    </div>
                    <div class="course-rating">
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($course->reviews_avg_rating ?? 0))
                                    <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= ($course->reviews_avg_rating ?? 0))
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-value">{{ number_format($course->reviews_avg_rating ?? 0, 1) }} ({{ $course->reviews_count ?? 0 }} đánh giá)</span>
                    </div>
                    <p class="course-description">{{ $course->description }}</p>
                </div>
                <div class="course-header-image">
                    <img src="{{ $course->thumbnail ?? 'https://via.placeholder.com/600x400' }}" alt="{{ $course->course_name }}">
                </div>
            </div>
        </div>
    </section>

    <section class="course-detail-content">
        <div class="container">
            <div class="course-detail-grid">
                <div class="course-main">
                    <div class="course-section">
                        <h2>Giới thiệu khóa học</h2>
                        <p>{{ $course->description }}</p>
                    </div>

                    @if($course->objectives)
                    <div class="course-section">
                        <h2>Mục tiêu khóa học</h2>
                        <ul class="course-list">
                            @foreach(explode("\n", $course->objectives) as $objective)
                                @if(trim($objective))
                                <li><i class="fas fa-check-circle"></i> {{ $objective }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($course->requirements)
                    <div class="course-section">
                        <h2>Yêu cầu</h2>
                        <ul class="course-list">
                            @foreach(explode("\n", $course->requirements) as $requirement)
                                @if(trim($requirement))
                                <li><i class="fas fa-check-circle"></i> {{ $requirement }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="course-section">
                        <h2>Lịch học</h2>
                        <div class="schedule-list">
                            @forelse($schedules ?? [] as $schedule)
                            <div class="schedule-item">
                                <div class="schedule-date">{{ \Carbon\Carbon::parse($schedule->date)->format('d/m/Y') }}</div>
                                <div class="schedule-time">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</div>
                                <div class="schedule-room">{{ $schedule->room ?? 'Online' }}</div>
                                <div class="schedule-teacher">{{ $schedule->teacher->user->name ?? 'Giảng viên' }}</div>
                            </div>
                            @empty
                            <p>Chưa có lịch học</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="course-section">
                        <h2>Đánh giá từ học viên</h2>
                        @forelse($course->reviews ?? [] as $review)
                        <div class="review-item">
                            <div class="review-header">
                                <img src="{{ $review->student->user->avatar_url ?? asset('images/default-avatar.png') }}" alt="{{ $review->student->user->name ?? '' }}" class="review-avatar">
                                <div class="review-info">
                                    <h4>{{ $review->student->user->name ?? 'Học viên' }}</h4>
                                    <div class="review-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <span class="review-date">{{ \Carbon\Carbon::parse($review->created_at)->format('d/m/Y') }}</span>
                            </div>
                            <p class="review-comment">{{ $review->comment }}</p>
                        </div>
                        @empty
                        <p>Chưa có đánh giá nào</p>
                        @endforelse
                    </div>
                </div>

                <div class="course-sidebar">
                    <div class="sidebar-card">
                        <div class="course-price-box">
                            <div class="price">{{ $course->price > 0 ? number_format($course->price, 0, ',', '.') . 'đ' : 'Miễn phí' }}</div>
                            @if($course->old_price)
                                <div class="old-price">{{ number_format($course->old_price, 0, ',', '.') }}đ</div>
                            @endif
                        </div>

                        @auth
                            @if($isEnrolled ?? false)
                                <button class="btn-enrolled" disabled><i class="fas fa-check"></i> Đã đăng ký</button>
                            @else
                                <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-enroll"><i class="fas fa-graduation-cap"></i> Đăng ký ngay</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-enroll"><i class="fas fa-sign-in-alt"></i> Đăng nhập để đăng ký</a>
                        @endauth

                        <div class="course-info-list">
                            <div class="info-item">
                                <i class="fas fa-clock"></i>
                                <span>Thời lượng: {{ $course->duration }} tuần</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-signal"></i>
                                <span>Trình độ: {{ $course->level ?? 'Cơ bản' }}</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-users"></i>
                                <span>Học viên: {{ number_format($course->enrollments_count ?? 0) }}</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-language"></i>
                                <span>Ngôn ngữ: Tiếng Việt</span>
                            </div>
                        </div>
                    </div>

                    @if(($relatedCourses ?? [])->count() > 0)
                    <div class="sidebar-card">
                        <h3>Khóa học liên quan</h3>
                        @foreach($relatedCourses as $related)
                        <div class="related-course">
                            <img src="{{ $related->thumbnail ?? 'https://via.placeholder.com/100x100' }}" alt="{{ $related->course_name }}">
                            <div class="related-info">
                                <h4><a href="{{ route('courses.show', $related->id) }}">{{ $related->course_name }}</a></h4>
                                <div class="related-price">{{ $related->price > 0 ? number_format($related->price, 0, ',', '.') . 'đ' : 'Miễn phí' }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@include('layouts.footer')