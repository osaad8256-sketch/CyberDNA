@extends('layouts.app')

@section('title', __('messages.auth_register') . ' - CyberHeritage')

@section('content')
<style>
    .auth-page {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: #f0ebe6;
    }

    .auth-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px 35px 35px;
        max-width: 440px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid #e8e4e0;
        animation: fadeIn 0.5s ease both;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .auth-card .logo {
        text-align: center;
        margin-bottom: 28px;
    }
    .auth-card .logo .icon {
        font-size: 42px;
        display: block;
        margin-bottom: 6px;
    }
    .auth-card .logo h3 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
        font-size: 22px;
    }
    .auth-card .logo p {
        color: #999;
        font-size: 14px;
        margin: 4px 0 0;
    }

    .auth-card .form-group {
        margin-bottom: 16px;
    }
    .auth-card .form-group label {
        font-weight: 600;
        color: #555;
        font-size: 13px;
        display: block;
        margin-bottom: 5px;
    }
    .auth-card .form-group label i {
        color: #c0392b;
        margin-left: 4px;
    }
    .auth-card .form-group input {
        width: 100%;
        padding: 11px 16px;
        border: 2px solid #e8e4e0;
        border-radius: 10px;
        font-size: 14px;
        color: #2d2d2d;
        background: #faf8f7;
        transition: all 0.3s ease;
        outline: none;
    }
    .auth-card .form-group input:focus {
        border-color: #c0392b;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(192,57,43,0.06);
    }
    .auth-card .form-group input::placeholder {
        color: #bbb;
        font-size: 13px;
    }
    .auth-card .form-group .error-text {
        font-size: 12px;
        color: #e74c3c;
        margin-top: 4px;
        display: none;
    }
    .auth-card .form-group .error-text.show { display: block; }

    .password-strength {
        margin-top: 6px;
        height: 4px;
        border-radius: 4px;
        background: #eee;
        overflow: hidden;
    }
    .password-strength .bar {
        height: 100%;
        width: 0%;
        border-radius: 4px;
        transition: all 0.4s ease;
    }
    .password-strength .bar.weak { width: 25%; background: #e74c3c; }
    .password-strength .bar.medium { width: 50%; background: #f39c12; }
    .password-strength .bar.strong { width: 75%; background: #3498db; }
    .password-strength .bar.very-strong { width: 100%; background: #27ae60; }

    .password-strength-text {
        font-size: 11px;
        color: #999;
        margin-top: 3px;
    }

    .btn-auth {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        background: #c0392b;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-top: 6px;
    }
    .btn-auth:hover {
        background: #a93226;
    }
    .btn-auth:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .btn-auth .loader {
        display: none;
        width: 18px;
        height: 18px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top: 2px solid #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto;
    }
    .btn-auth.loading .loader { display: block; }
    .btn-auth.loading .btn-text { display: none; }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .auth-card .divider {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 20px 0;
        color: #ccc;
        font-size: 13px;
    }
    .auth-card .divider::before,
    .auth-card .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e8e4e0;
    }

    .auth-card .alert {
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 16px;
        display: none;
    }
    .auth-card .alert.show { display: block; }
    .auth-card .alert.error {
        background: #fdedec;
        color: #a93226;
        border: 1px solid #f5c6cb;
    }
    .auth-card .alert.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .auth-card .footer-link {
        text-align: center;
        margin-top: 18px;
        color: #999;
        font-size: 14px;
    }
    .auth-card .footer-link a {
        color: #c0392b;
        text-decoration: none;
        font-weight: 600;
    }
    .auth-card .footer-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 576px) {
        .auth-card { padding: 28px 20px; }
        .auth-card .logo .icon { font-size: 36px; }
        .auth-card .logo h3 { font-size: 20px; }
        .auth-card .form-group input { font-size: 13px; padding: 10px 14px; }
        .btn-auth { font-size: 14px; padding: 12px; }
    }
</style>

<div class="auth-page">
    <div class="auth-card">
        <div class="logo">
            <span class="icon">🚀</span>
            <h3>{{ __('messages.auth_register_title') }}</h3>
            <p>{{ __('messages.auth_register_subtitle') }}</p>
        </div>

        <div class="alert error" id="errorAlert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <span id="errorMessage">{{ __('messages.auth_register_error') }}</span>
        </div>

        <form id="registerForm" method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-user"></i> {{ __('messages.auth_name') }}</label>
                <input type="text" name="name" id="name" placeholder="{{ __('messages.auth_name_placeholder') }}" value="{{ old('name') }}" required autofocus>
                <div class="error-text" id="nameError">{{ __('messages.auth_name_error') }}</div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> {{ __('messages.auth_email') }}</label>
                <input type="email" name="email" id="email" placeholder="{{ __('messages.auth_email_placeholder') }}" value="{{ old('email') }}" required>
                <div class="error-text" id="emailError">{{ __('messages.auth_email_error') }}</div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> {{ __('messages.auth_phone') }}</label>
                <input type="tel" name="phone" id="phone" placeholder="{{ __('messages.auth_phone_placeholder') }}" value="{{ old('phone') }}" required>
                <div class="error-text" id="phoneError">{{ __('messages.auth_phone_error') }}</div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> {{ __('messages.auth_password') }}</label>
                <input type="password" name="password" id="password" placeholder="{{ __('messages.auth_password_register_placeholder') }}" required minlength="8">
                <div class="password-strength"><div class="bar" id="strengthBar"></div></div>
                <div class="password-strength-text" id="strengthText">{{ __('messages.auth_password_strength_hint') }}</div>
                <div class="error-text" id="passwordError">{{ __('messages.auth_password_length_error') }}</div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-check-circle"></i> {{ __('messages.auth_password_confirm') }}</label>
                <input type="password" name="password_confirmation" id="passwordConfirm" placeholder="{{ __('messages.auth_password_confirm_placeholder') }}" required>
                <div class="error-text" id="passwordConfirmError">{{ __('messages.auth_password_mismatch') }}</div>
            </div>

            <button type="submit" class="btn-auth" id="registerBtn">
                <span class="btn-text"><i class="fas fa-user-plus me-2"></i> {{ __('messages.auth_register_btn') }}</span>
                <span class="loader"></span>
            </button>
        </form>

        <div class="divider">{{ __('messages.auth_or') }}</div>

        <div class="footer-link">
            {{ __('messages.auth_have_account') }} <a href="{{ route('login') }}">{{ __('messages.auth_login') }} <i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
</div>

<script>
    // ===== قوة كلمة المرور =====
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const bar = document.getElementById('strengthBar');
        const text = document.getElementById('strengthText');

        let strength = 0;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/)) strength++;
        if (password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        bar.className = 'bar';
        if (strength <= 1) {
            bar.classList.add('weak');
            text.textContent = '{{ __('messages.auth_password_weak') }}';
            text.style.color = '#e74c3c';
        } else if (strength <= 2) {
            bar.classList.add('medium');
            text.textContent = '{{ __('messages.auth_password_medium') }}';
            text.style.color = '#f39c12';
        } else if (strength <= 3) {
            bar.classList.add('strong');
            text.textContent = '{{ __('messages.auth_password_strong') }}';
            text.style.color = '#3498db';
        } else {
            bar.classList.add('very-strong');
            text.textContent = '{{ __('messages.auth_password_very_strong') }}';
            text.style.color = '#27ae60';
        }
        if (password.length === 0) {
            bar.style.width = '0%';
            text.textContent = '{{ __('messages.auth_password_strength_hint') }}';
            text.style.color = '#999';
        }
    });

    // ===== التحقق من تطابق كلمة المرور =====
    document.getElementById('passwordConfirm').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirm = this.value;
        const error = document.getElementById('passwordConfirmError');

        if (confirm.length > 0 && password !== confirm) {
            error.classList.add('show');
            this.style.borderColor = '#e74c3c';
        } else {
            error.classList.remove('show');
            this.style.borderColor = '#27ae60';
        }
        if (confirm.length === 0) {
            this.style.borderColor = '#e8e4e0';
        }
    });

    // ===== معالجة الفورم =====
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('registerBtn');
        const alert = document.getElementById('errorAlert');
        const message = document.getElementById('errorMessage');

        const password = document.getElementById('password').value;
        const confirm = document.getElementById('passwordConfirm').value;
        if (password !== confirm) {
            e.preventDefault();
            alert.className = 'alert error show';
            message.textContent = '❌ {{ __('messages.auth_password_mismatch') }}';
            return;
        }

        btn.classList.add('loading');
        btn.disabled = true;
        alert.classList.remove('show');
    });

    // ===== عرض أخطاء الـ Laravel =====
    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('errorAlert');
            const message = document.getElementById('errorMessage');
            alert.className = 'alert error show';
            message.textContent = '{{ $errors->first() }}';
        });
    @endif

    // ===== عرض رسائل النجاح =====
    @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('errorAlert');
            const message = document.getElementById('errorMessage');
            alert.className = 'alert success show';
            message.textContent = '{{ session('success') }}';
        });
    @endif
</script>
@endsection