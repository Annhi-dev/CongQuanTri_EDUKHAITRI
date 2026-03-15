@extends('layouts.header')

@section('title', 'Danh sách khóa học - EDUKHAITRI')
@section('meta_description', 'Khám phá các khóa học chất lượng tại EDUKHAITRI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/courses.css') }}">
@endpush

@section('content')
    <section class="courses-header">
        <div class="container">
            <h1>Khóa học</h1>
            <p>Khám phá các khóa học chất lượng từ EDUKHAITRI</p>
        </div>
    </section>

    <section class="courses-filter">
        <div class="container">
            <form action="{{ route('courses.index') }}" method="GET" class="filter-form">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Tìm kiếm khóa học..." value="{{ request('search') }}" class="filter-input">
                </div>
                <div class="filter-group">
                    <select name="level" class="filter-select">
                        <option value="">Tất cả trình độ</option>
                        <option value="beginner" {{ request('level') == 'beginner' ? 'selected' : '' }}>Cơ bản</option>
                        <option value="intermediate" {{ request('level') == 'intermediate' ? 'selected' : '' }}>Trung cấp</option>
                        <option value="advanced" {{ request('level') == 'advanced' ? 'selected' : '' }}>Nâng cao</option>
                    </select>
                </div>
                <div class="filter-group">
                    <select name="sort" class="filter-select">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Phổ biến nhất</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                    </select>
                </div>
                <button type="submit" class="filter-btn"><i class="fas fa-search"></i> Lọc</button>
            </form>
        </div>
    </section>

    <section class="courses-list">
        <div class="container">
            <div class="courses-grid">
                @forelse($courses ?? [] as $course)
                <div class="course-card">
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
                        @if($course->reviews_avg_rating)
                        <div class="course-rating">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= round($course->reviews_avg_rating))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= $course->reviews_avg_rating)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <span class="rating-value">({{ number_format($course->reviews_avg_rating, 1) }})</span>
                        </div>
                        @endif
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
                    <p>Không tìm thấy khóa học nào</p>
                </div>
                @endforelse
            </div>

            <div class="pagination">
                {{ $courses->links() ?? '' }}
            </div>
        </div>
    </section>
@endsection

@include('layouts.footer')