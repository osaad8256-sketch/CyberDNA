@extends('layouts.app')

@section('title', 'حجوزاتي - CyberHeritage')

@section('content')
<style>
    .bookings-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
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
        font-size: 16px;
        margin: 0;
    }

    .booking-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 16px;
        transition: all 0.3s ease;
    }
    .booking-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }

    .booking-card .top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .booking-card .top .hotel-name {
        font-weight: 700;
        font-size: 18px;
        color: #2d2d2d;
    }
    .booking-card .top .ref {
        font-size: 13px;
        color: #888;
    }

    .booking-card .details {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        margin: 12px 0;
        padding: 12px 0;
        border-top: 1px solid #f0f0f0;
        border-bottom: 1px solid #f0f0f0;
    }
    .booking-card .details .item {
        font-size: 14px;
        color: #555;
    }
    .booking-card .details .item strong {
        display: block;
        font-size: 12px;
        color: #888;
    }

    .booking-card .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 12px;
    }
    .booking-card .bottom .total {
        font-weight: 700;
        color: #c0392b;
        font-size: 18px;
    }

    .badge-status {
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-status.confirmed { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }
    .badge-status.pending { background: rgba(243,156,18,0.1); color: #f39c12; border: 1px solid rgba(243,156,18,0.15); }
    .badge-status.cancelled { background: rgba(231,76,60,0.1); color: #e74c3c; border: 1px solid rgba(231,76,60,0.15); }

    .empty-state {
        text-align: center;
        padding: 60px 0;
        color: #aaa;
    }
    .empty-state .icon {
        font-size: 56px;
        opacity: 0.2;
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .page-header h2 { font-size: 26px; }
        .booking-card .details { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 576px) {
        .page-header h2 { font-size: 22px; }
        .booking-card .details { grid-template-columns: 1fr; }
    }
</style>

<div class="bookings-page">
    <div class="container">
        <div class="page-header">
            <h2>📋 حجوزاتي</h2>
            <p>جميع حجوزات الفنادق الخاصة بك</p>
        </div>

        @if($bookings->count() > 0)
            @foreach($bookings as $booking)
            <div class="booking-card">
                <div class="top">
                    <div>
                        <div class="hotel-name">{{ $booking->hotel->name ?? 'غير معروف' }}</div>
                        <div class="ref">رقم الحجز: {{ $booking->booking_reference }}</div>
                    </div>
                    <span class="badge-status {{ $booking->status }}">
                        {{ $booking->getStatusLabel() }}
                    </span>
                </div>

                <div class="details">
                    <div class="item">
                        <strong>📍 الموقع</strong>
                        {{ $booking->hotel->location ?? 'غير معروف' }}
                    </div>
                    <div class="item">
                        <strong>📅 الدخول</strong>
                        {{ \Carbon\Carbon::parse($booking->check_in)->format('Y-m-d') }}
                    </div>
                    <div class="item">
                        <strong>📅 الخروج</strong>
                        {{ \Carbon\Carbon::parse($booking->check_out)->format('Y-m-d') }}
                    </div>
                    <div class="item">
                        <strong>🛏️ الغرف</strong>
                        {{ $booking->rooms }}
                    </div>
                    <div class="item">
                        <strong>👥 الضيوف</strong>
                        {{ $booking->guests }}
                    </div>
                    <div class="item">
                        <strong>💳 الدفع</strong>
                        {{ $booking->payment_method == 'wallet' ? '💰 محفظة' : '💳 بطاقة' }}
                    </div>
                </div>

                <div class="bottom">
                    <span class="total">${{ number_format($booking->total_price, 2) }}</span>
                    @if($booking->status == 'pending' || $booking->status == 'confirmed')
                        <form method="POST" action="{{ route('hotels.cancel', $booking) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من إلغاء هذا الحجز؟')">
                                <i class="fas fa-times me-1"></i> إلغاء
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach

            <div class="mt-3">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="icon">📋</div>
                <h5 style="color: #2d2d2d;">لا توجد حجوزات</h5>
                <p style="color: #888;">لم تقم بأي حجوزات حتى الآن</p>
                <a href="{{ route('hotels.index') }}" class="btn btn-cyber mt-2">
                    <i class="fas fa-hotel me-2"></i> استكشف الفنادق
                </a>
            </div>
        @endif
    </div>
</div>
@endsection