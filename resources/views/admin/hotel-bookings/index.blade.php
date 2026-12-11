@extends('layouts.app')

@section('title', 'حجوزات الفنادق - CyberHeritage')

@section('content')
<style>
    .bookings-page {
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
    .table-wrapper {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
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
    .badge-status.confirmed { background: rgba(39,174,96,0.1); color: #27ae60; border: 1px solid rgba(39,174,96,0.15); }
    .badge-status.pending { background: rgba(243,156,18,0.1); color: #f39c12; border: 1px solid rgba(243,156,18,0.15); }
    .badge-status.cancelled { background: rgba(231,76,60,0.1); color: #e74c3c; border: 1px solid rgba(231,76,60,0.15); }
    .badge-status.completed { background: rgba(52,152,219,0.1); color: #3498db; border: 1px solid rgba(52,152,219,0.15); }
</style>

<div class="bookings-page">
    <div class="container">
        <div class="page-header">
            <div>
                <h2><i class="fas fa-calendar-check me-2"></i> حجوزات الفنادق</h2>
                <p>عرض وإدارة جميع حجوزات الفنادق</p>
            </div>
            <div>
                <span style="color:#aaa;font-size:13px;">
                    <i class="fas fa-clock me-1"></i>
                    آخر تحديث: {{ now()->format('H:i:s') }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-wrapper">
            @if($bookings->count() > 0)
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المستخدم</th>
                                <th>الفندق</th>
                                <th>الدخول</th>
                                <th>الخروج</th>
                                <th>الغرف</th>
                                <th>الضيوف</th>
                                <th>السعر</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr>
                                <td style="font-weight:600;color:#888;">#{{ $booking->id }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#c0392b,#e74c3c);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">
                                            {{ substr($booking->user->name ?? 'U', 0, 2) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600;color:#2d2d2d;">{{ $booking->user->name ?? 'غير معروف' }}</div>
                                            <div style="font-size:11px;color:#aaa;">{{ $booking->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight:600;">{{ $booking->hotel->name ?? 'غير معروف' }}</span>
                                    <br>
                                    <span style="font-size:11px;color:#888;">{{ $booking->hotel->location ?? '' }}</span>
                                </td>
                                <td style="color:#888;">{{ \Carbon\Carbon::parse($booking->check_in)->format('Y-m-d') }}</td>
                                <td style="color:#888;">{{ \Carbon\Carbon::parse($booking->check_out)->format('Y-m-d') }}</td>
                                <td style="text-align:center;">{{ $booking->rooms }}</td>
                                <td style="text-align:center;">{{ $booking->guests }}</td>
                                <td style="font-weight:700;color:#c0392b;">${{ number_format($booking->total_price ?? 0, 2) }}</td>
                                <td>
                                    <span class="badge-status {{ $booking->status ?? 'pending' }}">
                                        @if(($booking->status ?? 'pending') == 'confirmed') ✅ مؤكد
                                        @elseif(($booking->status ?? 'pending') == 'pending') ⏳ قيد الانتظار
                                        @elseif(($booking->status ?? 'pending') == 'cancelled') ❌ ملغي
                                        @elseif(($booking->status ?? 'pending') == 'completed') 📋 مكتمل
                                        @else ⏳ قيد الانتظار
                                        @endif
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $bookings->links() }}
                </div>
            @else
                <div class="text-center py-5" style="color:#aaa;">
                    <div style="font-size:56px;opacity:0.2;margin-bottom:10px;">📋</div>
                    <p>لا توجد حجوزات فنادق حتى الآن</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection