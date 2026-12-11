@extends('layouts.app')

@section('title', 'تحليلات الأمان - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #2d2d2d;">
                <i class="fas fa-shield-alt me-2" style="color: #c0392b;"></i>
                تحليلات الأمان - CyberDNA
            </h2>
            <p style="color: #aaa;">مراقبة وتحليل المخاطر الأمنية</p>
        </div>
    </div>

    <!-- إحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card-cyber text-center" style="padding: 20px;">
                <div class="h2 fw-bold" style="color: #3498db;">{{ $totalUsers }}</div>
                <div style="color: #aaa; font-size: 13px;">
                    <i class="fas fa-users me-1"></i> المستخدمين
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-cyber text-center" style="padding: 20px;">
                <div class="h2 fw-bold" style="color: #f39c12;">{{ $totalLogs }}</div>
                <div style="color: #aaa; font-size: 13px;">
                    <i class="fas fa-list me-1"></i> السجلات
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-cyber text-center" style="padding: 20px;">
                <div class="h2 fw-bold" style="color: #e67e22;">{{ $suspiciousLogs }}</div>
                <div style="color: #aaa; font-size: 13px;">
                    <i class="fas fa-exclamation-triangle me-1"></i> مشبوهة
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-cyber text-center" style="padding: 20px;">
                <div class="h2 fw-bold" style="color: #e74c3c;">{{ $criticalLogs }}</div>
                <div style="color: #aaa; font-size: 13px;">
                    <i class="fas fa-bolt me-1"></i> حرجة
                </div>
            </div>
        </div>
    </div>

    <!-- آخر السجلات -->
    <div class="card-cyber">
        <h5 class="fw-bold mb-3">
            <i class="fas fa-clock me-2" style="color: #f39c12;"></i>
            آخر سجلات الأمان
        </h5>
        <div class="table-responsive">
            <table class="table" style="color: #555;">
                <thead>
                    <tr style="border-bottom: 2px solid rgba(0,0,0,0.04);">
                        <th style="padding: 12px 8px;">المستخدم</th>
                        <th style="padding: 12px 8px;">الجهاز</th>
                        <th style="padding: 12px 8px;">المخاطر</th>
                        <th style="padding: 12px 8px;">المستوى</th>
                        <th style="padding: 12px 8px;">الإجراء</th>
                        <th style="padding: 12px 8px;">التوقيت</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                        <td style="padding: 12px 8px; font-weight: 600;">{{ $log->user->name ?? 'غير معروف' }}</td>
                        <td style="padding: 12px 8px; color: #aaa;">{{ $log->device_type ?? 'غير معروف' }}</td>
                        <td style="padding: 12px 8px;">
                            <span class="badge-cyber" style="font-size: 10px; padding: 4px 14px;">
                                {{ $log->risk_score }}%
                            </span>
                        </td>
                        <td style="padding: 12px 8px;">
                            <span class="badge-cyber" style="font-size: 10px; padding: 4px 14px; border-color:
                                {{ $log->risk_level == 'low' ? 'rgba(39,174,96,0.2)' :
                                  ($log->risk_level == 'medium' ? 'rgba(243,156,18,0.2)' :
                                  'rgba(231,76,60,0.2)') }}">
                                {{ $log->risk_level == 'low' ? '🟢 منخفض' :
                                  ($log->risk_level == 'medium' ? '🟡 متوسط' :
                                  ($log->risk_level == 'high' ? '🟠 عالي' : '🔴 حرج')) }}
                            </span>
                        </td>
                        <td style="padding: 12px 8px; color: #aaa;">{{ $log->action ?? 'غير معروف' }}</td>
                        <td style="padding: 12px 8px; color: #aaa;">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
