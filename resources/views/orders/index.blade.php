@extends('layouts.app')

@section('title', __('messages.orders_title') . ' - CyberHeritage')

@section('content')
<style>
    .orders-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .orders-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .orders-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
    }
    .orders-header p {
        color: #999;
        font-size: 16px;
        margin: 0;
    }

    .order-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }
    .order-card .top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .order-card .top .ref {
        font-weight: 700;
        color: #2d2d2d;
        font-size: 16px;
    }
    .order-card .top .ref small {
        color: #999;
        font-weight: 400;
        font-size: 13px;
    }
    .order-card .top .date {
        color: #888;
        font-size: 13px;
    }
    .order-card .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f0f0f0;
    }
    .order-card .bottom .total {
        font-weight: 700;
        color: #c0392b;
        font-size: 18px;
    }
    .order-card .bottom .items-count {
        color: #888;
        font-size: 13px;
    }

    .badge-status {
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .badge-status.confirmed { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }
    .badge-status.pending { background: rgba(243,156,18,0.1); color: #f39c12; border: 1px solid rgba(243,156,18,0.15); }
    .badge-status.cancelled { background: rgba(231,76,60,0.1); color: #e74c3c; border: 1px solid rgba(231,76,60,0.15); }
    .badge-status.processing { background: rgba(52,152,219,0.1); color: #3498db; border: 1px solid rgba(52,152,219,0.15); }
    .badge-status.shipped { background: rgba(155,89,182,0.1); color: #8e44ad; border: 1px solid rgba(155,89,182,0.15); }
    .badge-status.delivered { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }

    .empty-orders {
        text-align: center;
        padding: 60px 0;
        color: #aaa;
    }
    .empty-orders .icon { font-size: 56px; opacity: 0.2; margin-bottom: 12px; }

    .btn-cyber {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    .btn-cyber:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 30px rgba(192,57,43,0.2);
        color: #fff;
    }

    @media (max-width: 576px) {
        .orders-header h2 { font-size: 24px; }
        .order-card .top { flex-direction: column; align-items: flex-start; }
        .order-card .bottom { flex-direction: column; align-items: flex-start; gap: 8px; }
    }
</style>

<div class="orders-page">
    <div class="container">
        <div class="orders-header">
            <h2>📦 {{ __('messages.orders_title') }}</h2>
            <p>{{ __('messages.orders_subtitle') }}</p>
        </div>

        @if($orders->count() > 0)
            @foreach($orders as $order)
            <a href="{{ route('orders.show', $order) }}" style="text-decoration:none; color:inherit;">
                <div class="order-card">
                    <div class="top">
                        <div>
                            <span class="ref">
                                {{ $order->order_reference }}
                                <small>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</small>
                            </span>
                        </div>
                        <div>
                            <span class="badge-status {{ $order->status }}">
                                @if($order->status == 'confirmed') ✅ {{ __('messages.order_status_confirmed') }}
                                @elseif($order->status == 'pending') ⏳ {{ __('messages.order_status_pending') }}
                                @elseif($order->status == 'cancelled') ❌ {{ __('messages.order_status_cancelled') }}
                                @elseif($order->status == 'processing') 🔄 {{ __('messages.order_status_processing') }}
                                @elseif($order->status == 'shipped') 🚚 {{ __('messages.order_status_shipped') }}
                                @elseif($order->status == 'delivered') 📦 {{ __('messages.order_status_delivered') }}
                                @else ⏳ {{ __('messages.order_status_pending') }}
                                @endif
                            </span>
                            <span style="color:#888;font-size:13px;margin-right:8px;">
                                {{ $order->payment_method == 'wallet' ? '💰' : '💳' }}
                            </span>
                        </div>
                    </div>
                    <div class="bottom">
                        <div>
                            <span class="total">${{ number_format($order->total_price, 2) }}</span>
                            <span class="items-count">· {{ $order->items->sum('quantity') }} {{ __('messages.order_products') }}</span>
                        </div>
                        <div style="color:#c0392b; font-size:13px;">
                            <i class="fas fa-arrow-left"></i> {{ __('messages.order_view_details') }}
                        </div>
                    </div>
                </div>
            </a>
            @endforeach

            <div class="mt-3">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-orders">
                <div class="icon">📦</div>
                <h5 style="color: #2d2d2d;">{{ __('messages.orders_empty') }}</h5>
                <p style="color: #888;">{{ __('messages.orders_empty_sub') }}</p>
                <a href="{{ route('products.index') }}" class="btn-cyber mt-2">
                    <i class="fas fa-shopping-bag me-2"></i> {{ __('messages.orders_explore') }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection