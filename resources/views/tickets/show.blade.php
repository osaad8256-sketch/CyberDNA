@extends('layouts.app')

@section('title', 'تذكرة - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- رسالة النجاح --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 16px; border: none; box-shadow: 0 4px 20px rgba(39,174,96,0.1);">
                    <i class="fas fa-check-circle me-2" style="color: #27ae60;"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- بطاقة التذكرة --}}
            <div class="card" style="border: none; border-radius: 24px; overflow: hidden; box-shadow: 0 8px 40px rgba(0,0,0,0.06); background: #fff;">

                {{-- رأس التذكرة --}}
                <div style="background: linear-gradient(135deg, #1a1a2e, #16213e); padding: 30px 25px; color: #fff; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(192,57,43,0.08); border-radius: 50%;"></div>
                    <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(243,156,18,0.05); border-radius: 50%;"></div>
                    <div style="position: relative; z-index: 1;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div style="font-size: 13px; color: rgba(255,255,255,0.4);">تذكرة دخول</div>
                                <h3 class="fw-bold mb-0" style="color: #fff;">{{ $ticket->attraction->name ?? 'غير معروف' }}</h3>
                                <div style="font-size: 14px; color: rgba(255,255,255,0.5);">
                                    <i class="fas fa-map-marker-alt me-1" style="color: #f39c12;"></i>
                                    {{ $ticket->attraction->location ?? '' }}
                                </div>
                            </div>
                            <div>
                                <span class="badge" style="background: rgba(39,174,96,0.15); color: #4ade80; padding: 6px 16px; border-radius: 50px; font-size: 13px; border: 1px solid rgba(39,174,96,0.2);">
                                    ✅ {{ $ticket->status == 'confirmed' ? 'مؤكد' : 'قيد الانتظار' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- محتوى التذكرة --}}
                <div style="padding: 25px;">

                    {{-- QR Code --}}
                    <div class="text-center mb-4">
                        <div style="width: 160px; height: 160px; background: #f8f6f4; border-radius: 16px; margin: 0 auto; padding: 20px; display: flex; align-items: center; justify-content: center; border: 2px dashed #ddd;">
                            <div style="text-align: center;">
                                <div style="font-size: 56px; opacity: 0.3; margin-bottom: 5px;">📱</div>
                                <div style="font-size: 11px; color: #888; font-weight: 600; letter-spacing: 1px; word-break: break-all;">
                                    {{ $ticket->qr_code ?? 'QR-CODE' }}
                                </div>
                            </div>
                        </div>
                        <div style="font-size: 12px; color: #aaa; margin-top: 8px;">
                            <i class="fas fa-qrcode me-1"></i> امسح QR Code للدخول
                        </div>
                    </div>

                    {{-- معلومات التذكرة --}}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="font-size: 11px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px;">رقم التذكرة</div>
                            <div style="font-weight: 600; color: #2d2d2d; font-size: 14px;">{{ $ticket->ticket_reference ?? 'غير معروف' }}</div>
                        </div>
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="font-size: 11px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px;">الوجهة</div>
                            <div style="font-weight: 600; color: #2d2d2d; font-size: 14px;">{{ $ticket->attraction->name ?? 'غير معروف' }}</div>
                        </div>
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="font-size: 11px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px;">الموقع</div>
                            <div style="font-weight: 600; color: #2d2d2d; font-size: 14px;">{{ $ticket->attraction->location ?? 'غير معروف' }}</div>
                        </div>
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="font-size: 11px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px;">التاريخ</div>
                            <div style="font-weight: 600; color: #2d2d2d; font-size: 14px;">{{ \Carbon\Carbon::parse($ticket->visit_date)->format('Y-m-d') }}</div>
                        </div>
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="font-size: 11px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px;">الوقت</div>
                            <div style="font-weight: 600; color: #2d2d2d; font-size: 14px;">{{ $ticket->visit_time ?? 'مرن' }}</div>
                        </div>
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="font-size: 11px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px;">العدد</div>
                            <div style="font-weight: 600; color: #2d2d2d; font-size: 14px;">{{ $ticket->quantity ?? 1 }}</div>
                        </div>
                    </div>

                    {{-- السعر --}}
                    <div style="background: #fef6f5; border: 1px solid #fde8e4; border-radius: 12px; padding: 15px 20px; margin-top: 16px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div style="font-size: 13px; color: #888;">السعر الإجمالي</div>
                                <div style="font-size: 22px; font-weight: 700; color: #c0392b;">${{ $ticket->total_price ?? 0 }}</div>
                            </div>
                            <div>
                                <span style="background: #d4edda; color: #155724; padding: 4px 14px; border-radius: 50px; font-size: 12px; font-weight: 600;">
                                    ✅ مدفوع
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- أزرار --}}
                    <div class="d-flex gap-3 mt-4">
                        <a href="{{ route('attractions') }}" class="btn w-50 py-2" style="background: #c0392b; color: #fff; border: none; border-radius: 50px; font-weight: 600; transition: all 0.3s ease;">
                            <i class="fas fa-arrow-right me-2"></i> الوجهات
                        </a>
                        <button onclick="window.print()" class="btn w-50 py-2" style="background: transparent; color: #555; border: 2px solid #ddd; border-radius: 50px; font-weight: 600; transition: all 0.3s ease;">
                            <i class="fas fa-print me-2"></i> طباعة
                        </button>
                    </div>

                    {{-- CyberDNA --}}
                    <div style="background: #f8f6f4; border-radius: 12px; padding: 10px 16px; margin-top: 16px; display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 18px;">🛡️</span>
                        <div style="font-size: 12px; color: #888;">
                            <span style="font-weight: 600; color: #2d2d2d;">CyberDNA Protection</span>
                            <span style="margin-left: 8px;">• تذكرة آمنة</span>
                        </div>
                        <span class="badge" style="background: #d4edda; color: #155724; padding: 3px 12px; font-size: 10px; margin-right: auto;">
                            ✅ محمي
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- للطباعة --}}
<style media="print">
    .navbar-custom, .footer-cyber, .btn, .alert {
        display: none !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    .container {
        max-width: 100% !important;
        padding: 20px !important;
    }
</style>
@endsection
