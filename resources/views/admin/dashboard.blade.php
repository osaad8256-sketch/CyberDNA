@extends('layouts.app')

@section('title', 'لوحة تحكم الأدمن - CyberHeritage')

@section('content')
<style>
    /* ============================================================
       لوحة تحكم الأدمن - تصميم عصري
       ============================================================ */
    .admin-dashboard {
        background: #f0f2f5;
        padding: 20px 0 40px;
        min-height: 80vh;
    }

    /* ===== الهيدر ===== */
    .admin-header {
        background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
        border-radius: 20px;
        padding: 30px 35px;
        color: #fff;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }
    .admin-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(192, 57, 43, 0.08);
        border-radius: 50%;
    }
    .admin-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 200px;
        height: 200px;
        background: rgba(243, 156, 18, 0.05);
        border-radius: 50%;
    }
    .admin-header .content {
        position: relative;
        z-index: 1;
    }
    .admin-header h2 {
        font-weight: 900;
        font-size: 28px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .admin-header p {
        color: rgba(255,255,255,0.4);
        margin: 4px 0 0;
        font-size: 14px;
    }
    .admin-header .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 18px;
        border-radius: 50px;
        background: rgba(39, 174, 96, 0.15);
        border: 1px solid rgba(39, 174, 96, 0.2);
        color: #4ade80;
        font-size: 13px;
        font-weight: 600;
    }
    .admin-header .badge-status .dot {
        width: 8px;
        height: 8px;
        background: #4ade80;
        border-radius: 50%;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    /* ===== البطاقات ===== */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }
    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.08);
    }
    .stat-card .icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 60px;
        opacity: 0.04;
    }
    .stat-card .number {
        font-size: 28px;
        font-weight: 900;
        line-height: 1.2;
    }
    .stat-card .label {
        font-size: 13px;
        color: #999;
        margin-top: 2px;
    }
    .stat-card .trend {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 50px;
        margin-top: 6px;
    }
    .stat-card .trend.up { background: rgba(39,174,96,0.08); color: #27ae60; }
    .stat-card .trend.down { background: rgba(231,76,60,0.08); color: #e74c3c; }
    .stat-card .trend.neutral { background: rgba(243,156,18,0.08); color: #f39c12; }

    /* ===== بطاقات الإحصائيات الصغيرة ===== */
    .stat-mini-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }
    .stat-mini {
        background: #fff;
        border-radius: 14px;
        padding: 14px 18px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.3s ease;
    }
    .stat-mini:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }
    .stat-mini .icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .stat-mini .icon.blue { background: rgba(52,152,219,0.08); color: #3498db; }
    .stat-mini .icon.green { background: rgba(39,174,96,0.08); color: #27ae60; }
    .stat-mini .icon.orange { background: rgba(243,156,18,0.08); color: #f39c12; }
    .stat-mini .icon.red { background: rgba(231,76,60,0.08); color: #e74c3c; }
    .stat-mini .icon.purple { background: rgba(142,68,173,0.08); color: #8e44ad; }
    .stat-mini .info { flex: 1; }
    .stat-mini .info .number { font-size: 20px; font-weight: 800; color: #2d2d2d; }
    .stat-mini .info .label { font-size: 12px; color: #999; }

    /* ===== الجداول ===== */
    .table-section {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }
    .table-section .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .table-section .header h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .table-section .header h5 i {
        color: #c0392b;
    }
    .table-section .header .count {
        font-size: 13px;
        color: #999;
    }
    .table-section table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .table-section thead th {
        padding: 10px 12px;
        text-align: right;
        border-bottom: 2px solid rgba(0,0,0,0.04);
        font-weight: 700;
        color: #888;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table-section tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        color: #555;
        vertical-align: middle;
    }
    .table-section tbody tr {
        transition: all 0.3s ease;
    }
    .table-section tbody tr:hover {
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

    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-cell .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    /* ===== الرسوم البيانية ===== */
    .chart-container {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }
    .chart-container .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .chart-container .header h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
    }
    .chart-container canvas {
        max-height: 280px;
    }

    /* ===== التوصيات ===== */
    .tips-section {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }
    .tips-section .tip-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: #f8f6f4;
        border-radius: 10px;
        margin-bottom: 8px;
        border-right: 3px solid #c0392b;
        transition: all 0.3s ease;
    }
    .tips-section .tip-item:hover {
        background: #f0ebe6;
        transform: translateX(3px);
    }
    .tips-section .tip-item .icon { font-size: 20px; }
    .tips-section .tip-item .text { flex: 1; font-size: 14px; color: #555; }

    /* ===== استجابة ===== */
    @media (max-width: 992px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
        .stat-mini-grid { grid-template-columns: repeat(2, 1fr); }
        .admin-header h2 { font-size: 22px; }
    }
    @media (max-width: 768px) {
        .stat-grid { grid-template-columns: 1fr; }
        .stat-mini-grid { grid-template-columns: 1fr; }
        .admin-header { padding: 20px; }
        .admin-header h2 { font-size: 18px; }
        .table-section { padding: 12px; overflow-x: auto; }
        .chart-container { padding: 12px; }
    }
    @media (max-width: 576px) {
        .admin-header h2 { font-size: 16px; }
        .stat-card .number { font-size: 22px; }
        .stat-mini .info .number { font-size: 17px; }
    }

    /* ===== أنيميشن التحميل ===== */
    .fade-in {
        animation: fadeInUp 0.6s ease both;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-in:nth-child(1) { animation-delay: 0.05s; }
    .fade-in:nth-child(2) { animation-delay: 0.10s; }
    .fade-in:nth-child(3) { animation-delay: 0.15s; }
    .fade-in:nth-child(4) { animation-delay: 0.20s; }
    .fade-in:nth-child(5) { animation-delay: 0.25s; }
    .fade-in:nth-child(6) { animation-delay: 0.30s; }
    .fade-in:nth-child(7) { animation-delay: 0.35s; }
    .fade-in:nth-child(8) { animation-delay: 0.40s; }
</style>

<div class="admin-dashboard">
    <div class="container">

        <!-- ============================================================
        الهيدر
        ============================================================ -->
        <div class="admin-header fade-in">
            <div class="content">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2>👑 لوحة تحكم الأدمن</h2>
                        <p>مرحباً بك في لوحة إدارة CyberHeritage • {{ now()->format('Y-m-d H:i') }}</p>
                    </div>
                    <div class="d-flex gap-3 mt-2 mt-md-0">
                        <span class="badge-status">
                            <span class="dot"></span>
                            النظام نشط
                        </span>
                        <span style="color: rgba(255,255,255,0.3); font-size: 13px;">
                            <i class="fas fa-users"></i> {{ $totalUsers }} مستخدم
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
        الإحصائيات الرئيسية
        ============================================================ -->
        <div class="stat-grid">
            <div class="stat-card fade-in">
                <div class="icon-bg">👥</div>
                <div class="number" style="color: #3498db;">{{ $totalUsers }}</div>
                <div class="label"><i class="fas fa-users me-1"></i> إجمالي المستخدمين</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> +{{ $newUsersToday }} اليوم</div>
            </div>
            <div class="stat-card fade-in">
                <div class="icon-bg">🎫</div>
                <div class="number" style="color: #27ae60;">{{ $totalTickets }}</div>
                <div class="label"><i class="fas fa-ticket-alt me-1"></i> إجمالي التذاكر</div>
                <div class="trend neutral"><i class="fas fa-minus"></i> {{ $pendingTickets }} معلقة</div>
            </div>
            <div class="stat-card fade-in">
                <div class="icon-bg">💰</div>
                <div class="number" style="color: #f39c12;">${{ number_format($totalRevenue, 2) }}</div>
                <div class="label"><i class="fas fa-dollar-sign me-1"></i> إجمالي الإيرادات</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> ${{ number_format($revenueToday, 2) }} اليوم</div>
            </div>
            <div class="stat-card fade-in">
                <div class="icon-bg">🛡️</div>
                <div class="number" style="color: #e74c3c;">{{ $suspiciousLogs }}</div>
                <div class="label"><i class="fas fa-shield-alt me-1"></i> نشاط مشبوه</div>
                <div class="trend down"><i class="fas fa-arrow-down"></i> {{ $criticalLogs }} حرجة</div>
            </div>
        </div>

        <!-- ============================================================
        إحصائيات صغيرة
        ============================================================ -->
        <div class="stat-mini-grid">
            <div class="stat-mini fade-in">
                <div class="icon green">✅</div>
                <div class="info">
                    <div class="number">{{ $confirmedTickets }}</div>
                    <div class="label">تذاكر مؤكدة</div>
                </div>
            </div>
            <div class="stat-mini fade-in">
                <div class="icon blue">📋</div>
                <div class="info">
                    <div class="number">{{ $totalBookings }}</div>
                    <div class="label">حجوزات سياحية</div>
                </div>
            </div>
            <div class="stat-mini fade-in">
                <div class="icon orange">🏨</div>
                <div class="info">
                    <div class="number">{{ $totalHotelBookings }}</div>
                    <div class="label">حجوزات فنادق</div>
                </div>
            </div>
            <div class="stat-mini fade-in">
                <div class="icon purple">🛍️</div>
                <div class="info">
                    <div class="number">{{ $totalOrders }}</div>
                    <div class="label">طلبات المتجر</div>
                </div>
            </div>
        </div>

        <!-- ============================================================
        الرسوم البيانية
        ============================================================ -->
        <div class="row g-4">
            <!-- ===== الرسم البياني 1: النشاطات ===== -->
            <div class="col-lg-8">
                <div class="chart-container fade-in">
                    <div class="header">
                        <h5><i class="fas fa-chart-line" style="color: #c0392b;"></i> النشاطات خلال الأيام السبعة الأخيرة</h5>
                        <span class="count" style="color:#999;font-size:13px;">آخر 7 أيام</span>
                    </div>
                    <canvas id="activityChart"></canvas>
                </div>
            </div>

            <!-- ===== الرسم البياني 2: توزيع التذاكر ===== -->
            <div class="col-lg-4">
                <div class="chart-container fade-in">
                    <div class="header">
                        <h5><i class="fas fa-chart-pie" style="color: #c0392b;"></i> حالة التذاكر</h5>
                        <span class="count" style="color:#999;font-size:13px;">التوزيع</span>
                    </div>
                    <canvas id="ticketStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <!-- ===== الرسم البياني 3: الوجهات الأكثر حجزاً ===== -->
            <div class="col-lg-6">
                <div class="chart-container fade-in">
                    <div class="header">
                        <h5><i class="fas fa-trophy" style="color: #f39c12;"></i> الوجهات الأكثر حجزاً</h5>
                        <span class="count" style="color:#999;font-size:13px;">الأكثر طلباً</span>
                    </div>
                    <canvas id="topAttractionsChart"></canvas>
                </div>
            </div>

            <!-- ===== الرسم البياني 4: أدوار المستخدمين ===== -->
            <div class="col-lg-6">
                <div class="chart-container fade-in">
                    <div class="header">
                        <h5><i class="fas fa-user-tag" style="color: #8e44ad;"></i> أدوار المستخدمين</h5>
                        <span class="count" style="color:#999;font-size:13px;">التوزيع</span>
                    </div>
                    <canvas id="userRolesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- ============================================================
        تحليلات إضافية
        ============================================================ -->
        <div class="stat-mini-grid mt-3">
            <div class="stat-mini fade-in">
                <div class="icon blue">📊</div>
                <div class="info">
                    <div class="number">{{ $todayVisits }}</div>
                    <div class="label">زيارات اليوم</div>
                </div>
            </div>
            <div class="stat-mini fade-in">
                <div class="icon green">📈</div>
                <div class="info">
                    <div class="number">{{ $avgDailyVisits }}</div>
                    <div class="label">متوسط الزيارات اليومي</div>
                </div>
            </div>
            <div class="stat-mini fade-in">
                <div class="icon orange">⏱️</div>
                <div class="info">
                    <div class="number">{{ $avgSessionTime }} د</div>
                    <div class="label">متوسط وقت الجلسة</div>
                </div>
            </div>
            <div class="stat-mini fade-in">
                <div class="icon purple">📱</div>
                <div class="info">
                    <div class="number">{{ $activeUsers }}</div>
                    <div class="label">مستخدمين نشطين (30 يوم)</div>
                </div>
            </div>
        </div>

        <!-- ============================================================
        التوصيات
        ============================================================ -->
        <div class="tips-section fade-in">
            <h5 class="fw-bold mb-3" style="color:#2d2d2d;">
                <i class="fas fa-lightbulb" style="color: #f39c12;"></i> توصيات وإحصائيات سريعة
            </h5>
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="tip-item">
                        <span class="icon">📈</span>
                        <span class="text">نمو المستخدمين: <strong>{{ $growthRate }}%</strong> خلال الأسبوع</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tip-item">
                        <span class="icon">🎫</span>
                        <span class="text">التذاكر المؤكدة: <strong>{{ $confirmedTickets }}</strong></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tip-item">
                        <span class="icon">💰</span>
                        <span class="text">إيرادات التذاكر: <strong>${{ number_format($ticketRevenue, 2) }}</strong></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tip-item">
                        <span class="icon">🏨</span>
                        <span class="text">إيرادات الفنادق: <strong>${{ number_format($hotelRevenue, 2) }}</strong></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tip-item">
                        <span class="icon">🛍️</span>
                        <span class="text">إيرادات المتجر: <strong>${{ number_format($orderRevenue, 2) }}</strong></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tip-item">
                        <span class="icon">🛡️</span>
                        <span class="text">سجلات أمان: <strong>{{ $totalSecurityLogs }}</strong> ({{ $suspiciousLogs }} مشبوه)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
        آخر التذاكر
        ============================================================ -->
        <div class="table-section fade-in">
            <div class="header">
                <h5><i class="fas fa-ticket-alt"></i> آخر التذاكر <span class="count">({{ $recentTickets->count() }})</span></h5>
                <a href="{{ route('admin.tickets') }}" style="color:#c0392b;text-decoration:none;font-weight:600;font-size:13px;">
                    عرض الكل <i class="fas fa-arrow-left ms-1"></i>
                </a>
            </div>
            @if($recentTickets->count() > 0)
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>الوجهة</th>
                                <th>السعر</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTickets as $ticket)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">{{ substr($ticket->user->name ?? 'U', 0, 2) }}</div>
                                        <span style="font-weight:600;font-size:13px;">{{ $ticket->user->name ?? 'غير معروف' }}</span>
                                    </div>
                                </td>
                                <td>{{ $ticket->attraction->name ?? 'غير معروف' }}</td>
                                <td style="font-weight:700;color:#c0392b;">${{ $ticket->total_price }}</td>
                                <td>
                                    <span class="badge-status {{ $ticket->status }}">
                                        {{ $ticket->status == 'confirmed' ? '✅ مؤكد' : ($ticket->status == 'pending' ? '⏳ معلقة' : '❌ ملغي') }}
                                    </span>
                                </td>
                                <td style="color:#888;font-size:13px;">{{ $ticket->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4" style="color:#aaa;">لا توجد تذاكر</div>
            @endif
        </div>

        <!-- ============================================================
        آخر الحجوزات
        ============================================================ -->
        <div class="table-section fade-in">
            <div class="header">
                <h5><i class="fas fa-calendar-check"></i> آخر الحجوزات <span class="count">({{ $recentBookings->count() }})</span></h5>
                <a href="{{ route('admin.bookings') }}" style="color:#c0392b;text-decoration:none;font-weight:600;font-size:13px;">
                    عرض الكل <i class="fas fa-arrow-left ms-1"></i>
                </a>
            </div>
            @if($recentBookings->count() > 0)
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>الوجهة</th>
                                <th>التاريخ</th>
                                <th>السعر</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBookings as $booking)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">{{ substr($booking->user->name ?? 'U', 0, 2) }}</div>
                                        <span style="font-weight:600;font-size:13px;">{{ $booking->user->name ?? 'غير معروف' }}</span>
                                    </div>
                                </td>
                                <td>{{ $booking->attraction->name ?? 'غير معروف' }}</td>
                                <td style="color:#888;font-size:13px;">{{ $booking->visit_date }}</td>
                                <td style="font-weight:700;color:#c0392b;">${{ $booking->total_price }}</td>
                                <td>
                                    <span class="badge-status {{ $booking->status }}">
                                        {{ $booking->status == 'confirmed' ? '✅ مؤكد' : ($booking->status == 'pending' ? '⏳ معلق' : '❌ ملغي') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4" style="color:#aaa;">لا توجد حجوزات</div>
            @endif
        </div>

        <!-- ============================================================
        آخر الطلبات
        ============================================================ -->
        <div class="table-section fade-in">
            <div class="header">
                <h5><i class="fas fa-shopping-cart"></i> آخر الطلبات <span class="count">({{ $recentOrders->count() }})</span></h5>
                <a href="{{ route('admin.products') }}" style="color:#c0392b;text-decoration:none;font-weight:600;font-size:13px;">
                    عرض الكل <i class="fas fa-arrow-left ms-1"></i>
                </a>
            </div>
            @if($recentOrders->count() > 0)
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>رقم الطلب</th>
                                <th>الإجمالي</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">{{ substr($order->user->name ?? 'U', 0, 2) }}</div>
                                        <span style="font-weight:600;font-size:13px;">{{ $order->user->name ?? 'غير معروف' }}</span>
                                    </div>
                                </td>
                                <td style="font-weight:600;color:#2d2d2d;font-size:13px;">{{ $order->order_reference }}</td>
                                <td style="font-weight:700;color:#c0392b;">${{ $order->total_price }}</td>
                                <td>
                                    <span class="badge-status {{ $order->status }}">
                                        {{ $order->status == 'confirmed' ? '✅ مؤكد' : ($order->status == 'pending' ? '⏳ معلق' : '❌ ملغي') }}
                                    </span>
                                </td>
                                <td style="color:#888;font-size:13px;">{{ $order->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4" style="color:#aaa;">لا توجد طلبات</div>
            @endif
        </div>

        <!-- ============================================================
        آخر المستخدمين
        ============================================================ -->
        <div class="table-section fade-in">
            <div class="header">
                <h5><i class="fas fa-user-plus"></i> آخر المستخدمين المسجلين <span class="count">({{ $recentUsers->count() }})</span></h5>
                <a href="{{ route('admin.users') }}" style="color:#c0392b;text-decoration:none;font-weight:600;font-size:13px;">
                    عرض الكل <i class="fas fa-arrow-left ms-1"></i>
                </a>
            </div>
            @if($recentUsers->count() > 0)
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الدور</th>
                                <th>التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">{{ substr($user->name, 0, 2) }}</div>
                                        <span style="font-weight:600;font-size:13px;">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td style="color:#888;font-size:13px;">{{ $user->email }}</td>
                                <td>
                                    <span class="badge-status" style="background:{{ $user->role == 'admin' ? 'rgba(192,57,43,0.1)' : 'rgba(52,152,219,0.1)' }}; color:{{ $user->role == 'admin' ? '#c0392b' : '#3498db' }}; border-color:{{ $user->role == 'admin' ? 'rgba(192,57,43,0.15)' : 'rgba(52,152,219,0.15)' }};">
                                        {{ $user->role == 'admin' ? '👑 أدمن' : ($user->role == 'employee' ? '👔 موظف' : '👤 مستخدم') }}
                                    </span>
                                </td>
                                <td style="color:#888;font-size:13px;">{{ $user->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4" style="color:#aaa;">لا يوجد مستخدمين</div>
            @endif
        </div>

    </div>
</div>

<!-- ============================================================
سكريبتات الرسوم البيانية
============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ===== الألوان =====
    const colors = {
        blue: '#3498db',
        green: '#27ae60',
        orange: '#f39c12',
        red: '#e74c3c',
        purple: '#8e44ad',
        teal: '#1abc9c',
        pink: '#e84393',
        yellow: '#f1c40f'
    };

    const colorAlpha = {
        blue: 'rgba(52,152,219,0.1)',
        green: 'rgba(39,174,96,0.1)',
        orange: 'rgba(243,156,18,0.1)',
        red: 'rgba(231,76,60,0.1)',
        purple: 'rgba(142,68,173,0.1)',
        teal: 'rgba(26,188,156,0.1)',
        pink: 'rgba(232,67,147,0.1)'
    };

    // ============================================================
    // 1. رسم بياني للنشاطات
    // ============================================================
    const ctx1 = document.getElementById('activityChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($chartDays),
            datasets: [
                {
                    label: 'التذاكر',
                    data: @json($chartTickets),
                    backgroundColor: 'rgba(52,152,219,0.6)',
                    borderColor: '#3498db',
                    borderWidth: 2,
                    borderRadius: 4,
                },
                {
                    label: 'الحجوزات',
                    data: @json($chartBookings),
                    backgroundColor: 'rgba(39,174,96,0.6)',
                    borderColor: '#27ae60',
                    borderWidth: 2,
                    borderRadius: 4,
                },
                {
                    label: 'الطلبات',
                    data: @json($chartOrders),
                    backgroundColor: 'rgba(243,156,18,0.6)',
                    borderColor: '#f39c12',
                    borderWidth: 2,
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: 'Cairo', size: 12 },
                        boxWidth: 12,
                        padding: 15,
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { font: { family: 'Cairo', size: 11 }, stepSize: 1 }
                },
                x: {
                    ticks: { font: { family: 'Cairo', size: 11 } }
                }
            }
        }
    });

    // ============================================================
    // 2. رسم بياني لحالة التذاكر
    // ============================================================
    const ctx2 = document.getElementById('ticketStatusChart').getContext('2d');
    const ticketStatusData = @json($ticketStatusData);
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['✅ مؤكد', '⏳ معلق', '❌ ملغي'],
            datasets: [{
                data: [ticketStatusData.confirmed, ticketStatusData.pending, ticketStatusData.cancelled],
                backgroundColor: ['#27ae60', '#f39c12', '#e74c3c'],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { family: 'Cairo', size: 12 },
                        boxWidth: 12,
                        padding: 12,
                    }
                }
            },
            cutout: '65%',
        }
    });

    // ============================================================
    // 3. رسم بياني للوجهات الأكثر حجزاً
    // ============================================================
    const ctx3 = document.getElementById('topAttractionsChart').getContext('2d');
    const attractionNames = @json($topAttractionNames);
    const attractionCounts = @json($topAttractionCounts);
    const attractionColors = ['#3498db', '#27ae60', '#f39c12', '#8e44ad', '#e74c3c'];
    new Chart(ctx3, {
        type: 'horizontalBar',
        data: {
            labels: attractionNames.length > 0 ? attractionNames : ['لا توجد بيانات'],
            datasets: [{
                label: 'عدد الحجوزات',
                data: attractionCounts.length > 0 ? attractionCounts : [0],
                backgroundColor: attractionCounts.length > 0 ? attractionColors : ['#ddd'],
                borderColor: attractionCounts.length > 0 ? attractionColors : ['#ddd'],
                borderWidth: 2,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false,
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { font: { family: 'Cairo', size: 11 }, stepSize: 1 }
                },
                y: {
                    ticks: { font: { family: 'Cairo', size: 11 } }
                }
            }
        }
    });

    // ============================================================
    // 4. رسم بياني لأدوار المستخدمين
    // ============================================================
    const ctx4 = document.getElementById('userRolesChart').getContext('2d');
    const userRoles = @json($userRoles);
    new Chart(ctx4, {
        type: 'pie',
        data: {
            labels: ['👑 أدمن', '👤 مستخدم', '👔 موظف'],
            datasets: [{
                data: [userRoles.admin, userRoles.user, userRoles.employee],
                backgroundColor: ['#e74c3c', '#3498db', '#f39c12'],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { family: 'Cairo', size: 12 },
                        boxWidth: 12,
                        padding: 12,
                    }
                }
            },
            cutout: '65%',
        }
    });

});
</script>
@endsection