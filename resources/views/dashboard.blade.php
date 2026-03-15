@extends('layouts.header')

@section('title', 'Dashboard - EDUKHAITRI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
    <div class="dashboard-container">
        <div class="container">
            <h1 class="dashboard-title">Dashboard</h1>
            
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Khóa học của tôi</h3>
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="card-body">
                        <p>Bạn đang tham gia 3 khóa học</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('my-courses') }}">Xem chi tiết</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Tiến độ học tập</h3>
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="card-body">
                        <p>Hoàn thành 65% khóa học</p>
                    </div>
                    <div class="card-footer">
                        <a href="#">Xem chi tiết</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Chứng chỉ</h3>
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="card-body">
                        <p>Bạn có 2 chứng chỉ</p>
                    </div>
                    <div class="card-footer">
                        <a href="#">Xem chi tiết</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Thông báo</h3>
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="card-body">
                        <p>Bạn có 3 thông báo mới</p>
                    </div>
                    <div class="card-footer">
                        <a href="#">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@include('layouts.footer')