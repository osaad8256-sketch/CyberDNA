@extends('layouts.app')

@section('title', 'تحليلات الأمان - CyberDNA')

@section('content')
<style>
    /* ===== الأنماط الأساسية ===== */
    .security-page {
        background: linear-gradient(135deg, #f8f9fc 0%, #eef1f5 100%);
        padding: 20px 0 40px;
        min-height: 80vh;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }
    .page-header h2 {
        font-size: 28px;
        font-weight: 800;
        color: #2d2d2d;
        margin: 0;
    }
    .page-header h2 i {
        color: #c0392b;
    }
    .page-header p {
        color: #888;
        margin: 0;
        font-size: 14px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        background: rgba(39, 174, 96, 0.08);
        color: #27ae60;
        border: 1px solid rgba(39, 174, 96, 0.15);
        animation: pulse-badge 2s infinite;
    }
    .status-badge .dot {
        width: 8px;
        height: 8px;
        background: #27ae60;
        border-radius: 50%;
        animation: pulse-dot 1.5s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.7); }
    }
    @keyframes pulse-badge {
        0%, 100% { box-shadow: 0 0 0 0 rgba(39, 174, 96, 0); }
        50% { box-shadow: 0 0 20px rgba(39, 174, 96, 0.08); }
    }

    /* ===== بطاقات الإحصائيات ===== */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }
    .stat-card {
        background: #fff;
        border-radius: 18px;
        padding: 20px 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        cursor: default;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
        border-color: rgba(0,0,0,0.06);
    }
    .stat-card .icon-bg {
        position: absolute;
        right: -5px;
        bottom: -5px;
        font-size: 56px;
        opacity: 0.04;
        pointer-events: none;
    }
    .stat-card .number {
        font-size: 32px;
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

    /* ===== مستويات المخاطر ===== */
    .risk-levels {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 25px;
    }
    .risk-card {
        padding: 16px 18px;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: default;
        background: #fff;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .risk-card:hover {
        transform: scale(1.02);
    }
    .risk-card .icon { font-size: 32px; }
    .risk-card .name { font-weight: 700; font-size: 16px; }
    .risk-card .range { font-size: 12px; color: #888; }
    .risk-card .action { font-size: 13px; font-weight: 600; margin-top: 4px; }
    .risk-card.active {
        border-color: var(--color);
        background: var(--bg);
    }
    .risk-card.low { --color: #27ae60; --bg: rgba(39,174,96,0.04); }
    .risk-card.medium { --color: #f39c12; --bg: rgba(243,156,18,0.04); }
    .risk-card.high { --color: #e67e22; --bg: rgba(230,126,34,0.04); }
    .risk-card.critical { --color: #e74c3c; --bg: rgba(231,76,60,0.04); }
    .risk-card.low.active { border-color: #27ae60; }
    .risk-card.medium.active { border-color: #f39c12; }
    .risk-card.high.active { border-color: #e67e22; }
    .risk-card.critical.active { border-color: #e74c3c; }

    /* ===== الجدول ===== */
    .table-wrapper {
        background: #fff;
        border-radius: 18px;
        padding: 20px 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .table-wrapper .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .table-wrapper .table-header h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .table-wrapper .table-header h5 i {
        color: #f39c12;
    }
    .table-wrapper .table-header .count {
        font-size: 13px;
        color: #999;
        font-weight: 400;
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
        letter-spacing: 0.5px;
    }
    .table-wrapper tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        color: #555;
        vertical-align: middle;
    }
    .table-wrapper tbody tr {
        transition: all 0.3s ease;
        animation: fadeInUp 0.4s ease both;
    }
    .table-wrapper tbody tr:hover {
        background: rgba(192,57,43,0.02);
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-cell .avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0;
    }
    .user-cell .name { font-weight: 600; color: #2d2d2d; }
    .user-cell .email { font-size: 12px; color: #aaa; }

    .badge-score {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
    }
    .badge-score.low { background: rgba(39,174,96,0.08); color: #27ae60; }
    .badge-score.medium { background: rgba(243,156,18,0.08); color: #f39c12; }
    .badge-score.high { background: rgba(230,126,34,0.08); color: #e67e22; }
    .badge-score.critical { background: rgba(231,76,60,0.08); color: #e74c3c; }

    .badge-level {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        border: 1px solid #eee;
    }
    .badge-level.low { background: rgba(39,174,96,0.04); color: #27ae60; border-color: rgba(39,174,96,0.1); }
    .badge-level.medium { background: rgba(243,156,18,0.04); color: #f39c12; border-color: rgba(243,156,18,0.1); }
    .badge-level.high { background: rgba(230,126,34,0.04); color: #e67e22; border-color: rgba(230,126,34,0.1); }
    .badge-level.critical { background: rgba(231,76,60,0.04); color: #e74c3c; border-color: rgba(231,76,60,0.1); }

    .device-icon { font-size: 16px; }
    .action-text { font-weight: 500; }
    .time-text { color: #aaa; font-size: 12px; }

    .empty-state {
        text-align: center;
        padding: 50px 0;
        color: #aaa;
    }
    .empty-state .icon { font-size: 56px; opacity: 0.2; margin-bottom: 10px; }

    /* ===== Responsive ===== */
    @media (max-width: 992px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
        .risk-levels { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .page-header h2 { font-size: 22px; }
        .stat-grid { grid-template-columns: 1fr; }
        .risk-levels { grid-template-columns: 1fr 1fr; }
        .table-wrapper { padding: 12px; }
        .table-wrapper table { font-size: 12px; }
        .table-wrapper thead th, .table-wrapper tbody td { padding: 8px 6px; }
        .user-cell .avatar { width: 28px; height: 28px; font-size: 11px; }
    }
    @media (max-width: 576px) {
        .risk-levels { grid-template-columns: 1fr; }
        .table-wrapper { overflow-x: auto; }
    }
</style>

<div class="security-page">
    <div class="container">

        {{-- ===== الهيدر ===== --}}
        <div class="page-header" data-aos="fade-up">
            <div>
                <h2><i class="fas fa-shield-alt me-2"></i> تحليلات الأمان - CyberDNA</h2>
                <p><i class="fas fa-eye me-1" style="color: #c0392b;"></i> مراقبة وتحليل المخاطر الأمنية في الوقت الفعلي</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                <span class="status-badge">
                    <span class="dot"></span>
                    النظام نشط
                </span>
                <span style="font-size: 13px; color: #aaa;">
                    <i class="fas fa-clock me-1"></i>
                    {{ now()->format('H:i:s') }}
                </span>
            </div>
        </div>

        {{-- ===== الإحصائيات ===== --}}
        <div class="stat-grid" data-aos="fade-up" data-aos-delay="50">
            <div class="stat-card">
                <div class="icon-bg">👥</div>
                <div class="number" style="color: #3498db;">{{ $totalUsers ?? 0 }}</div>
                <div class="label"><i class="fas fa-users me-1"></i> المستخدمين</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> نشط</div>
            </div>
            <div class="stat-card">
                <div class="icon-bg">📋</div>
                <div class="number" style="color: #8e44ad;">{{ $totalLogs ?? 0 }}</div>
                <div class="label"><i class="fas fa-list me-1"></i> سجلات الأمان</div>
                <div class="trend neutral"><i class="fas fa-minus"></i> مستقر</div>
            </div>
            <div class="stat-card">
                <div class="icon-bg">⚠️</div>
                <div class="number" style="color: #e67e22;">{{ $suspiciousLogs ?? 0 }}</div>
                <div class="label"><i class="fas fa-exclamation-triangle me-1"></i> نشاط مشبوه</div>
                <div class="trend down"><i class="fas fa-arrow-down"></i> آمن</div>
            </div>
            <div class="stat-card">
                <div class="icon-bg">🔥</div>
                <div class="number" style="color: #e74c3c;">{{ $criticalLogs ?? 0 }}</div>
                <div class="label"><i class="fas fa-bolt me-1"></i> مخاطر حرجة</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> مراقبة</div>
            </div>
        </div>

        {{-- ===== مستويات المخاطر ===== --}}
        <div class="risk-levels" data-aos="fade-up" data-aos-delay="100">
            <div class="risk-card low active">
                <div class="icon">🟢</div>
                <div class="name" style="color: #27ae60;">منخفض</div>
                <div class="range">Trust Score 70-100%</div>
                <div class="action" style="color: #27ae60;">✅ سماح كامل</div>
            </div>
            <div class="risk-card medium">
                <div class="icon">🟡</div>
                <div class="name" style="color: #f39c12;">متوسط</div>
                <div class="range">Trust Score 50-69%</div>
                <div class="action" style="color: #f39c12;">⚠️ طلب تحقق</div>
            </div>
            <div class="risk-card high">
                <div class="icon">🟠</div>
                <div class="name" style="color: #e67e22;">عالي</div>
                <div class="range">Trust Score 30-49%</div>
                <div class="action" style="color: #e67e22;">🔒 إعادة تسجيل دخول</div>
            </div>
            <div class="risk-card critical">
                <div class="icon">🔴</div>
                <div class="name" style="color: #e74c3c;">حرج</div>
                <div class="range">Trust Score 0-29%</div>
                <div class="action" style="color: #e74c3c;">🚫 قفل الحساب</div>
            </div>
        </div>

        {{-- ===== آخر السجلات ===== --}}
        <div class="table-wrapper" data-aos="fade-up" data-aos-delay="150">
            <div class="table-header">
                <h5>
                    <i class="fas fa-clock"></i>
                    آخر سجلات الأمان
                    <span class="count">({{ count($recentLogs ?? []) }})</span>
                </h5>
                <div style="display: flex; gap: 8px;">
                    <button onclick="window.location.reload()" class="btn" style="background: #f8f6f4; border: none; border-radius: 50px; padding: 6px 16px; font-size: 12px; color: #888; transition: all 0.3s ease;">
                        <i class="fas fa-sync-alt"></i> تحديث
                    </button>
                </div>
            </div>

            @if(isset($recentLogs) && count($recentLogs) > 0)
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>Trust Score</th>
                                <th>المستوى</th>
                                <th>الإجراء</th>
                                <th>الجهاز</th>
                                <th>التوقيت</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLogs as $index => $log)
                            <tr style="animation-delay: {{ $index * 0.04 }}s;">
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">{{ substr($log->user->name ?? 'U', 0, 2) }}</div>
                                        <div>
                                            <div class="name">{{ $log->user->name ?? 'غير معروف' }}</div>
                                            <div class="email">{{ $log->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-score
                                        {{ ($log->risk_score ?? 0) >= 70 ? 'low' :
                                          (($log->risk_score ?? 0) >= 50 ? 'medium' :
                                          (($log->risk_score ?? 0) >= 30 ? 'high' : 'critical')) }}">
                                        {{ $log->risk_score ?? 0 }}%
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-level {{ $log->risk_level ?? 'low' }}">
                                        @if(($log->risk_level ?? 'low') == 'low') 🟢 منخفض
                                        @elseif(($log->risk_level ?? 'low') == 'medium') 🟡 متوسط
                                        @elseif(($log->risk_level ?? 'low') == 'high') 🟠 عالي
                                        @else 🔴 حرج
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="action-text">
                                        @if($log->action == 'page_visit') <i class="fas fa-eye" style="color: #3498db;"></i> زيارة صفحة
                                        @elseif($log->action == 'ticket_booking') <i class="fas fa-ticket-alt" style="color: #f39c12;"></i> حجز تذكرة
                                        @elseif($log->action == 'wallet_payment') <i class="fas fa-wallet" style="color: #27ae60;"></i> دفع من المحفظة
                                        @elseif($log->action == 'wallet_deposit') <i class="fas fa-plus-circle" style="color: #27ae60;"></i> إيداع
                                        @elseif($log->action == 'otp_verified') <i class="fas fa-check-circle" style="color: #27ae60;"></i> OTP ناجح
                                        @elseif($log->action == 'failed_login') <i class="fas fa-times-circle" style="color: #e74c3c;"></i> محاولة دخول فاشلة
                                        @elseif($log->action == 'booking_success') <i class="fas fa-check-circle" style="color: #27ae60;"></i> حجز ناجح
                                        @else {{ $log->action ?? 'غير معروف' }}
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="device-icon">{{ $log->device_type ?? '🖥️' }}</span>
                                    <span style="font-size: 12px; color: #888;">{{ $log->browser ?? '' }}</span>
                                </td>
                                <td>
                                    <span class="time-text">
                                        <i class="fas fa-clock me-1" style="font-size: 10px;"></i>
                                        {{ $log->created_at ? $log->created_at->diffForHumans() : 'منذ قليل' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="icon">🛡️</div>
                    <p>لا توجد سجلات أمان حتى الآن</p>
                    <span style="font-size: 13px; color: #ccc;">سجلات الأمان ستظهر هنا عند بدء النشاط</span>
                </div>
            @endif
        </div>

    </div>
</div>

<script>
    // ===== AOS Animation =====
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 600,
                once: true,
                easing: 'ease-out',
                offset: 20,
            });
        }
    });

    // ===== تحديث تلقائي كل 30 ثانية =====
    let autoRefresh = setInterval(function() {
        // تحديث الـ Data بشكل غير مباشر عن طريق إعادة تحميل الصفحة
        // أو يمكن استخدام AJAX
    }, 30000);
</script>
@endsection
