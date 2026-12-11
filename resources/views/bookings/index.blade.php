@extends('layouts.app')

@section('title', 'حجوزاتي - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card-cyber" data-aos="fade-up">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-0">
                            <i class="fas fa-ticket-alt me-2" style="color: #667eea;"></i>
                            حجوزاتي
                        </h4>
                        <p style="color: rgba(255,255,255,0.3); font-size: 14px;">جميع حجوزاتك السياحية في مكان واحد</p>
                    </div>
                    <a href="{{ route('bookings.create') }}" class="btn btn-cyber btn-cyber-sm">
                        <i class="fas fa-plus me-1"></i> حجز جديد
                    </a>
                </div>

                @if($bookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table" style="color: rgba(255,255,255,0.7);">
                            <thead>
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <th style="padding: 12px 8px;">#</th>
                                    <th style="padding: 12px 8px;">الوجهة</th>
                                    <th style="padding: 12px 8px;">التاريخ</th>
                                    <th style="padding: 12px 8px;">الضيوف</th>
                                    <th style="padding: 12px 8px;">السعر</th>
                                    <th style="padding: 12px 8px;">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $booking)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                    <td style="padding: 12px 8px;">#{{ $booking->id }}</td>
                                    <td style="padding: 12px 8px; font-weight: 600;">{{ $booking->destination }}</td>
                                    <td style="padding: 12px 8px; color: rgba(255,255,255,0.4);">{{ $booking->visit_date }}</td>
                                    <td style="padding: 12px 8px; color: rgba(255,255,255,0.4);">{{ $booking->guests }}</td>
                                    <td style="padding: 12px 8px; font-weight: 700; color: #667eea;">${{ $booking->total_price }}</td>
                                    <td style="padding: 12px 8px;">
                                        <span class="badge-cyber" style="font-size: 10px; padding: 4px 14px; border-color: {{ $booking->status == 'confirmed' ? 'rgba(74,222,128,0.2)' : 'rgba(251,191,36,0.2)' }};">
                                            {{ $booking->status == 'confirmed' ? '✅ مؤكد' : '⏳ قيد الانتظار' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div style="font-size: 48px; opacity: 0.2;">🎫</div>
                        <h5 style="color: rgba(255,255,255,0.3);">لا توجد حجوزات</h5>
                        <p style="color: rgba(255,255,255,0.15); font-size: 14px;">ابدأ رحلتك السياحية الآن</p>
                        <a href="{{ route('bookings.create') }}" class="btn btn-cyber btn-cyber-sm mt-2">
                            <i class="fas fa-plus me-1"></i> حجز جديد
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
