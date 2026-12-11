@extends('layouts.app')

@section('title', __('messages.dashboard_title') . ' - CyberHeritage')

@section('content')
<style>
    .dashboard-page {
        background: #f8f6f4;
        padding: 20px 0 40px;
        min-height: 80vh;
    }

    .welcome-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 25px;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }

    .stat-box {
        background: #fff;
        border-radius: 16px;
        padding: 18px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }
    .stat-box .number {
        font-size: 28px;
        font-weight: 900;
    }
    .stat-box .label {
        font-size: 13px;
        color: #999;
        margin-top: 2px;
    }

    .section-card {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }
    .section-card .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .section-card .header h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
    }
    .section-card .header a {
        color: #c0392b;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }
    .section-card .header a:hover {
        text-decoration: underline;
    }

    .item-row {
        display: flex;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f5f5f5;
    }
    .item-row:last-child {
        border-bottom: none;
    }
    .item-row .icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #f8f6f4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        margin-left: 12px;
    }
    .item-row .info { flex: 1; }
    .item-row .info .name { font-weight: 600; color: #2d2d2d; font-size: 14px; }
    .item-row .info .sub { font-size: 12px; color: #999; }
    .item-row .status {
        font-size: 12px;
        font-weight: 600;
        padding: 2px 12px;
        border-radius: 50px;
    }
    .item-row .status.confirmed { background: rgba(39,174,96,0.08); color: #27ae60; }
    .item-row .status.pending { background: rgba(243,156,18,0.08); color: #f39c12; }
    .item-row .status.cancelled { background: rgba(231,76,60,0.08); color: #e74c3c; }
    .item-row .price { font-weight: 700; color: #c0392b; font-size: 15px; }

    .empty-state {
        text-align: center;
        padding: 20px 0;
        color: #aaa;
    }
    .empty-state .icon { font-size: 32px; opacity: 0.3; margin-bottom: 4px; }

    .badge-cyber {
        background: rgba(39,174,96,0.06);
        border: 1px solid rgba(39,174,96,0.1);
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2d2d2d;
    }
    .badge-cyber .dot {
        width: 8px;
        height: 8px;
        background: #27ae60;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%,100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    @media (max-width: 768px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 576px) {
        .stat-grid { grid-template-columns: 1fr; }
        .item-row { flex-wrap: wrap; gap: 8px; }
        .item-row .icon { width: 32px; height: 32px; font-size: 14px; }
    }
</style>

<div class="dashboard-page">
    <div class="container">

        {{-- ===== بطاقة الترحيب ===== --}}
        <div class="welcome-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-1" style="color: #2d2d2d;">
                        👋 {{ __('messages.dashboard_welcome') }}, {{ Auth::user()->name }}
                    </h3>
                    <p style="color: #888; margin: 0;">
                        <i class="fas fa-shield-alt me-1" style="color: #27ae60;"></i>
                        {{ __('messages.dashboard_protected') }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge-cyber" style="padding: 8px 20px; font-size: 14px;">
                        <span class="dot"></span>
                        {{ Auth::user()->security_level === 'high' ? '🔒 ' . __('messages.dashboard_high') : '🛡️ ' . __('messages.dashboard_medium') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ===== الإحصائيات ===== --}}
        <div class="stat-grid">
            <div class="stat-box">
                <div class="number" style="color: #3498db;">{{ $totalTickets ?? 0 }}</div>
                <div class="label">🎫 {{ __('messages.dashboard_tickets') }}</div>
            </div>
            <div class="stat-box">
                <div class="number" style="color: #27ae60;">{{ $totalOrders ?? 0 }}</div>
                <div class="label">🛍️ {{ __('messages.dashboard_orders') }}</div>
            </div>
            <div class="stat-box">
                <div class="number" style="color: #f39c12;">{{ $totalHotelBookings ?? 0 }}</div>
                <div class="label">🏨 {{ __('messages.dashboard_hotel_bookings') }}</div>
            </div>
            <div class="stat-box">
                <div class="number" style="color: #8e44ad;">{{ $loyaltyPoints ?? 0 }}</div>
                <div class="label">⭐ {{ __('messages.dashboard_loyalty') }}</div>
            </div>
        </div>

        {{-- ===== إحصائيات المالية ===== --}}
        <div class="stat-grid">
            <div class="stat-box" style="border-top: 3px solid #3498db;">
                <div class="number" style="color: #3498db; font-size: 22px;">${{ number_format($totalSpent ?? 0, 2) }}</div>
                <div class="label">💰 {{ __('messages.dashboard_ticket_payments') }}</div>
            </div>
            <div class="stat-box" style="border-top: 3px solid #27ae60;">
                <div class="number" style="color: #27ae60; font-size: 22px;">${{ number_format($totalOrderSpent ?? 0, 2) }}</div>
                <div class="label">🛍️ {{ __('messages.dashboard_shop_purchases') }}</div>
            </div>
            <div class="stat-box" style="border-top: 3px solid #f39c12;">
                <div class="number" style="color: #f39c12; font-size: 22px;">${{ number_format($totalHotelSpent ?? 0, 2) }}</div>
                <div class="label">🏨 {{ __('messages.dashboard_hotel_payments') }}</div>
            </div>
            <div class="stat-box" style="border-top: 3px solid #8e44ad;">
                <div class="number" style="color: #8e44ad; font-size: 22px;">${{ number_format($walletBalance ?? 0, 2) }}</div>
                <div class="label">💳 {{ __('messages.dashboard_wallet_balance') }}</div>
            </div>
        </div>

        {{-- ===== الأقسام ===== --}}

        {{-- ===== التذاكر ===== --}}
        <div class="section-card">
            <div class="header">
                <h5><i class="fas fa-ticket-alt" style="color: #c0392b;"></i> {{ __('messages.dashboard_recent_tickets') }}</h5>
                <a href="{{ route('tickets.index') }}">{{ __('messages.dashboard_view_all') }} <i class="fas fa-arrow-left ms-1"></i></a>
            </div>

            @if(isset($recentTickets) && $recentTickets->count() > 0)
                @foreach($recentTickets as $ticket)
                <div class="item-row">
                    <div class="icon">🎫</div>
                    <div class="info">
                        <div class="name">{{ $ticket->attraction->name ?? __('messages.dashboard_unknown') }}</div>
                        <div class="sub">{{ $ticket->attraction->location ?? '' }} · {{ \Carbon\Carbon::parse($ticket->visit_date)->format('Y-m-d') }}</div>
                    </div>
                    <span class="status {{ $ticket->status }}">
                        {{ $ticket->status == 'confirmed' ? '✅ ' . __('messages.dashboard_status_confirmed') : ($ticket->status == 'pending' ? '⏳ ' . __('messages.dashboard_status_pending') : '❌ ' . __('messages.dashboard_status_cancelled')) }}
                    </span>
                    <span class="price">${{ $ticket->total_price }}</span>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="icon">🎫</div>
                    <p>{{ __('messages.dashboard_no_tickets') }}</p>
                </div>
            @endif
        </div>

        {{-- ===== الطلبات (المتجر) ===== --}}
        <div class="section-card">
            <div class="header">
                <h5><i class="fas fa-shopping-bag" style="color: #c0392b;"></i> {{ __('messages.dashboard_recent_orders') }}</h5>
                <a href="{{ route('orders.index') }}">{{ __('messages.dashboard_view_all') }} <i class="fas fa-arrow-left ms-1"></i></a>
            </div>

            @if(isset($recentOrders) && $recentOrders->count() > 0)
                @foreach($recentOrders as $order)
                <div class="item-row">
                    <div class="icon">🛍️</div>
                    <div class="info">
                        <div class="name">{{ __('messages.dashboard_order') }} #{{ $order->order_reference }}</div>
                        <div class="sub">{{ $order->items->sum('quantity') }} {{ __('messages.dashboard_products') }}</div>
                    </div>
                    <span class="status {{ $order->status }}">
                        {{ $order->status == 'confirmed' ? '✅ ' . __('messages.dashboard_status_confirmed') : ($order->status == 'pending' ? '⏳ ' . __('messages.dashboard_status_pending') : '❌ ' . __('messages.dashboard_status_cancelled')) }}
                    </span>
                    <span class="price">${{ $order->total_price }}</span>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="icon">🛍️</div>
                    <p>{{ __('messages.dashboard_no_orders') }}</p>
                </div>
            @endif
        </div>

        {{-- ===== حجوزات الفنادق ===== --}}
        <div class="section-card">
            <div class="header">
                <h5><i class="fas fa-hotel" style="color: #c0392b;"></i> {{ __('messages.dashboard_recent_hotels') }}</h5>
                <a href="{{ route('hotels.my-bookings') }}">{{ __('messages.dashboard_view_all') }} <i class="fas fa-arrow-left ms-1"></i></a>
            </div>

            @if(isset($recentHotelBookings) && $recentHotelBookings->count() > 0)
                @foreach($recentHotelBookings as $booking)
                <div class="item-row">
                    <div class="icon">🏨</div>
                    <div class="info">
                        <div class="name">{{ $booking->hotel->name ?? __('messages.dashboard_unknown') }}</div>
                        <div class="sub">{{ $booking->hotel->location ?? '' }} · {{ \Carbon\Carbon::parse($booking->check_in)->format('Y-m-d') }}</div>
                    </div>
                    <span class="status {{ $booking->status }}">
                        {{ $booking->status == 'confirmed' ? '✅ ' . __('messages.dashboard_status_confirmed') : ($booking->status == 'pending' ? '⏳ ' . __('messages.dashboard_status_pending') : '❌ ' . __('messages.dashboard_status_cancelled')) }}
                    </span>
                    <span class="price">${{ $booking->total_price }}</span>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="icon">🏨</div>
                    <p>{{ __('messages.dashboard_no_hotels') }}</p>
                </div>
            @endif
        </div>

        {{-- ===== CyberDNA ===== --}}
        <div class="section-card">
            <div class="header">
                <h5><i class="fas fa-shield-alt" style="color: #c0392b;"></i> {{ __('messages.dashboard_cyberdna_status') }}</h5>
                <a href="{{ route('cyberdna.dashboard') }}" style="color: #c0392b; text-decoration: none; font-weight: 600; font-size: 14px;">
                    {{ __('messages.dashboard_view_details') }} <i class="fas fa-arrow-left ms-1"></i>
                </a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="background: rgba(39,174,96,0.04); border: 1px solid rgba(39,174,96,0.08); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 28px;">🛡️</span>
                    <div>
                        <div style="font-weight: 600; font-size: 14px; color: #2d2d2d;">{{ __('messages.dashboard_protection_active') }}</div>
                        <div style="font-size: 12px; color: #888;">{{ __('messages.dashboard_last_activity') }}</div>
                    </div>
                    <span style="display: inline-block; padding: 2px 12px; border-radius: 50px; font-size: 10px; font-weight: 600; background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.2); margin-right: auto;">
                        <span style="display: inline-block; width: 6px; height: 6px; background: #27ae60; border-radius: 50%; margin-left: 4px;"></span>
                        {{ __('messages.dashboard_safe') }}
                    </span>
                </div>

                <div style="background: rgba(243,156,18,0.04); border: 1px solid rgba(243,156,18,0.08); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 28px;">🔐</span>
                    <div>
                        <div style="font-weight: 600; font-size: 14px; color: #2d2d2d;">{{ __('messages.dashboard_risk_level') }}</div>
                        <div style="font-size: 12px; color: #888;">
                            <span style="display: inline-block; padding: 2px 12px; border-radius: 50px; font-size: 11px; font-weight: 600; background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.2);">
                                🟢 {{ __('messages.dashboard_low_risk') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="background: rgba(52,152,219,0.04); border: 1px solid rgba(52,152,219,0.08); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 28px;">📍</span>
                    <div>
                        <div style="font-weight: 600; font-size: 14px; color: #2d2d2d;">{{ __('messages.dashboard_usual_location') }}</div>
                        <div style="font-size: 12px; color: #888;">{{ __('messages.dashboard_egypt') }}</div>
                    </div>
                    <span style="display: inline-block; padding: 2px 12px; border-radius: 50px; font-size: 10px; font-weight: 600; background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.2); margin-right: auto;">
                        <i class="fas fa-check-circle" style="color: #27ae60;"></i> {{ __('messages.dashboard_trusted') }}
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection