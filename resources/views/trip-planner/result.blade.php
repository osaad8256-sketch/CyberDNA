@extends('layouts.app')

@section('title', 'خطة رحلتك - Smart Tourist Companion')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="font-size: 36px;">🗺️ خطة رحلتك</h2>
        <p style="color: #aaa;">إليك خطة رحلة مخصصة حسب اختياراتك</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(isset($accessibleCount) && $accessibleCount > 0)
                <div class="alert alert-success mb-3">
                    ♿ هناك {{ $accessibleCount }} أماكن مناسبة لذوي الاحتياجات الخاصة في خطتك!
                </div>
            @endif

            @foreach($days as $day)
            <div class="card-glass mb-4">
                <h5 class="fw-bold mb-3">📅 اليوم {{ $day['day'] }}</h5>
                @foreach($day['attractions'] as $attraction)
                <div class="d-flex align-items-center gap-3 p-2" style="border-bottom: 1px solid #eee;">
                    <img src="{{ asset('storage/' . $attraction->image_url) }}" style="width: 60px; height: 60px; border-radius: 12px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/60x60?text={{ urlencode($attraction->name) }}'">
                    <div class="flex-grow-1">
                        <h6 class="mb-0">{{ $attraction->name }}</h6>
                        <small style="color: #aaa;">{{ $attraction->location }}</small>
                        @if($attraction->has_wheelchair_access)
                            <span class="badge-cyber" style="font-size: 9px; padding: 2px 10px; border-color: rgba(52,152,219,0.2); background: rgba(52,152,219,0.04);">
                                ♿ مناسب للكراسي
                            </span>
                        @endif
                    </div>
                    <span class="fw-bold" style="color: #c0392b;">${{ $attraction->price }}</span>
                </div>
                @endforeach
            </div>
            @endforeach

            {{-- التكلفة الإجمالية --}}
            <div class="card-glass">
                <h5 class="fw-bold mb-3">💰 التكلفة المتوقعة</h5>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>🏨 الإقامة</span>
                    <span class="fw-bold">${{ number_format($hotelCost, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>🍔 الأكل</span>
                    <span class="fw-bold">${{ number_format($foodCost, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>🚕 المواصلات</span>
                    <span class="fw-bold">${{ number_format($transportCost, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span>🎫 التذاكر</span>
                    <span class="fw-bold">${{ number_format($totalCost, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold" style="font-size: 18px;">💰 الإجمالي</span>
                    <span class="fw-bold" style="font-size: 18px; color: #c0392b;">
                        ${{ number_format($totalCost + $hotelCost + $foodCost + $transportCost, 2) }}
                    </span>
                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('trip-planner.index') }}" class="btn btn-cyber-outline">
                    <i class="fas fa-arrow-right me-2"></i> خطط رحلة جديدة
                </a>
                <button onclick="window.print()" class="btn btn-cyber">
                    <i class="fas fa-print me-2"></i> طباعة الخطة
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
