@extends('layouts.app')

@section('title', 'CyberHeritage | ' . __('messages.hero_title'))

@section('content')
<style>
    /* ===== القسم الرئيسي مع الفيديو ===== */
    .hero-section {
        position: relative;
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 60px 0;
        background: #1a1a2e;
    }

    /* ===== فيديو الخلفية ===== */
    .hero-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
        opacity: 0.5;
    }

    /* ===== طبقة التظليل ===== */
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(26, 26, 46, 0.85) 0%, rgba(22, 33, 62, 0.7) 50%, rgba(15, 52, 96, 0.6) 100%);
        z-index: 1;
    }

    /* ===== المحتوى ===== */
    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 800px;
        padding: 20px;
        animation: fadeInUp 1s ease both;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-content .badge {
        display: inline-block;
        padding: 6px 20px;
        border-radius: 50px;
        background: rgba(192, 57, 43, 0.2);
        border: 1px solid rgba(192, 57, 43, 0.3);
        color: #f39c12;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        backdrop-filter: blur(10px);
    }
    .hero-content .badge .dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #4ade80;
        border-radius: 50%;
        margin-left: 6px;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    .hero-content h1 {
        font-size: 56px;
        font-weight: 900;
        color: #fff;
        line-height: 1.1;
        margin: 0 0 12px;
    }
    .hero-content h1 span {
        background: linear-gradient(135deg, #f39c12, #e74c3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-content p {
        color: rgba(255,255,255,0.6);
        font-size: 18px;
        max-width: 500px;
        margin: 0 auto 30px;
        line-height: 1.7;
    }

    .hero-content .btn-group {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .hero-content .btn-group .btn-primary {
        padding: 14px 36px;
        border-radius: 50px;
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .hero-content .btn-group .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 40px rgba(192,57,43,0.3);
    }
    .hero-content .btn-group .btn-secondary {
        padding: 14px 36px;
        border-radius: 50px;
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255,255,255,0.2);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .hero-content .btn-group .btn-secondary:hover {
        border-color: #fff;
        background: rgba(255,255,255,0.05);
    }

    .hero-content .stats {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid rgba(255,255,255,0.05);
    }
    .hero-content .stats .stat-item {
        text-align: center;
    }
    .hero-content .stats .stat-item .number {
        font-size: 28px;
        font-weight: 900;
        color: #f39c12;
    }
    .hero-content .stats .stat-item .label {
        font-size: 13px;
        color: rgba(255,255,255,0.3);
        margin-top: 2px;
    }

    /* ===== قسم المميزات ===== */
    .features-section {
        padding: 60px 0;
        background: #f8f6f4;
    }
    .features-section .section-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .features-section .section-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
    }
    .features-section .section-header p {
        color: #999;
        font-size: 16px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .feature-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
        border-color: rgba(192,57,43,0.06);
    }
    .feature-card .icon {
        font-size: 40px;
        margin-bottom: 12px;
    }
    .feature-card h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
        font-size: 16px;
    }
    .feature-card p {
        font-size: 13px;
        color: #999;
        margin: 0;
        line-height: 1.6;
    }
    .feature-card .link {
        display: inline-block;
        margin-top: 12px;
        color: #c0392b;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }
    .feature-card .link:hover {
        text-decoration: underline;
    }

    /* ===== قسم الوجهات ===== */
    .attractions-section {
        padding: 60px 0;
        background: #fff;
    }
    .attractions-section .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }
    .attractions-section .section-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
    }
    .attractions-section .section-header a {
        color: #c0392b;
        text-decoration: none;
        font-weight: 600;
    }
    .attractions-section .section-header a:hover {
        text-decoration: underline;
    }

    .attractions-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .attraction-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .attraction-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
    }
    .attraction-card .img-wrapper {
        height: 180px;
        overflow: hidden;
        background: #f0ebe6;
    }
    .attraction-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }
    .attraction-card:hover .img-wrapper img {
        transform: scale(1.05);
    }
    .attraction-card .body {
        padding: 16px 18px 18px;
    }
    .attraction-card .body .name {
        font-weight: 700;
        font-size: 15px;
        color: #2d2d2d;
        margin: 0;
    }
    .attraction-card .body .location {
        font-size: 13px;
        color: #999;
        margin: 2px 0 6px;
    }
    .attraction-card .body .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    .attraction-card .body .bottom .price {
        font-weight: 700;
        color: #c0392b;
        font-size: 16px;
    }
    .attraction-card .body .bottom .btn-book {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 5px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .attraction-card .body .bottom .btn-book:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(192,57,43,0.2);
        color: #fff;
    }

    @media (max-width: 992px) {
        .features-grid { grid-template-columns: repeat(2, 1fr); }
        .attractions-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .hero-content h1 { font-size: 36px; }
        .hero-content p { font-size: 16px; }
        .hero-content .stats { gap: 20px; flex-wrap: wrap; }
        .hero-content .stats .stat-item .number { font-size: 22px; }
        .features-grid { grid-template-columns: 1fr; }
        .attractions-grid { grid-template-columns: 1fr; }
        .attractions-section .section-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    }
    @media (max-width: 576px) {
        .hero-content h1 { font-size: 28px; }
        .hero-content .btn-group .btn-primary,
        .hero-content .btn-group .btn-secondary { padding: 12px 24px; font-size: 14px; width: 100%; }
        .hero-content .stats .stat-item .number { font-size: 18px; }
    }
