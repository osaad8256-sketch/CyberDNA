@extends('layouts.app')

@section('title', 'CyberDNA - لوحة الأمان')

@section('content')
<style>
    .cyber-container {
        padding: 20px 0;
    }

    .cyber-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        height: 100%;
    }
    .cyber-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }

    .trust-ring {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: 900;
        position: relative;
        margin: 0 auto;
        background: conic-gradient({{ $action['color'] }} var(--percent), #e8e4e0 var(--percent));
        --percent: {{ $trustScore }}%;
    }
    .trust-ring-inner {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .trust-ring-inner .score {
        font-size: 36px;
        font-weight: 900;
        color: {{ $action['color'] }};
    }
    .trust-ring-inner .label {
        font-size: 12px;
        color: #888;
    }

    .stat-item {
        text-align: center;
        padding: 12px;
        background: #f8f6f4;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .stat-item:hover {
        background: #f0ebe6;
    }
    .stat-item .number {
        font-size: 24px;
        font-weight: 700;
    }
    .stat-item .desc {
        font-size: 12px;
        color: #888;
        margin-top: 2px;
    }

    .recommendation-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: #f8f6f4;
        border-radius: 12px;
        margin-bottom: 8px;
        border-left: 3px solid #c0392b;
        transition: all 0.3s ease;
    }
    .recommendation-item:hover {
        background: #f0ebe6;
        transform: translateX(3px);
    }

    .behavior-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        border-bottom: 1px solid #f5f5f5;
        font-size: 13px;
    }
    .behavior-item .time {
        color: #aaa;
        font-size: 12px;
    }
    .behavior-item .action {
        font-weight: 600;
        color: #2d2d2d;
    }
    .behavior-item .badge-score {
        padding: 2px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
    }
</style>

<div class="container cyber-container">
    <div class="row mb-4">
        <div class="col-12">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <div>
                    <h2 class="fw-bold" style="color: #2d2d2d;">
                        <i class="fas fa-shield-alt" style="color: #c0392b;"></i>
                        CyberDNA - لوحة الأمان
                    </h2>
                    <p style="color: #888; margin: 0;">مراقبة وتحليل الأمان في الوقت الفعلي</p>
                </div>
                <div>
                    <span style="display: inline-block; padding: 6px 18px; border-radius: 50px; background: {{ $action['color'] }}15; color: {{ $action['color'] }}; border: 1px solid {{ $action['color'] }}30; font-weight: 600;">
                        {{ $action['icon'] }} {{ $action['title'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Trust Score -->
        <div class="col-md-4">
            <div class="cyber-card text-center">
                <div style="font-size: 14px; color: #888; font-weight: 600; margin-bottom: 15px;">
                    TRUST SCORE
                </div>
                <div class="trust-ring" style="--percent: {{ $trustScore }}%;">
                    <div class="trust-ring-inner">
                        <div class="score">{{ $trustScore }}%</div>
                        <div class="label">{{ $riskLevel == 'low' ? '🟢 منخفض' : ($riskLevel == 'medium' ? '🟡 متوسط' : ($riskLevel == 'high' ? '🟠 عالي' : '🔴 حرج')) }}</div>
                    </div>
                </div>
                <div style="margin-top: 15px;">
                    <span style="font-size: 14px; color: {{ $action['color'] }}; font-weight: 600;">
                        {{ $action['icon'] }} {{ $action['message'] }}
                    </span>
                </div>
                <div class="progress mt-3" style="height: 6px; background: #eee; border-radius: 10px;">
                    <div class="progress-bar" style="width: {{ $trustScore }}%; background: {{ $action['color'] }}; border-radius: 10px;"></div>
                </div>
                <div style="margin-top: 10px; font-size: 12px; color: #aaa;">
                    آخر تحديث: {{ now()->format('H:i:s') }}
                </div>
            </div>
        </div>

        <!-- إحصائيات سريعة -->
        <div class="col-md-8">
            <div class="cyber-card">
                <h5 class="fw-bold" style="color: #2d2d2d; margin-bottom: 15px;">
                    <i class="fas fa-chart-bar me-2" style="color: #c0392b;"></i>
                    إحصائيات الأمان
                </h5>
                <div class="row g-2">
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="number" style="color: #3498db;">{{ $totalLogs ?? 0 }}</div>
                            <div class="desc">📋 سجلات الأمان</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="number" style="color: #e67e22;">{{ $suspiciousCount ?? 0 }}</div>
                            <div class="desc">⚠️ نشاط مشبوه</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="number" style="color: #e74c3c;">{{ $highRiskCount ?? 0 }}</div>
                            <div class="desc">🔴 مخاطر عالية</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="number" style="color: #27ae60;">{{ $verifiedCount ?? 0 }}</div>
                            <div class="desc">✅ تحقق ناجح</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="number" style="color: #8e44ad;">{{ $behaviorCount ?? 0 }}</div>
                            <div class="desc">📊 سلوكيات مسجلة</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="number" style="color: #f39c12;">{{ $behaviorAnalysis['activity_level'] ?? '🥱' }}</div>
                            <div class="desc">📈 مستوى النشاط</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- التوصيات الأمنية -->
    @if(isset($recommendations) && count($recommendations) > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="cyber-card" style="border-color: rgba(192,57,43,0.1);">
                <h5 class="fw-bold" style="color: #2d2d2d; margin-bottom: 15px;">
                    <i class="fas fa-lightbulb me-2" style="color: #f39c12;"></i>
                    توصيات أمنية
                </h5>
                @foreach($recommendations as $rec)
                <div class="recommendation-item">
                    <span style="font-size: 18px;">{{ substr($rec, 0, 3) }}</span>
                    <span style="flex: 1;">{{ $rec }}</span>
                    <span style="font-size: 12px; color: #aaa;">
                        <i class="fas fa-arrow-left"></i>
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- آخر السلوكيات -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="cyber-card">
                <h5 class="fw-bold" style="color: #2d2d2d; margin-bottom: 15px;">
                    <i class="fas fa-clock me-2" style="color: #f39c12;"></i>
                    آخر السلوكيات
                </h5>
                @if(isset($recentBehaviors) && $recentBehaviors->count() > 0)
                    @foreach($recentBehaviors as $behavior)
                    <div class="behavior-item">
                        <div>
                            <span class="action">{{ $behavior->action ?? 'غير معروف' }}</span>
                            <span style="color: #888; font-size: 12px; display: block;">{{ Str::limit($behavior->page_visited ?? '', 40) }}</span>
                        </div>
                        <div style="text-align: left;">
                            <span class="time">{{ $behavior->created_at->diffForHumans() }}</span>
                            <br>
                            <span class="badge-score" style="background: {{ ($behavior->risk_score ?? 0) >= 70 ? 'rgba(39,174,96,0.1)' : (($behavior->risk_score ?? 0) >= 50 ? 'rgba(243,156,18,0.1)' : (($behavior->risk_score ?? 0) >= 30 ? 'rgba(230,126,34,0.1)' : 'rgba(231,76,60,0.1)')) }}; color: {{ ($behavior->risk_score ?? 0) >= 70 ? '#27ae60' : (($behavior->risk_score ?? 0) >= 50 ? '#f39c12' : (($behavior->risk_score ?? 0) >= 30 ? '#e67e22' : '#e74c3c')) }};">
                                {{ $behavior->risk_score ?? 0 }}%
                            </span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div style="text-align: center; padding: 30px 0; color: #aaa;">
                        <div style="font-size: 40px; opacity: 0.3;">📊</div>
                        <p>لا توجد سلوكيات مسجلة حتى الآن</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- آخر السجلات الأمنية -->
        <div class="col-md-6">
            <div class="cyber-card">
                <h5 class="fw-bold" style="color: #2d2d2d; margin-bottom: 15px;">
                    <i class="fas fa-shield me-2" style="color: #c0392b;"></i>
                    آخر السجلات الأمنية
                </h5>
                @if(isset($recentSecurityLogs) && $recentSecurityLogs->count() > 0)
                    @foreach($recentSecurityLogs as $log)
                    <div class="behavior-item">
                        <div>
                            <span class="action">{{ $log->action ?? 'غير معروف' }}</span>
                            <span style="color: #888; font-size: 12px; display: block;">{{ $log->device_type ?? '' }} - {{ $log->browser ?? '' }}</span>
                        </div>
                        <div style="text-align: left;">
                            <span class="time">{{ $log->created_at->diffForHumans() }}</span>
                            <br>
                            <span class="badge-score" style="background: {{ $log->risk_level == 'low' ? 'rgba(39,174,96,0.1)' : ($log->risk_level == 'medium' ? 'rgba(243,156,18,0.1)' : ($log->risk_level == 'high' ? 'rgba(230,126,34,0.1)' : 'rgba(231,76,60,0.1)')) }}; color: {{ $log->risk_level == 'low' ? '#27ae60' : ($log->risk_level == 'medium' ? '#f39c12' : ($log->risk_level == 'high' ? '#e67e22' : '#e74c3c')) }};">
                                {{ $log->risk_level == 'low' ? '🟢' : ($log->risk_level == 'medium' ? '🟡' : ($log->risk_level == 'high' ? '🟠' : '🔴')) }} {{ $log->risk_score ?? 0 }}%
                            </span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div style="text-align: center; padding: 30px 0; color: #aaa;">
                        <div style="font-size: 40px; opacity: 0.3;">🛡️</div>
                        <p>لا توجد سجلات أمان حتى الآن</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
