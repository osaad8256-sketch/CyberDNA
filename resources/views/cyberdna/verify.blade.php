@extends('layouts.app')

@section('title', 'تحقق أمني - CyberDNA')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card-cyber text-center">
                <div style="font-size: 64px; margin-bottom: 15px;">🛡️</div>
                <h3 class="fw-bold" style="color: #2d2d2d;">تحقق أمني</h3>
                <p style="color: #aaa; font-size: 14px;">
                    تم اكتشاف نشاط غير معتاد. يرجى تأكيد هويتك.
                </p>

                @if(session('warning'))
                    <div class="alert alert-warning">
                        {{ session('warning') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('cyberdna.verify.submit') }}" class="form-cyber">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">كود التحقق</label>
                        <input type="text" name="verification_code" class="form-control text-center"
                               placeholder="123456" maxlength="6" required>
                        <small style="color: #aaa; font-size: 12px;">
                            أدخل الكود المرسل إلى بريدك الإلكتروني (للاختبار: 123456)
                        </small>
                    </div>
                    <button type="submit" class="btn btn-cyber w-100">
                        <i class="fas fa-shield-alt me-2"></i> تأكيد الهوية
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
