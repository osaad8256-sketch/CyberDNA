@extends('layouts.app')

@section('title', __('messages.attractions_title') . ' - CyberHeritage')

@section('content')
<style>
    .attractions-page {
        background: #f8f6f4;
        padding: 20px 0 50px;
        min-height: 80vh;
    }

    .page-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .page-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
    }
    .page-header p {
        color: #999;
        font-size: 15px;
        margin: 0;
    }

    .filter-section {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 25px;
    }
    .filter-section .btn-filter {
        padding: 6px 18px;
        border-radius: 50px;
        border: 1px solid #e8e4e0;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        color: #888;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-section .btn-filter:hover {
        border-color: #c0392b;
        color: #c0392b;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(192,57,43,0.04);
    }
    .filter-section .btn-filter.active {
        background: #c0392b;
        color: #fff;
        border-color: #c0392b;
        box-shadow: 0 4px 20px rgba(192,57,43,0.12);
    }

    .attractions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .attraction-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .attraction-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
        border-color: rgba(192,57,43,0.06);
    }

    .attraction-card .img-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: #f0ebe6;
        flex-shrink: 0;
    }
    .attraction-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }
    .attraction-card:hover .img-wrapper img {
        transform: scale(1.04);
    }
    .attraction-card .img-wrapper .badge-rating {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(8px);
        padding: 4px 12px;
        border-radius: 50px;
        color: #fbbf24;
        font-size: 13px;
        font-weight: 600;
    }
    .attraction-card .img-wrapper .badge-type {
        position: absolute;
        bottom: 12px;
        left: 12px;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(8px);
        padding: 4px 12px;
        border-radius: 50px;
        color: #fff;
        font-size: 11px;
        font-weight: 600;
    }
    .attraction-card .img-wrapper .badge-accessible {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(41,128,185,0.85);
        backdrop-filter: blur(8px);
        padding: 4px 10px;
        border-radius: 50px;
        color: #fff;
        font-size: 11px;
        font-weight: 600;
    }

    .attraction-card .body {
        padding: 16px 18px 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .attraction-card .body .name {
        font-weight: 700;
        font-size: 16px;
        color: #2d2d2d;
        margin: 0;
    }
    .attraction-card .body .location {
        color: #999;
        font-size: 13px;
        margin: 2px 0 6px;
    }
    .attraction-card .body .location i {
        color: #c0392b;
    }
    .attraction-card .body .description {
        color: #888;
        font-size: 13px;
        line-height: 1.5;
        margin: 4px 0 10px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .attraction-card .body .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    .attraction-card .body .bottom .price {
        font-weight: 700;
        color: #c0392b;
        font-size: 18px;
    }
    .attraction-card .body .bottom .btn-book {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .attraction-card .body .bottom .btn-book:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(192,57,43,0.25);
        color: #fff;
    }

    .attraction-card .body .bottom .btn-book.disabled {
        background: #ccc;
        cursor: not-allowed;
        pointer-events: none;
    }

    .empty-state {
        text-align: center;
        padding: 60px 0;
        color: #aaa;
        grid-column: 1 / -1;
    }
    .empty-state .icon {
        font-size: 56px;
        opacity: 0.2;
        margin-bottom: 12px;
    }

    .load-more {
        text-align: center;
        margin-top: 30px;
    }
    .load-more .btn-load {
        padding: 12px 40px;
        border-radius: 50px;
        border: 2px solid #c0392b;
        background: transparent;
        color: #c0392b;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .load-more .btn-load:hover {
        background: #c0392b;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(192,57,43,0.15);
    }

    @media (max-width: 768px) {
        .page-header h2 { font-size: 26px; }
        .attractions-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
        .filter-section .btn-filter { font-size: 12px; padding: 4px 14px; }
    }
    @media (max-width: 576px) {
        .page-header h2 { font-size: 22px; }
        .attractions-grid { grid-template-columns: 1fr; }
        .attraction-card .img-wrapper { height: 160px; }
        .filter-section .btn-filter { font-size: 11px; padding: 3px 12px; }
    }
</style>

<div class="attractions-page">
    <div class="container">

        <div class="page-header" data-aos="fade-up">
            <h2>🏛️ {{ __('messages.attractions_title') }}</h2>
            <p>{{ __('messages.attractions_subtitle') }}</p>
        </div>

        {{-- ===== الفلاتر ===== --}}
        <div class="filter-section" data-aos="fade-up" data-aos-delay="100">
            <button class="btn-filter active" data-filter="all" onclick="filterAttractions('all')">🌍 {{ __('messages.attractions_all') }}</button>
            <button class="btn-filter" data-filter="متحف" onclick="filterAttractions('متحف')">🏛️ {{ __('messages.attractions_museums') }}</button>
            <button class="btn-filter" data-filter="أهرامات" onclick="filterAttractions('أهرامات')">🔺 {{ __('messages.attractions_pyramids') }}</button>
            <button class="btn-filter" data-filter="معبد" onclick="filterAttractions('معبد')">🏛️ {{ __('messages.attractions_temples') }}</button>
            <button class="btn-filter" data-filter="قلعة" onclick="filterAttractions('قلعة')">🏰 {{ __('messages.attractions_castles') }}</button>
            <button class="btn-filter" data-filter="مدينة أثرية" onclick="filterAttractions('مدينة أثرية')">🏙️ {{ __('messages.attractions_ancient_cities') }}</button>
            <button class="btn-filter" data-filter="مدينة سياحية" onclick="filterAttractions('مدينة سياحية')">🌴 {{ __('messages.attractions_tourist_cities') }}</button>
            <button class="btn-filter" data-filter="accessible" onclick="filterAccessible()">♿ {{ __('messages.attractions_accessible') }}</button>
        </div>

        {{-- ===== شبكة الوجهات ===== --}}
        <div class="attractions-grid" id="attractionsGrid" data-aos="fade-up" data-aos-delay="150">
            @forelse($attractions as $attraction)
            <div class="attraction-card"
                 data-type="{{ $attraction->type }}"
                 data-accessible="{{ $attraction->has_wheelchair_access ? 'true' : 'false' }}"
                 data-aos="fade-up"
                 data-aos-delay="{{ $loop->index * 30 }}">

                <div class="img-wrapper">
                    <img src="{{ asset('storage/' . $attraction->image_url) }}"
                         alt="{{ $attraction->name }}"
                         onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text={{ urlencode($attraction->name) }}';"
                         loading="lazy">
                    <span class="badge-rating"><i class="fas fa-star"></i> {{ $attraction->rating }}</span>
                    <span class="badge-type">{{ $attraction->type }}</span>
                    @if($attraction->has_wheelchair_access)
                        <span class="badge-accessible">♿ {{ __('messages.attractions_accessible_badge') }}</span>
                    @endif
                </div>

                <div class="body">
                    <div class="name">{{ $attraction->name }}</div>
                    <div class="location"><i class="fas fa-map-marker-alt"></i> {{ $attraction->location }}</div>
                    <div class="description">{{ Str::limit($attraction->description ?? __('messages.attractions_no_description'), 80) }}</div>

                    <div class="bottom">
                        <span class="price">${{ $attraction->price }}</span>
                        <a href="{{ route('tickets.create', $attraction->id) }}" class="btn-book">
                            <i class="fas fa-ticket-alt me-1"></i> {{ __('messages.attractions_book') }}
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="icon">🏛️</div>
                <p>{{ __('messages.attractions_empty') }}</p>
                <span style="font-size: 13px; color: #ccc;">{{ __('messages.attractions_empty_sub') }}</span>
            </div>
            @endforelse
        </div>

        {{-- ===== ✅ إزالة الـ Pagination واستبدالها بزر تحميل ===== --}}
        <div class="load-more" id="loadMoreContainer" style="display: none;">
            <button class="btn-load" onclick="loadMore()">
                <i class="fas fa-arrow-down me-2"></i> {{ __('messages.attractions_load_more') }}
            </button>
        </div>

    </div>
</div>

<script>
    let currentFilter = 'all';
    let allItems = document.querySelectorAll('.attraction-card');
    let visibleCount = 12;
    const loadMoreBtn = document.getElementById('loadMoreContainer');

    // ===== عرض أول 12 عنصر =====
    function initDisplay() {
        allItems.forEach((item, index) => {
            if (index < visibleCount) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
        updateLoadMore();
    }

    // ===== تحديث زر التحميل =====
    function updateLoadMore() {
        const hidden = document.querySelectorAll('.attraction-card[style*="display: none"]');
        if (hidden.length > 0) {
            loadMoreBtn.style.display = 'block';
        } else {
            loadMoreBtn.style.display = 'none';
        }
    }

    // ===== تحميل المزيد =====
    function loadMore() {
        const hidden = document.querySelectorAll('.attraction-card[style*="display: none"]');
        for (let i = 0; i < 12 && i < hidden.length; i++) {
            hidden[i].style.display = 'flex';
            hidden[i].style.animation = 'fadeInUp 0.4s ease both';
        }
        updateLoadMore();
    }

    // ===== الفلتر =====
    function filterAttractions(type) {
        currentFilter = type;
        const buttons = document.querySelectorAll('.btn-filter');
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        // إزالة الـ active من زر Accessibility
        document.querySelectorAll('.btn-filter').forEach(btn => {
            if (btn.textContent.includes('♿')) {
                btn.classList.remove('active');
            }
        });

        let visible = 0;
        allItems.forEach(item => {
            const itemType = item.dataset.type;
            if (type === 'all' || itemType === type) {
                item.style.display = 'flex';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });

        // إعادة تعيين الـ visibleCount
        visibleCount = 12;
        // إخفاء العناصر بعد الـ 12 الأولى
        let count = 0;
        allItems.forEach(item => {
            if (item.style.display !== 'none') {
                count++;
                if (count > 12) {
                    item.style.display = 'none';
                }
            }
        });

        updateLoadMore();
    }

    // ===== فلتر Accessibility =====
    function filterAccessible() {
        const buttons = document.querySelectorAll('.btn-filter');
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        let visible = 0;
        allItems.forEach(item => {
            if (item.dataset.accessible === 'true') {
                item.style.display = 'flex';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });

        // إعادة تعيين الـ visibleCount
        visibleCount = 12;
        let count = 0;
        allItems.forEach(item => {
            if (item.style.display !== 'none') {
                count++;
                if (count > 12) {
                    item.style.display = 'none';
                }
            }
        });

        updateLoadMore();
    }

    // ===== إضافة أنيميشن =====
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);

    // ===== تشغيل عند التحميل =====
    document.addEventListener('DOMContentLoaded', function() {
        initDisplay();
    });
</script>
@endsection