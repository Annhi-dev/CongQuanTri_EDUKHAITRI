@extends('layouts.header')

@section('title', 'EDUKHAITRI - Trang chủ')
@section('meta_description', 'EDUKHAITRI - Nền tảng học tập trực tuyến hàng đầu Việt Nam')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text animate-on-scroll">
                <h1>Chào mừng đến với <span class="highlight">EDUKHAITRI</span></h1>
                <p class="hero-description">Nền tảng học tập trực tuyến hàng đầu, giúp bạn phát triển kỹ năng và kiến thức</p>
                
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="stat-number counter" data-target="{{ $totalCourses ?? 1000 }}" data-duration="2000">0</span>
                        <span class="stat-label">Khóa học</span>
                    </div>
                    <div class="hero-stat">
                        <span class="stat-number counter" data-target="{{ $totalStudents ?? 15000 }}" data-duration="2000">0</span>
                        <span class="stat-label">Học viên</span>
                    </div>
                    <div class="hero-stat">
                        <span class="stat-number counter" data-target="{{ $totalTeachers ?? 250 }}" data-duration="2000">0</span>
                        <span class="stat-label">Giảng viên</span>
                    </div>
                </div>

                <div class="hero-buttons">
                    <a href="{{ route('courses.index') }}" class="btn-hero"><i class="fas fa-rocket"></i> Khám phá ngay</a>
                    <a href="#about" class="btn-hero-outline scroll-link"><i class="fas fa-play-circle"></i> Xem giới thiệu</a>
                </div>
            </div>

            <div class="hero-image animate-on-scroll">
                <img src="{{ asset('images/hero-image.png') }}" alt="EDUKHAITRI Hero" onerror="this.src='https://via.placeholder.com/600x400'">
                <div class="hero-shape shape-1"></div>
                <div class="hero-shape shape-2"></div>
            </div>
        </div>
        <div class="wave-divider">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="section-title animate-on-scroll">
                <span class="section-subtitle">Tại sao chọn chúng tôi?</span>
                <h2>Trải nghiệm học tập <span class="highlight">tốt nhất</span></h2>
                <p>Chúng tôi mang đến môi trường học tập hiện đại, chất lượng và hiệu quả</p>
            </div>

            <div class="features-grid">
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon"><i class="fas fa-book-open"></i></div>
                    <h3>Đa dạng khóa học</h3>
                    <p>Hơn 1000+ khóa học từ cơ bản đến nâng cao</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3>Giảng viên chất lượng</h3>
                    <p>Đội ngũ giảng viên giàu kinh nghiệm</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon"><i class="fas fa-laptop"></i></div>
                    <h3>Học mọi lúc, mọi nơi</h3>
                    <p>Hỗ trợ học trên nhiều thiết bị</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                    <h3>Chứng chỉ uy tín</h3>
                    <p>Cấp chứng chỉ sau khi hoàn thành</p>
                </div>
            </div>
        </div>
    </section>

    <section class="featured-courses">
        <div class="container">
            <div class="section-title animate-on-scroll">
                <span class="section-subtitle">Khóa học nổi bật</span>
                <h2>Khám phá <span class="highlight">khóa học</span> phổ biến</h2>
                <p>Những khóa học được nhiều học viên lựa chọn</p>
            </div>

            <div class="courses-grid">
                @forelse($featuredCourses ?? [] as $course)
                <div class="course-card animate-on-scroll">
                    <div class="course-image">
                        <img src="{{ $course->thumbnail ?? 'https://via.placeholder.com/400x200' }}" alt="{{ $course->course_name }}">
                        <span class="course-level level-{{ $course->level ?? 'beginner' }}">{{ $course->level ?? 'Cơ bản' }}</span>
                    </div>
                    <div class="course-info">
                        <h3><a href="{{ route('courses.show', $course->id) }}">{{ $course->course_name }}</a></h3>
                        <p>{{ Str::limit($course->description ?? 'Mô tả khóa học', 100) }}</p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> {{ $course->duration ?? 12 }} tuần</span>
                            <span><i class="fas fa-users"></i> {{ number_format($course->student_count ?? 0) }} học viên</span>
                        </div>
                        <div class="course-footer">
                            <div class="course-price">
                                <span class="price">{{ $course->price > 0 ? number_format($course->price, 0, ',', '.') . 'đ' : 'Miễn phí' }}</span>
                            </div>
                            <a href="{{ route('courses.show', $course->id) }}" class="btn-course">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>Chưa có khóa học nào</p>
                </div>
                @endforelse
            </div>

            <div class="view-more">
                <a href="{{ route('courses.index') }}" class="btn-view-more">Xem tất cả <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section id="schedule" class="schedule">
        <div class="container">
            <div class="section-title animate-on-scroll">
                <span class="section-subtitle">Lịch học</span>
                <h2>Lịch học <span class="highlight">sắp tới</span></h2>
                <p>Đăng ký ngay để không bỏ lỡ</p>
            </div>

            <div class="schedule-table animate-on-scroll">
                <div class="schedule-header">
                    <div>Khóa học</div>
                    <div>Ngày học</div>
                    <div>Thời gian</div>
                    <div>Phòng</div>
                    <div>Giảng viên</div>
                    <div>Đăng ký</div>
                </div>

                @forelse($upcomingSchedules ?? [] as $schedule)
                <div class="schedule-row">
                    <div><strong>{{ $schedule->course->course_name ?? 'Khóa học' }}</strong></div>
                    <div>{{ \Carbon\Carbon::parse($schedule->date)->format('d/m/Y') }}</div>
                    <div>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</div>
                    <div>{{ $schedule->room ?? 'Online' }}</div>
                    <div>{{ $schedule->teacher->user->name ?? 'Giảng viên' }}</div>
                    <div><a href="{{ route('courses.show', $schedule->course_id) }}" class="btn-schedule">Đăng ký</a></div>
                </div>
                @empty
                <div class="schedule-row">
                    <div colspan="6" class="no-data">Hiện chưa có lịch học nào</div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="statistics">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item animate-on-scroll">
                    <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="stat-number counter" data-target="15000">0</div>
                    <div class="stat-label">Học viên tốt nghiệp</div>
                </div>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="stat-number counter" data-target="250">0</div>
                    <div class="stat-label">Giảng viên</div>
                </div>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-number counter" data-target="50000">0</div>
                    <div class="stat-label">Giờ học</div>
                </div>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                    <div class="stat-number counter" data-target="25">0</div>
                    <div class="stat-label">Giải thưởng</div>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews">
        <div class="container">
            <div class="section-title animate-on-scroll">
                <span class="section-subtitle">Đánh giá</span>
                <h2>Học viên <span class="highlight">nói gì</span> về chúng tôi</h2>
                <p>Những phản hồi tích cực từ học viên</p>
            </div>

            <div class="reviews-grid">
                @forelse($recentReviews ?? [] as $review)
                <div class="review-card animate-on-scroll">
                    <div class="review-header">
                        <div class="reviewer-avatar">
                            <img src="{{ $review->student->user->avatar_url ?? asset('images/default-avatar.png') }}" alt="{{ $review->student->user->name ?? 'User' }}">
                        </div>
                        <div class="reviewer-info">
                            <h4>{{ $review->student->user->name ?? 'Học viên' }}</h4>
                            <span class="student-code">{{ $review->student->student_code ?? 'HV001' }}</span>
                        </div>
                        <div class="review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= ($review->rating ?? 5) ? '' : '-o' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="review-course">Khóa học: {{ $review->course->course_name ?? 'Khóa học' }}</p>
                    <p class="review-comment">"{{ $review->comment ?? 'Khóa học rất tuyệt vời!' }}"</p>
                    <div class="review-date">{{ \Carbon\Carbon::parse($review->created_at)->format('d/m/Y') }}</div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>Chưa có đánh giá nào</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-content animate-on-scroll">
                <h2>Bắt đầu hành trình học tập ngay hôm nay!</h2>
                <p>Tham gia cùng hơn 15,000 học viên</p>
                <div class="cta-buttons">
                    <a href="{{ route('register') }}" class="btn-cta-primary"><i class="fas fa-user-plus"></i> Đăng ký ngay</a>
                    <a href="{{ route('contact') }}" class="btn-cta-secondary"><i class="fas fa-headset"></i> Tư vấn miễn phí</a>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text animate-on-scroll">
                    <span class="section-subtitle">Về chúng tôi</span>
                    <h2>EDUKHAITRI - <span class="highlight">Học tập không giới hạn</span></h2>
                    <p>EDUKHAITRI là nền tảng giáo dục trực tuyến hàng đầu, với sứ mệnh mang đến cơ hội học tập chất lượng cao cho mọi người.</p>
                    <p>Với hơn 10 năm kinh nghiệm, chúng tôi tự hào là đối tác tin cậy của nhiều tổ chức giáo dục.</p>
                    <a href="{{ route('about') }}" class="btn-about">Tìm hiểu thêm <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="about-image animate-on-scroll">
                    <img src="{{ asset('images/about-image.png') }}" alt="Về EDUKHAITRI" onerror="this.src='https://via.placeholder.com/600x400'">
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-box animate-on-scroll">
                <div class="newsletter-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h2>Đăng ký nhận tin</h2>
                <p>Nhận thông tin về khóa học mới và ưu đãi đặc biệt</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                    @csrf
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Nhập email của bạn" required class="newsletter-input">
                        <button type="submit" class="newsletter-btn"><i class="fas fa-paper-plane"></i> Đăng ký</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/home.js') }}"></script>
@endpush

@include('layouts.footer')