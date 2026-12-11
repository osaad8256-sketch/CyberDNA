@extends('layouts.app')

@section('title', 'تقارير المنتجات - CyberHeritage')

@section('content')
<style>
    .reports-page {
        background: #f8f6f4;
        padding: 20px 0 40px;
        min-height: 80vh;
    }
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }
    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #2d2d2d;
    }
    .page-header h2 i {
        color: #c0392b;
    }
    .page-header p {
        color: #999;
        margin: 0;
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
        padding: 20px;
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

    .table-wrapper {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 25px;
    }
    .table-wrapper .title {
        font-weight: 700;
        color: #2d2d2d;
        font-size: 16px;
        margin-bottom: 12px;
    }
    .table-wrapper .title i {
        color: #c0392b;
        margin-left: 8px;
    }
    .table-wrapper table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .table-wrapper thead th {
        padding: 12px 10px;
        text-align: right;
        border-bottom: 2px solid rgba(0,0,0,0.04);
        font-weight: 700;
        color: #888;
        font-size: 12px;
        text-transform: uppercase;
    }
    .table-wrapper tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        color: #555;
        vertical-align: middle;
    }
    .table-wrapper tbody tr:hover {
        background: rgba(192,57,43,0.02);
    }

    .badge-status {
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
    .badge-status.completed { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }
    .badge-status.pending { background: rgba(243,156,18,0.1); color: #f39c12; border: 1px solid rgba(243,156,18,0.15); }
    .badge-status.cancelled { background: rgba(231,76,60,0.1); color: #e74c3c; border: 1px solid rgba(231,76,60,0.15); }
    .badge-status.confirmed { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }

    .img-thumb {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
    }

    @media (max-width: 768px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 576px) {
        .stat-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="reports-page">
    <div class="container">
        <div class="page-header">
            <div>
                <h2><i class="fas fa-chart-bar me-2"></i> تقارير المنتجات والمبيعات</h2>
                <p>عرض جميع المنتجات وطلبات الشراء والإحصائيات</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('admin.products') }}" class="btn btn-cyber">
                    <i class="fas fa-arrow-right me-2"></i> إدارة المنتجات
                </a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-cyber-outline">
                    <i class="fas fa-plus me-2"></i> إضافة منتج
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ===== الإحصائيات ===== --}}
        <div class="stat-grid">
            <div class="stat-box">
                <div class="number" style="color: #3498db;">{{ $totalProducts ?? 0 }}</div>
                <div class="label">📦 إجمالي المنتجات</div>
            </div>
            <div class="stat-box">
                <div class="number" style="color: #27ae60;">{{ $totalOrders ?? 0 }}</div>
                <div class="label">🛒 إجمالي الطلبات</div>
            </div>
            <div class="stat-box">
                <div class="number" style="color: #f39c12;">${{ number_format($totalRevenue ?? 0, 2) }}</div>
                <div class="label">💰 إجمالي الإيرادات</div>
            </div>
            <div class="stat-box">
                <div class="number" style="color: #8e44ad;">{{ $totalCustomers ?? 0 }}</div>
                <div class="label">👥 عدد العملاء</div>
            </div>
        </div>

        {{-- ===== المنتجات ===== --}}
        <div class="table-wrapper">
            <div class="title"><i class="fas fa-box"></i> قائمة المنتجات</div>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المنتج</th>
                            <th>التصنيف</th>
                            <th>السعر</th>
                            <th>المخزون</th>
                            <th>الطلبات</th>
                            <th>الإيرادات</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products ?? [] as $product)
                        <tr>
                            <td>#{{ $product->id }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    @if($product->image_url)
                                        <img src="{{ asset('storage/' . $product->image_url) }}" 
                                             class="img-thumb"
                                             onerror="this.src='https://via.placeholder.com/40x40?text={{ urlencode(substr($product->name, 0, 2)) }}'">
                                    @else
                                        <div style="width:40px;height:40px;background:#f0ebe6;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#ccc;">📦</div>
                                    @endif
                                    <span style="font-weight:600;">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td>
                                @if($product->category == 'تماثيل') 🏺
                                @elseif($product->category == 'برديات') 📜
                                @elseif($product->category == 'مشغولات فضية') 💍
                                @elseif($product->category == 'حرف يدوية') 🧺
                                @elseif($product->category == 'سبح ومجوهرات') 📿
                                @else 🛍️
                                @endif
                                {{ $product->category }}
                            </td>
                            <td style="font-weight:700;color:#c0392b;">${{ number_format($product->price, 2) }}</td>
                            <td>
                                <span style="color:{{ $product->stock > 10 ? '#27ae60' : ($product->stock > 0 ? '#f39c12' : '#e74c3c') }};font-weight:600;">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>{{ $product->order_items_count ?? 0 }}</td>
                            <td style="font-weight:700;color:#27ae60;">
                                ${{ number_format(($product->order_items_count ?? 0) * $product->price, 2) }}
                            </td>
                            <td>
                                <span class="badge-status {{ $product->is_active ? 'confirmed' : 'cancelled' }}">
                                    {{ $product->is_active ? '✅ نشط' : '❌ غير نشط' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4" style="color:#aaa;">
                                <div style="font-size:40px;opacity:0.2;margin-bottom:8px;">🛍️</div>
                                <p>لا توجد منتجات</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ===== الطلبات ===== --}}
        <div class="table-wrapper">
            <div class="title"><i class="fas fa-shopping-cart"></i> آخر الطلبات</div>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العميل</th>
                            <th>المنتجات</th>
                            <th>الإجمالي</th>
                            <th>طريقة الدفع</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders ?? [] as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td style="font-weight:600;">{{ $order->user->name ?? 'غير معروف' }}</td>
                            <td>{{ $order->items->sum('quantity') }} منتج</td>
                            <td style="font-weight:700;color:#c0392b;">${{ number_format($order->total_price, 2) }}</td>
                            <td>{{ $order->payment_method == 'wallet' ? '💰 محفظة' : '💳 بطاقة' }}</td>
                            <td>
                                <span class="badge-status {{ $order->status }}">
                                    @if($order->status == 'confirmed') ✅ مؤكد
                                    @elseif($order->status == 'pending') ⏳ قيد الانتظار
                                    @elseif($order->status == 'cancelled') ❌ ملغي
                                    @elseif($order->status == 'delivered') 📦 تم التوصيل
                                    @else ⏳ قيد الانتظار
                                    @endif
                                </span>
                            </td>
                            <td style="color:#888;font-size:13px;">{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4" style="color:#aaa;">
                                <div style="font-size:40px;opacity:0.2;margin-bottom:8px;">📦</div>
                                <p>لا توجد طلبات</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection