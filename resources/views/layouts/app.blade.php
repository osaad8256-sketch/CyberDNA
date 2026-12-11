<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CyberHeritage | Smart Egypt')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @stack('styles')

    <style>
        /* ============================================================
           الأساسيات
           ============================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f5f0eb;
            color: #2d2d2d;
            min-height: 100vh;
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f0ebe6;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #c0392b;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a93226;
        }

        /* ============================================================
           خلفية متحركة
           ============================================================ */
        .bg-animated {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-animated .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(237, 203, 165, 0.08);
            animation: floatCircle 30s infinite ease-in-out;
        }

        .bg-animated .circle:nth-child(1) {
            width: 600px;
            height: 600px;
            top: -200px;
            right: -200px;
            animation-delay: 0s;
            background: rgba(237, 203, 165, 0.06);
        }
        .bg-animated .circle:nth-child(2) {
            width: 400px;
            height: 400px;
            bottom: -100px;
            left: -100px;
            animation-delay: -10s;
            background: rgba(237, 203, 165, 0.05);
        }
        .bg-animated .circle:nth-child(3) {
            width: 500px;
            height: 500px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -20s;
            background: rgba(237, 203, 165, 0.04);
        }
        .bg-animated .circle:nth-child(4) {
            width: 250px;
            height: 250px;
            top: 20%;
            right: 15%;
            animation-delay: -5s;
            background: rgba(237, 203, 165, 0.07);
        }
        .bg-animated .circle:nth-child(5) {
            width: 300px;
            height: 300px;
            bottom: 30%;
            left: 20%;
            animation-delay: -15s;
            background: rgba(237, 203, 165, 0.05);
        }

        @keyframes floatCircle {
            0%,100% { transform: translate(0,0) scale(1) rotate(0deg); }
            25% { transform: translate(50px,-30px) scale(1.05) rotate(3deg); }
            50% { transform: translate(-30px,40px) scale(0.95) rotate(-3deg); }
            75% { transform: translate(40px,20px) scale(1.02) rotate(2deg); }
        }

        /* ============================================================
           ✅ شريط إعلانات - مترجم
           ============================================================ */
        .promo-ticker {
            width: 100%;
            height: 38px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            background: linear-gradient(90deg, rgba(12,24,38,0.98), rgba(20,42,61,0.98), rgba(12,24,38,0.98));
            border-top: 1px solid rgba(255,255,255,0.08);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            color: #ffffff;
            z-index: 999;
        }

        .promo-ticker::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.06), transparent);
            pointer-events: none;
        }

        .promo-ticker-track {
            display: flex;
            align-items: center;
            width: max-content;
            white-space: nowrap;
            animation: cyberPromoTicker 100s linear infinite;
            will-change: transform;
        }

        .promo-item {
            display: inline-flex;
            align-items: center;
            padding: 0 28px;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.15px;
            line-height: 38px;
            color: rgba(255,255,255,0.92);
        }

        .promo-item strong {
            margin-right: 5px;
            font-weight: 800;
            color: #ffffff;
        }

        .promo-separator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: rgba(255,255,255,0.35);
        }

        @keyframes cyberPromoTicker {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        .promo-ticker:hover .promo-ticker-track {
            animation-play-state: paused;
        }

        /* ============================================================
           النافبار
           ============================================================ */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.04);
            padding: 8px 0;
            transition: all 0.4s ease;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 30px rgba(0,0,0,0.03);
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .navbar-custom::-webkit-scrollbar {
            display: none;
        }

        .navbar-custom.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 30px rgba(0,0,0,0.06);
            padding: 6px 0;
        }

        .navbar-custom .navbar-brand {
            font-size: 20px;
            font-weight: 900;
            color: #c0392b;
            letter-spacing: -0.5px;
            transition: all 0.3s ease;
            white-space: nowrap;
            display: inline-block;
        }
        .navbar-custom .navbar-brand:hover {
            transform: scale(1.02);
        }

        .navbar-custom .navbar-brand small {
            font-size: 10px;
            font-weight: 300;
            color: #bbb;
            margin-right: 4px;
        }

        .navbar-custom .nav-link {
            color: #555 !important;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 6px 12px !important;
            border-radius: 50px;
            font-size: 13px;
            position: relative;
            white-space: nowrap;
            display: inline-block;
        }

        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #c0392b, #e74c3c);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .navbar-custom .nav-link:hover::after,
        .navbar-custom .nav-link.active::after {
            width: 50%;
        }

        .navbar-custom .nav-link:hover {
            color: #c0392b !important;
            background: rgba(192,57,43,0.04);
        }

        .navbar-custom .nav-link.active {
            color: #c0392b !important;
            background: rgba(192,57,43,0.06);
        }

        .navbar-custom .nav-link i {
            font-size: 12px;
        }

        /* ============================================================
           ✅ أزرار اللغة - بدون سهم
           ============================================================ */
        .lang-buttons {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
            background: rgba(0,0,0,0.02);
            padding: 2px 4px;
            border-radius: 50px;
            border: 1px solid rgba(0,0,0,0.04);
            margin-right: 4px;
        }

        .lang-btn {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            color: #999;
            text-decoration: none;
            transition: all 0.3s ease;
            background: transparent;
            border: 2px solid transparent;
            cursor: pointer;
            white-space: nowrap;
        }

        .lang-btn:hover {
            color: #c0392b;
            background: rgba(192,57,43,0.04);
            transform: scale(1.05);
        }

        .lang-btn.active {
            color: #fff;
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            border-color: #c0392b;
            box-shadow: 0 2px 10px rgba(192,57,43,0.2);
        }

        .lang-btn.active:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(192,57,43,0.3);
        }

        /* ============================================================
           المحتوى الرئيسي
           ============================================================ */
        main {
            padding-top: 20px;
            min-height: 70vh;
            position: relative;
            z-index: 1;
            background: #f5f0eb;
        }

        /* ============================================================
           الأزرار
           ============================================================ */
        .btn-cyber {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            color: #fff !important;
            border: none;
            padding: 6px 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(192,57,43,0.15);
            white-space: nowrap;
        }

        .btn-cyber:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(192,57,43,0.25);
            color: #fff !important;
        }

        .btn-cyber-outline {
            background: transparent;
            color: #c0392b !important;
            border: 2px solid #c0392b;
            padding: 4px 16px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-cyber-outline:hover {
            background: #c0392b;
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(192,57,43,0.15);
        }

        .btn-cyber-sm {
            padding: 3px 12px;
            font-size: 11px;
        }

        /* ============================================================
           أنماط مساعدة
           ============================================================ */
        .text-gradient {
            background: linear-gradient(135deg, #c0392b, #e74c3c, #f39c12);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .shadow-soft {
            box-shadow: 0 4px 30px rgba(0,0,0,0.03);
        }

        .border-soft {
            border: 1px solid rgba(255,255,255,0.2);
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.02);
            transition: all 0.5s ease;
        }

        .card-glass:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.04);
            border-color: rgba(192,57,43,0.06);
        }

        .badge-cyber {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(192,57,43,0.04);
            border: 1px solid rgba(192,57,43,0.06);
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            color: #c0392b;
            transition: all 0.3s ease;
        }

        .badge-cyber .dot {
            width: 6px;
            height: 6px;
            background: #27ae60;
            border-radius: 50%;
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%,100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(0.8); }
        }

        /* ============================================================
           الفوتر
           ============================================================ */
        .footer-cyber {
            padding: 40px 0 25px;
            border-top: 1px solid rgba(0,0,0,0.04);
            margin-top: 50px;
            background: rgba(255,255,255,0.5);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .footer-cyber h6 {
            font-weight: 700;
            margin-bottom: 12px;
            color: #2d2d2d;
            font-size: 15px;
        }

        .footer-cyber a {
            color: #999;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 14px;
            display: block;
            margin-bottom: 6px;
        }

        .footer-cyber a:hover {
            color: #c0392b;
            transform: translateX(-4px);
        }

        .footer-cyber .social a {
            display: inline-block;
            margin-left: 12px;
            font-size: 18px;
            transition: all 0.3s ease;
            color: #999;
        }

        .footer-cyber .social a:hover {
            color: #c0392b !important;
            transform: translateY(-3px);
        }

        /* ============================================================
           استجابة
           ============================================================ */
        @media (max-width: 992px) {
            .navbar-custom .navbar-brand { font-size: 18px; }
            .navbar-custom .nav-link { padding: 4px 8px !important; font-size: 12px; }
            .btn-cyber, .btn-cyber-outline { padding: 4px 14px; font-size: 11px; }
            .promo-item { font-size: 12px; padding: 0 20px; }
            .promo-ticker-track { animation-duration: 60s; }
            .lang-btn { font-size: 10px; padding: 2px 8px; }
        }

        @media (max-width: 768px) {
            .navbar-custom .navbar-brand { font-size: 15px; }
            .navbar-custom .navbar-brand small { font-size: 9px; }
            .navbar-custom .nav-link { padding: 3px 6px !important; font-size: 11px; }
            .btn-cyber, .btn-cyber-outline { padding: 3px 10px; font-size: 10px; }
            .promo-ticker { height: 34px; }
            .promo-item { padding: 0 18px; font-size: 11px; line-height: 34px; }
            .promo-separator { font-size: 8px; }
            .promo-ticker-track { animation-duration: 50s; }
            .lang-btn { font-size: 9px; padding: 2px 6px; }
            .lang-buttons { gap: 2px; padding: 2px; }
        }

        @media (max-width: 576px) {
            .navbar-custom .navbar-brand { font-size: 13px; }
            .navbar-custom .navbar-brand small { font-size: 8px; }
            .navbar-custom .nav-link { padding: 2px 5px !important; font-size: 10px; }
            .navbar-custom .nav-link i { font-size: 10px; }
            .btn-cyber, .btn-cyber-outline { padding: 2px 8px; font-size: 9px; }
            .promo-ticker { height: 30px; }
            .promo-item { padding: 0 14px; font-size: 10px; line-height: 30px; }
            .promo-separator { font-size: 7px; }
            .promo-ticker-track { animation-duration: 40s; }
            .lang-btn { font-size: 8px; padding: 2px 5px; }
            .lang-buttons { gap: 2px; padding: 2px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .promo-ticker-track {
                animation: none;
                transform: none;
            }
        }
    </style>
</head>
<body>

    <!-- ===== الخلفية المتحركة ===== -->
    <div class="bg-animated">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <!-- ===== ✅ شريط إعلانات - مترجم ===== -->
    <div class="promo-ticker" dir="ltr">
        <div class="promo-ticker-track">
            <span class="promo-item">{!! __('messages.promo_1', ['name' => '<strong>CyberHeritage</strong>']) !!}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_2') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_3') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_4') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{!! __('messages.promo_5', ['dna' => '<strong>CyberDNA</strong>']) !!}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_6') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_7') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_8') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_9') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_10') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_11') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_12') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_13') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_14') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_15') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_16') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_17') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_18') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_19') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_20') }}</span>
            <span class="promo-separator">✦</span>

            <!-- ===== مكرر ===== -->
            <span class="promo-item">{!! __('messages.promo_1', ['name' => '<strong>CyberHeritage</strong>']) !!}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_2') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_3') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_4') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{!! __('messages.promo_5', ['dna' => '<strong>CyberDNA</strong>']) !!}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_6') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_7') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_8') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_9') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_10') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_11') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_12') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_13') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_14') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_15') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_16') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_17') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_18') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_19') }}</span>
            <span class="promo-separator">✦</span>

            <span class="promo-item">{{ __('messages.promo_20') }}</span>
            <span class="promo-separator">✦</span>
        </div>
    </div>

    <!-- ===== النافبار ===== -->
    <nav class="navbar navbar-custom" id="mainNav">
        <div class="container-fluid">
            <div class="d-flex align-items-center" style="flex-wrap: nowrap; overflow-x: auto; gap: 8px; -webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
                <a class="navbar-brand" href="{{ route('home') }}">
                    🗺️ CyberHeritage <small>| Smart Egypt</small>
                </a>

                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <i class="fas fa-home me-1"></i> {{ __('messages.home') }}
                </a>
                <a class="nav-link {{ request()->routeIs('attractions*') ? 'active' : '' }}" href="{{ route('attractions') }}">
                    <i class="fas fa-landmark me-1"></i> {{ __('messages.attractions') }}
                </a>
                <a class="nav-link {{ request()->routeIs('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <i class="fas fa-shopping-bag me-1"></i> {{ __('messages.shop') }}
                </a>
                <a class="nav-link {{ request()->routeIs('hotels*') ? 'active' : '' }}" href="{{ route('hotels.index') }}">
                    <i class="fas fa-hotel me-1"></i> {{ __('messages.hotels') }}
                </a>
                <a class="nav-link {{ request()->routeIs('trip-planner*') ? 'active' : '' }}" href="{{ route('trip-planner.index') }}">
                    <i class="fas fa-route me-1"></i> {{ __('messages.trip_planner') }}
                </a>
                <a class="nav-link {{ request()->routeIs('nearby*') ? 'active' : '' }}" href="{{ route('nearby.index') }}">
                    <i class="fas fa-location-dot me-1"></i> {{ __('messages.nearby') }}
                </a>
                <a class="nav-link {{ request()->routeIs('ai-chat*') ? 'active' : '' }}" href="{{ route('ai-chat.index') }}">
                    <i class="fas fa-robot me-1"></i> {{ __('messages.ai_chat') }}
                </a>
                <a class="nav-link {{ request()->routeIs('emergency*') ? 'active' : '' }}" href="{{ route('emergency.index') }}">
                    <i class="fas fa-triangle-exclamation me-1" style="color: #e74c3c;"></i> {{ __('messages.emergency') }}
                </a>

                @auth
                    <a class="nav-link {{ request()->routeIs('tickets*') ? 'active' : '' }}" href="{{ route('tickets.index') }}">
                        <i class="fas fa-ticket-alt me-1"></i> {{ __('messages.tickets') }}
                    </a>
                    <a class="nav-link {{ request()->routeIs('wallet*') ? 'active' : '' }}" href="{{ route('wallet.index') }}">
                        <i class="fas fa-wallet me-1"></i> {{ __('messages.wallet') }}
                    </a>
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-chart-pie me-1"></i> {{ __('messages.dashboard') }}
                    </a>

                    @if(Auth::user()->isAdmin())
                        <a class="nav-link" href="{{ route('admin.dashboard') }}" style="color: #f39c12 !important;">
                            <i class="fas fa-crown me-1"></i> {{ __('messages.admin') }}
                        </a>
                    @endif

                    <span style="color: #999; font-size: 12px; white-space: nowrap; flex-shrink: 0;">
                        <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline" style="flex-shrink: 0;">
                        @csrf
                        <button type="submit" class="btn btn-cyber-outline btn-cyber-sm" style="border-color: #ddd; color: #999 !important; padding: 3px 12px; font-size: 11px; flex-shrink: 0;">
                            <i class="fas fa-sign-out-alt me-1"></i> {{ __('messages.logout') }}
                        </button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> {{ __('messages.login') }}
                    </a>
                    <a class="btn btn-cyber btn-cyber-sm" href="{{ route('register') }}" style="padding: 4px 16px; font-size: 12px; flex-shrink: 0;">
                        <i class="fas fa-user-plus me-1"></i> {{ __('messages.register') }}
                    </a>
                @endauth

                <!-- ===== أزرار اللغة ===== -->
                <div class="lang-buttons">
                    <a href="{{ route('lang.switch', 'ar') }}"
                       class="lang-btn {{ app()->getLocale() == 'ar' ? 'active' : '' }}"
                       title="العربية">
                        🇪🇬 عربي
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}"
                       title="English">
                        🇬🇧 EN
                    </a>
                    <a href="{{ route('lang.switch', 'fr') }}"
                       class="lang-btn {{ app()->getLocale() == 'fr' ? 'active' : '' }}"
                       title="Français">
                        🇫🇷 FR
                    </a>
                    <a href="{{ route('lang.switch', 'de') }}"
                       class="lang-btn {{ app()->getLocale() == 'de' ? 'active' : '' }}"
                       title="Deutsch">
                        🇩🇪 DE
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <!-- ===== رسائل التنبيه ===== -->
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 16px; border: none; background: #eafaf1; color: #1a7a4a;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 16px; border: none; background: #fdedec; color: #a93226;">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('warning'))
        <div class="container mt-3">
            <div class="alert alert-warning alert-dismissible fade show" role="alert" style="border-radius: 16px; border: none; background: #fef9e7; color: #7d6608;">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- ===== المحتوى الرئيسي ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== الفوتر ===== -->
    <footer class="footer-cyber">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 style="font-weight: 900; color: #c0392b; font-size: 22px;">🗺️ CyberHeritage</h5>
                    <p style="color: #aaa; font-size: 14px; max-width: 280px; margin-top: 8px;">{{ __('messages.hero_description') }}</p>
                    <div class="social mt-2">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-md-2">
                    <h6>{{ __('messages.home') }}</h6>
                    <a href="{{ route('home') }}">{{ __('messages.home') }}</a>
                    <a href="{{ route('attractions') }}">{{ __('messages.attractions') }}</a>
                    <a href="{{ route('trip-planner.index') }}">{{ __('messages.trip_planner') }}</a>
                    <a href="{{ route('ai-chat.index') }}">{{ __('messages.ai_chat') }}</a>
                    <a href="{{ route('emergency.index') }}">{{ __('messages.emergency') }}</a>
                </div>

                <div class="col-md-2">
                    <h6>{{ __('messages.dashboard') }}</h6>
                    @auth
                        <a href="{{ route('dashboard') }}">{{ __('messages.dashboard') }}</a>
                        <a href="{{ route('tickets.index') }}">{{ __('messages.tickets') }}</a>
                        <a href="{{ route('wallet.index') }}">{{ __('messages.wallet') }}</a>
                    @else
                        <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
                        <a href="{{ route('register') }}">{{ __('messages.register') }}</a>
                    @endauth
                </div>

                <div class="col-md-4">
                    <h6>📬 {{ __('messages.subscribe') }}</h6>
                    <p style="color: #aaa; font-size: 13px;">{{ __('messages.subscribe_desc') }}</p>
                    <div class="d-flex gap-2">
                        <input type="email" class="form-control" style="background: rgba(255,255,255,0.4); border: 1px solid rgba(0,0,0,0.04); border-radius: 50px; padding: 8px 16px; font-size: 13px;" placeholder="{{ __('messages.email') }}">
                        <button class="btn btn-cyber btn-cyber-sm" style="border-radius: 50px; white-space: nowrap; padding: 8px 18px;">
                            <i class="fas fa-paper-plane me-1"></i> {{ __('messages.subscribe_btn') }}
                        </button>
                    </div>
                </div>
            </div>

            <hr style="border-color: rgba(0,0,0,0.04); margin: 25px 0 15px;">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0" style="color: #bbb; font-size: 13px;">
                        <i class="fas fa-shield-alt me-1" style="color: #c0392b;"></i>
                        © 2025 CyberHeritage. {{ __('messages.all_rights') }}
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="badge-cyber" style="font-size: 11px; padding: 4px 14px;">
                        <span class="dot"></span>
                        Smart Tourist Companion
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== سكريبتات ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out',
            offset: 40,
            delay: 50,
        });

        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 30) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.card-glass, .destination-card, .feature-card');
            elements.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.6s ease ' + (index * 0.06) + 's';

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            el.style.opacity = '1';
                            el.style.transform = 'translateY(0)';
                        }
                    });
                });
                observer.observe(el);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
