@extends('layouts.app')

@section('title', '🔐 التحقق بـ OTP - CyberDNA')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card-glass text-center">
                <div style="font-size: 64px; margin-bottom: 15px;">🔐</div>
                <h3 class="fw-bold" style="color: #2d2d2d;">التحقق بـ OTP</h3>
                <p style="color: #888; font-size: 14px;">
                    تم إرسال كود OTP إلى بريدك الإلكتروني.
                    <br>
                    <strong>Trust Score: {{ session('cyberdna_score', 50) }}%</strong>
                </p>

                <div id="otp-message"></div>

                <form id="otp-form" class="form-cyber">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">كود OTP (6 أرقام)</label>
                        <input type="text" name="code" class="form-control text-center"
                               placeholder="123456" maxlength="6" required
                               style="font-size: 24px; letter-spacing: 8px;">
                    </div>
                    <button type="submit" class="btn btn-cyber w-100 py-3" id="verifyBtn">
                        <i class="fas fa-check-circle me-2"></i> تأكيد
                    </button>
                </form>

                <div class="mt-3">
                    <small style="color: #aaa;">
                        لم يصلك الكود؟
                        <a href="#" id="resendOtp" class="link-cyber">إعادة الإرسال</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('otp-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('verifyBtn');
    const msg = document.getElementById('otp-message');
    const code = document.querySelector('input[name="code"]').value;

    btn.disabled = true;
    btn.innerHTML = '<span class="loading-spinner"></span> جاري التحقق...';

    fetch('{{ route("cyberdna.otp.verify") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ code: code })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            msg.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            setTimeout(() => {
                window.location.href = '{{ route("dashboard") }}';
            }, 2000);
        } else {
            msg.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-2"></i> تأكيد';
        }
    })
    .catch(() => {
        msg.innerHTML = '<div class="alert alert-danger">⚠️ حدث خطأ. حاول مرة أخرى.</div>';
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-2"></i> تأكيد';
    });
});

document.getElementById('resendOtp').addEventListener('click', function(e) {
    e.preventDefault();
    const msg = document.getElementById('otp-message');
    msg.innerHTML = '<div class="alert alert-info">📧 جاري إرسال كود جديد...</div>';

    fetch('{{ route("cyberdna.otp.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            msg.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
        } else {
            msg.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(() => {
        msg.innerHTML = '<div class="alert alert-danger">⚠️ حدث خطأ. حاول مرة أخرى.</div>';
    });
});
</script>
@endsection
