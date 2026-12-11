@extends('layouts.app')

@section('title', '🔐 كود التحقق - CyberHeritage')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card-cyber text-center">
                <div style="font-size: 64px; margin-bottom: 15px;">🔐</div>
                <h3 class="fw-bold" style="color: #2d2d2d;">كود التحقق</h3>
                <p style="color: #aaa; font-size: 14px;">
                    تم إرسال كود التحقق إلى بريدك الإلكتروني.<br>
                    يرجى إدخال الكود لتأكيد هويتك.
                </p>

                <div id="otp-message"></div>

                <form id="otp-form" class="form-cyber">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email ?? Auth::user()->email }}">
                    <input type="hidden" name="purpose" value="{{ $purpose ?? 'verification' }}">

                    <div class="mb-3">
                        <label class="form-label">كود التحقق (6 أرقام)</label>
                        <input type="text" name="code" class="form-control text-center"
                               placeholder="123456" maxlength="6" required
                               style="font-size: 24px; letter-spacing: 8px;">
                    </div>

                    <button type="submit" class="btn btn-cyber w-100" id="verify-btn">
                        <i class="fas fa-check-circle me-2"></i> تأكيد
                    </button>
                </form>

                <div class="mt-3">
                    <small style="color: #aaa;">
                        لم يصلك الكود؟
                        <a href="#" id="resend-otp" class="link-cyber">
                            إعادة الإرسال
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // ===== التحقق من الكود =====
    $('#otp-form').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#verify-btn');
        const $msg = $('#otp-message');

        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> جاري التحقق...');

        $.ajax({
            url: '{{ route('otp.verify') }}',
            method: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                $msg.html('<div class="alert alert-success">' + response.message + '</div>');
                if (response.redirect) {
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 2000);
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON?.message || '❌ كود التحقق غير صحيح';
                $msg.html('<div class="alert alert-danger">' + error + '</div>');
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i> تأكيد');
            }
        });
    });

    // ===== إعادة إرسال الكود =====
    $('#resend-otp').on('click', function(e) {
        e.preventDefault();

        const $btn = $(this);
        const $msg = $('#otp-message');
        const email = $('input[name="email"]').val();
        const purpose = $('input[name="purpose"]').val();

        $btn.text('⏳ جاري الإرسال...').css('opacity', '0.5');

        $.ajax({
            url: '{{ route('otp.send') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                email: email,
                purpose: purpose
            },
            success: function(response) {
                $msg.html('<div class="alert alert-success">' + response.message + '</div>');
                $btn.text('✅ تم الإرسال').css('opacity', '1');
                setTimeout(function() {
                    $btn.text('إعادة الإرسال').css('opacity', '1');
                }, 3000);
            },
            error: function(xhr) {
                const error = xhr.responseJSON?.message || '❌ فشل إرسال الكود';
                $msg.html('<div class="alert alert-danger">' + error + '</div>');
                $btn.text('إعادة الإرسال').css('opacity', '1');
            }
        });
    });
});
</script>
@endpush
@endsection
