@extends('layouts.app')

@section('title', 'تحقق أمني - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card-cyber" data-aos="fade-up">
                <div class="text-center mb-4">
                    <div style="font-size: 48px;">🛡️</div>
                    <h4 class="fw-bold" style="color: #2d2d2d;">تحقق أمني</h4>
                    <p style="color: #888; font-size: 14px;">
                        تم اكتشاف نشاط غير معتاد. يرجى تأكيد هويتك
                    </p>
                </div>

                <div style="background: rgba(192, 57, 43, 0.04); border: 1px solid rgba(192, 57, 43, 0.08); border-radius: 16px; padding: 15px 20px; margin-bottom: 20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div style="font-size: 20px;">⚠️</div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #c0392b;">نشاط مشبوه</div>
                            <div style="font-size: 12px; color: #888;">
                                تم اكتشاف محاولة حجز من جهاز أو موقع غير معتاد
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('tickets.verify.submit') }}" class="form-cyber">
                    @csrf
                    <input type="hidden" name="attraction_id" value="{{ $attraction->id ?? '' }}">

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-key me-1" style="color: #c0392b;"></i> كود التحقق
                        </label>
                        <input type="text" name="verification_code" class="form-control @error('verification_code') is-invalid @enderror"
                               placeholder="أدخل كود التحقق (6 أرقام)" maxlength="6" required>
                        <small style="color: #aaa; font-size: 12px;">
                            أدخل الكود المرسل إلى بريدك الإلكتروني (للاختبار: 123456)
                        </small>
                        @error('verification_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-cyber w-100 py-3">
                        <i class="fas fa-shield-alt me-2"></i> تأكيد الهوية
                    </button>
                </form>

                <p class="text-center mt-3" style="color: #aaa; font-size: 12px;">
                    <i class="fas fa-lock me-1"></i> محمي بواسطة CyberDNA
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
