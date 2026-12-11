@extends('layouts.app')

@section('title', 'تفاصيل الطلب - CyberHeritage')

@section('content')
<style>
    .order-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }
    .order-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
    }
    .order-header h2 i {
        color: #c0392b;
    }
    .order-header .reference {
        color: #888;
        font-size: 14px;
    }
    .order-header .reference strong {
        color: #2d2d2d;
    }

    .order-card {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }
    .order-card .title {
        font-weight: 700;
        color: #2d2d2d;
        font-size: 16px;
        margin-bottom: 12px;
    }
    .order-card .title i {
        color: #c0392b;
        margin-left: 8px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-row .label {
        color: #888;
        font-size: 14px;
    }
    .detail-row .value {
        font-weight: 600;
        color: #2d2d2d;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .order-item:last-child {
        border-bottom: none;
    }
    .order-item img {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .order-item .info { flex: 1; }
    .order-item .info .name { font-weight: 600; color: #2d2d2d; }
    .order-item .info .category { font-size: 13px; color: #999; }
    .order-item .info .price { font-weight: 700; color: #c0392b; }
    .order-item .qty { color: #888; font-size: 14px; }
    .order-item .subtotal { font-weight: 700; color: #c0392b; }

    .badge-status {
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }
    .badge-status.confirmed { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }
    .badge-status.pending { background: rgba(243,156,18,0.1); color: #f39c12; border: 1px solid rgba(243,156,18,0.15); }
    .badge-status.cancelled { background: rgba(231,76,60,0.1); color: #e74c3c; border: 1px solid rgba(231,76,60,0.15); }
    .badge-status.processing { background: rgba(52,152,219,0.1); color: #3498db; border: 1px solid rgba(52,152,219,0.15); }
    .badge-status.shipped { background: rgba(155,89,182,0.1); color: #8e44ad; border: 1px solid rgba(155,89,182,0.15); }
    .badge-status.delivered { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }

    .btn-cancel {
        background: transparent;
        border: 2px solid #e74c3c;
        color: #e74c3c;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-cancel:hover {
        background: #e74c3c;
        color: #fff;
    }

    .btn-back {
        background: transparent;
        border: 2px solid #ddd;
        color: #888;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .btn-back:hover {
        border-color: #c0392b;
        color: #c0392b;
    }

    @media (max-width: 768px) {
        .order-header h2 { font-size: 22px; }
        .order-item { flex-wrap: wrap; }
        .order-item img { width: 50px; height: 50px; }
        .detail-row { flex-wrap: wrap; gap: 4px; }
    }
</style>

<div class="order-page">
    <div class="container">
        <div class="order-header">
            <div>
                <h2><i class="fas fa-box me-2"></i> تفاصيل الطلب</h2>
                <div class="reference">
                    <strong>رقم الطلب:</strong> {{ $order->order_reference }}
                </div>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('orders.index') }}" class="btn-back">
                    <i class="fas fa-arrow-right me-2"></i> رجوع
                </a>
                @if(in_array($order->status, ['pending', 'confirmed']))
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-cancel" onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                            <i class="fas fa-times me-2"></i> إلغاء الطلب
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- ===== حالة الطلب ===== --}}
        <div class="order-card">
            <div class="title"><i class="fas fa-info-circle"></i> حالة الطلب</div>
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <span class="badge-status {{ $order->status }}">
                    @if($order->status == 'confirmed') ✅ مؤكد
                    @elseif($order->status == 'pending') ⏳ قيد الانتظار
                    @elseif($order->status == 'cancelled') ❌ ملغي
                    @elseif($order->status == 'processing') 🔄 جاري التجهيز
                    @elseif($order->status == 'shipped') 🚚 تم الشحن
                    @elseif($order->status == 'delivered') 📦 تم التوصيل
                    @else ⏳ قيد الانتظار
                    @endif
                </span>
                <span style="color:#888;font-size:14px;">
                    <i class="fas fa-calendar-alt me-1"></i>
                    {{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d H:i') }}
                </span>
                <span style="color:#888;font-size:14px;">
                    <i class="fas fa-credit-card me-1"></i>
                    {{ $order->payment_method == 'wallet' ? '💰 المحفظة' : '💳 بطاقة' }}
                </span>
            </div>
        </div>

        <div class="row g-4">
            {{-- ===== معلومات الشحن ===== --}}
            <div class="col-md-5">
                <div class="order-card">
                    <div class="title"><i class="fas fa-truck"></i> معلومات الشحن</div>
                    <div class="detail-row">
                        <span class="label">العنوان</span>
                        <span class="value">{{ $order->shipping_address ?? 'غير محدد' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">المدينة</span>
                        <span class="value">{{ $order->shipping_city ?? 'غير محدد' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">رقم الهاتف</span>
                        <span class="value">{{ $order->shipping_phone ?? 'غير محدد' }}</span>
                    </div>
                    @if($order->notes)
                    <div class="detail-row">
                        <span class="label">ملاحظات</span>
                        <span class="value">{{ $order->notes }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ===== ملخص الطلب ===== --}}
            <div class="col-md-7">
                <div class="order-card">
                    <div class="title"><i class="fas fa-shopping-bag"></i> المنتجات</div>
                    @foreach($order->items as $item)
                    <div class="order-item">
                        <img src="{{ asset('storage/' . $item->product->image_url) }}" 
                             alt="{{ $item->product->name }}"
                             onerror="this.src='https://via.placeholder.com/60x60?text={{ urlencode(substr($item->product->name, 0, 2)) }}'">
                        <div class="info">
                            <div class="name">{{ $item->product->name }}</div>
                            <div class="category">{{ $item->product->category }}</div>
                            <div class="price">${{ number_format($item->price, 2) }}</div>
                        </div>
                        <div class="qty">× {{ $item->quantity }}</div>
                        <div class="subtotal">${{ number_format($item->price * $item->quantity, 2) }}</div>
                    </div>
                    @endforeach

                    <hr style="border-color:#eee; margin:12px 0;">

                    <div class="detail-row">
                        <span class="label">عدد المنتجات</span>
                        <span class="value">{{ $order->items->sum('quantity') }}</span>
                    </div>
                    <div class="detail-row" style="border-bottom:2px solid #ddd; padding-bottom:12px;">
                        <span class="label" style="font-size:16px; font-weight:700;">الإجمالي</span>
                        <span class="value" style="font-size:18px; color:#c0392b;">${{ number_format($order->total_price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection