@extends('layouts.header')

@section('title', 'Đăng ký - EDUKHAITRI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Đăng ký tài khoản</h2>
                <p>Tham gia cùng EDUKHAITRI</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="name">Họ và tên</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <input type="password" name="password" id="password" required class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Xác nhận mật khẩu</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="role">Vai trò</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="student">Học viên</option>
                        <option value="teacher">Giảng viên</option>
                    </select>
                </div>

                <button type="submit" class="btn-auth">Đăng ký</button>

                <div class="auth-links">
                    <a href="{{ route('login') }}">Đã có tài khoản? Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@include('layouts.footer')