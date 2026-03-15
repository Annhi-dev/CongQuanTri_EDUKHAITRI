<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'EDUKHAITRI - Nền tảng học tập trực tuyến hàng đầu')">
    <meta name="keywords" content="@yield('meta_keywords', 'học trực tuyến, khóa học online, giáo dục, đào tạo')">
    <meta name="author" content="EDUKHAITRI">
    
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'EDUKHAITRI - Nền tảng học tập trực tuyến hàng đầu')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('twitter_title', config('app.name'))">
    <meta property="twitter:description" content="@yield('twitter_description', 'EDUKHAITRI - Nền tảng học tập trực tuyến hàng đầu')">
    <meta property="twitter:image" content="@yield('twitter_image', asset('images/og-image.jpg'))">
    
    <title>@yield('title', config('app.name', 'EDUKHAITRI'))</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    @stack('styles')
</head>
<body>
    <div class="loading-spinner" id="loadingSpinner" style="display: none;">
        <div class="spinner"></div>
    </div>
    
    <header class="header" id="header">
        <nav class="nav">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <h1>EDUKHAITRI</h1>
                    <span>Học tập - Phát triển</span>
                </a>
            </div>
            
            <div class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <ul class="nav-menu" id="navMenu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a></li>
                <li><a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Khóa học</a></li>
                <li><a href="#schedule" class="scroll-link">Lịch học</a></li>
                <li><a href="#about" class="scroll-link">Giới thiệu</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Liên hệ</a></li>
                
                @auth
                    <li class="mobile-only">
                        <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    </li>
                    <li class="mobile-only">
                        <a href="{{ route('profile') }}"><i class="fas fa-user"></i> Thông tin cá nhân</a>
                    </li>
                    <li class="mobile-only">
                        <a href="{{ route('my-courses') }}"><i class="fas fa-book"></i> Khóa học của tôi</a>
                    </li>
                    <li class="mobile-only">
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
                        </form>
                    </li>
                @else
                    <li class="mobile-only">
                        <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                    </li>
                    <li class="mobile-only">
                        <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Đăng ký</a>
                    </li>
                @endauth
            </ul>
            
            <div class="auth-buttons desktop-only">
                @auth
                    <div class="user-dropdown">
                        <button class="user-dropdown-toggle">
                            <img src="{{ Auth::user()->avatar_url ?? asset('images/default-avatar.png') }}" alt="{{ Auth::user()->name }}" class="user-avatar">
                            <span class="user-name">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown-menu">
                            <a href="{{ route('dashboard') }}" class="dropdown-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                            <a href="{{ route('profile') }}" class="dropdown-item"><i class="fas fa-user"></i> Thông tin cá nhân</a>
                            <a href="{{ route('my-courses') }}" class="dropdown-item"><i class="fas fa-book"></i> Khóa học của tôi</a>
                            <a href="{{ route('settings') }}" class="dropdown-item"><i class="fas fa-cog"></i> Cài đặt</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-login"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn-register"><i class="fas fa-user-plus"></i> Đăng ký</a>
                @endauth
            </div>
        </nav>
        
        @if(isset($showSearch) && $showSearch)
        <div class="search-bar">
            <div class="container">
                <form action="{{ route('search') }}" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Tìm kiếm khóa học, giảng viên..." value="{{ request('q') }}" class="search-input" autocomplete="off" id="searchInput">
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                </form>
                <div class="search-results" id="searchResults"></div>
            </div>
        </div>
        @endif
    </header>

    @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Trang chủ</a></li>
                @foreach($breadcrumbs as $crumb)
                    @if($crumb['url'])
                        <li><a href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a></li>
                    @else
                        <li class="active">{{ $crumb['title'] }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="notification-area" id="notificationArea"></div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade-in" id="successAlert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade-in" id="errorAlert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade-in" id="warningAlert">
            <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
            <button type="button" class="close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade-in" id="infoAlert">
            <i class="fas fa-info-circle"></i> {{ session('info') }}
            <button type="button" class="close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    <main class="main-content">
        @yield('content')