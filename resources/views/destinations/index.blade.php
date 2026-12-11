@extends('layouts.app')

@section('title', 'الوجهات السياحية - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="section-header text-center" data-aos="fade-up">
        <span class="badge-cyber mb-2">
            <i class="fas fa-flag me-1"></i> استكشف
        </span>
        <h2>🏛️ جميع الوجهات السياحية</h2>
        <p>اكتشف أجمل المعالم الأثرية في مصر مع حماية CyberDNA</p>
    </div>

    <!-- فلاتر -->
    <div class="d-flex gap-2 justify-content-center flex-wrap mb-4" data-aos="fade-up">
        <button class="btn btn-cyber btn-cyber-sm">الكل</button>
        <button class="btn btn-cyber-outline btn-cyber-sm">متاحف</button>
        <button class="btn btn-cyber-outline btn-cyber-sm">معابد</button>
        <button class="btn btn-cyber-outline btn-cyber-sm">أهرامات</button>
        <button class="btn btn-cyber-outline btn-cyber-sm">مدن أثرية</button>
    </div>

    <div class="row g-4">
        @forelse($destinations as $dest)
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
            <div class="destination-card h-100">
                <img src="{{ $dest->image_url }}" class="destination-img" alt="{{ $dest->name }}">
                <div class="body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="fw-bold mb-0">{{ $dest->name }}</h6>
                            <small style="color: #aaa;">
                                <i class="fas fa-map-marker-alt me-1" style="color: #c0392b;"></i>
                                {{ $dest->location }}
                            </small>
                        </div>
                        <div style="color: #f39c12; font-size: 13px;">
                            <i class="fas fa-star"></i> {{ $dest->rating ?? 4.5 }}
                        </div>
                    </div>
                    <span class="badge-cyber" style="font-size: 10px; padding: 3px 12px; margin-top: 6px;">
                        {{ $dest->type ?? 'متحف' }}
                    </span>
                    <p style="color: rgba(0,0,0,0.4); font-size: 13px; margin-top: 8px;">
                        {{ Str::limit($dest->description ?? 'وصف الوجهة', 60) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="fw-bold" style="color: #c0392b; font-size: 16px;">
                            ${{ $dest->price }}
                        </span>
                        <a href="{{ route('bookings.create') }}" class="btn btn-cyber btn-cyber-sm">
                            <i class="fas fa-ticket-alt me-1"></i> احجز
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div style="font-size: 48px; opacity: 0.3;">🏛️</div>
            <h5 style="color: #aaa;">لا توجد وجهات حالياً</h5>
            <p style="color: #ccc;">سيتم إضافة الوجهات قريباً</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($destinations) && $destinations->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $destinations->links() }}
    </div>
    @endif
</div>
@endsection
