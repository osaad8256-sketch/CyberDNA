@extends('layouts.app')

@section('title', 'تأكيد البريد الإلكتروني - CyberDNA')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card-cyber text-center">
                <div style="font-size: 64px; margin-bottom: 15px;">📧</div>
                <h3 class="fw-bold" style="color: #2d2d2d;">تأكيد البريد الإلكتروني</h3>
                <p style="color: #aaa; font-size: 14px;">
                    تم إرسال كود التحقق إلى بريدك الإلكتروني.<br>
                    يرجى إدخال الكود لتأكيد حسابك.
                </p>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('verify.email.submit') }}" class="form-cyber">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">كود التحقق (6 أرقام)</label>
                        <input type="text" name="verification_code" class="form-control text-center"
                               placeholder="123456" maxlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-cyber w-100">
                        <i class="fas fa-check-circle me-2"></i> تأكيد
                    </button>
                </form>

                <div class="mt-3">
                    <small style="color: #aaa;">
                        لم يصلك الكود؟
                        <a href="{{ route('verify.resend') }}" class="link-cyber">
                            إعادة الإرسال
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