</style>

{{-- ============================================================
     القسم الرئيسي مع الفيديو
     ============================================================ --}}
<section class="hero-section">
    {{-- ===== فيديو الخلفية ===== --}}
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="{{ asset('videos/egypt-hero.mp4') }}" type="video/mp4">
        {{-- لو الفيديو مش موجود، استخدم صورة بديلة --}}
        <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
    </video>

    {{-- ===== طبقة التظليل ===== --}}
    <div class="hero-overlay"></div>

    {{-- ===== المحتوى ===== --}}
    <div class="hero-content">
        <div class="badge">
            <span class="dot"></span>
            {{ __('messages.hero_badge') }}
        </div>

        <h1>
            {{ __('messages.hero_title') }}<br>
            <span>{{ __('messages.hero_title_highlight') }}</span>
        </h1>

        <p>
            {{ __('messages.hero_description') }}
        </p>

        <div class="btn-group">
            <a href="{{ route('trip-planner.index') }}" class="btn-primary">
                <i class="fas fa-route me-2"></i> {{ __('messages.hero_btn_plan') }}
            </a>
            <a href="{{ route('attractions') }}" class="btn-secondary">
                <i class="fas fa-landmark me-2"></i> {{ __('messages.hero_btn_explore') }}
            </a>
        </div>

        <div class="stats">
            <div class="stat-item">
                <div class="number">{{ __('messages.stat_attractions') }}</div>
                <div class="label">{{ __('messages.stat_attractions_label') }}</div>
            </div>
            <div class="stat-item">
                <div class="number">{{ __('messages.stat_safety') }}</div>
                <div class="label">{{ __('messages.stat_safety_label') }}</div>
            </div>
            <div class="stat-item">
                <div class="number">{{ __('messages.stat_rating') }}</div>
                <div class="label">{{ __('messages.stat_rating_label') }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     قسم المميزات
     ============================================================ --}}
<section class="features-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>{{ __('messages.features_title') }}</h2>
            <p>{{ __('messages.features_subtitle') }}</p>
        </div>

        <div class="features-grid">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="50">
                <div class="icon">🗺️</div>
                <h5>{{ __('messages.feature_plan_title') }}</h5>
                <p>{{ __('messages.feature_plan_desc') }}</p>
                <a href="{{ route('trip-planner.index') }}" class="link">{{ __('messages.feature_plan_link') }}</a>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon">📍</div>
                <h5>{{ __('messages.feature_nearby_title') }}</h5>
                <p>{{ __('messages.feature_nearby_desc') }}</p>
                <a href="{{ route('nearby.index') }}" class="link">{{ __('messages.feature_nearby_link') }}</a>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="150">
                <div class="icon">🤖</div>
                <h5>{{ __('messages.feature_ai_title') }}</h5>
                <p>{{ __('messages.feature_ai_desc') }}</p>
                <a href="{{ route('ai-chat.index') }}" class="link">{{ __('messages.feature_ai_link') }}</a>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon">🚨</div>
                <h5>{{ __('messages.feature_emergency_title') }}</h5>
                <p>{{ __('messages.feature_emergency_desc') }}</p>
                <a href="{{ route('emergency.index') }}" class="link">{{ __('messages.feature_emergency_link') }}</a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     قسم الوجهات
     ============================================================ --}}
<section class="attractions-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>{{ __('messages.attractions_title') }}</h2>
            <a href="{{ route('attractions') }}">{{ __('messages.attractions_view_all') }} <i class="fas fa-arrow-left ms-1"></i></a>
        </div>

        <div class="attractions-grid">
            @forelse($attractions ?? [] as $attraction)
            <div class="attraction-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="img-wrapper">
                    <img src="{{ asset('storage/' . $attraction->image_url) }}"
                         alt="{{ $attraction->name }}"
                         onerror="this.onerror=null; this.src='https://via.placeholder.com/400x250?text={{ urlencode($attraction->name) }}';"
                         loading="lazy">
                </div>
                <div class="body">
                    <div class="name">{{ $attraction->name }}</div>
                    <div class="location"><i class="fas fa-map-marker-alt" style="color:#c0392b;"></i> {{ $attraction->location }}</div>
                    <div class="bottom">
                        <span class="price">${{ $attraction->price }}</span>
                        <a href="{{ route('tickets.create', $attraction->id) }}" class="btn-book">
                            <i class="fas fa-ticket-alt me-1"></i> {{ __('messages.attractions_book') }}
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5" style="grid-column: 1 / -1; color: #aaa;">
                <p>{{ __('messages.attractions_empty') }}</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    // ===== AOS Animation =====
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 600,
                once: true,
                easing: 'ease-out',
                offset: 20,
            });
        }
    });
</script>
@endsection