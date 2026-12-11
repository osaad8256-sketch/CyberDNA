@extends('layouts.app')

@section('title', 'حجز جديد - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card-cyber" data-aos="fade-up">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="card-icon" style="width: 50px; height: 50px; font-size: 20px; margin: 0;">
                        🎫
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">حجز جديد</h4>
                        <p style="color: rgba(255,255,255,0.3); font-size: 14px;">احجز رحلتك السياحية بأمان</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('bookings.store') }}" class="form-cyber">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-map-marked-alt me-1"></i> الوجهة
                        </label>
                        <select name="destination" class="form-control" required>
                            <option value="" style="background: #1a1a2e;">اختر وجهتك</option>
                            <option value="المتحف المصري" style="background: #1a1a2e;">🏛️ المتحف المصري</option>
                            <option value="أهرامات الجيزة" style="background: #1a1a2e;">🔺 أهرامات الجيزة</option>
                            <option value="معبد الكرنك" style="background: #1a1a2e;">🏛️ معبد الكرنك</option>
                            <option value="وادي الملوك" style="background: #1a1a2e;">⚰️ وادي الملوك</option>
                            <option value="قلعة صلاح الدين" style="background: #1a1a2e;">🏰 قلعة صلاح الدين</option>
                        </select>
                        @error('destination')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar-day me-1"></i> تاريخ الزيارة
                        </label>
                        <input type="date" name="visit_date" class="form-control" required>
                        @error('visit_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-users me-1"></i> عدد الضيوف
                        </label>
                        <input type="number" name="guests" class="form-control" value="1" min="1" max="20" required>
                        @error('guests')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-dollar-sign me-1"></i> السعر الإجمالي ($)
                        </label>
                        <input type="number" name="total_price" class="form-control" step="0.01" placeholder="0.00" required>
                        @error('total_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- أمان CyberDNA -->
                    <div style="background: rgba(102, 126, 234, 0.05); border: 1px solid rgba(102, 126, 234, 0.1); border-radius: 16px; padding: 15px 20px; margin: 20px 0;">
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size: 24px;">🛡️</div>
                            <div>
                                <div style="font-size: 14px; font-weight: 700;">محمي بواسطة CyberDNA</div>
                                <div style="font-size: 12px; color: rgba(255,255,255,0.3);">
                                    سيتم تحليل سلوكك أثناء الحجز لاكتشاف أي نشاط مشبوه
                                </div>
                            </div>
                            <div class="ms-auto">
                                <span class="badge-cyber" style="font-size: 10px;">
                                    <span class="dot"></span> نشط
                                </span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cyber w-100 py-3">
                        <i class="fas fa-check-circle me-2"></i> تأكيد الحجز
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
