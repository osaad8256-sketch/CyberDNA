@extends('layouts.app')

@section('title', __('messages.auth_login') . ' - CyberHeritage')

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
        max-width: 400px;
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

    .auth-card .options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 14px 0 20px;
        font-size: 13px;
    }
    .auth-card .options .remember {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #888;
        cursor: pointer;
    }
    .auth-card .options .remember input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #c0392b;
        cursor: pointer;
    }
    .auth-card .options .forgot {
        color: #c0392b;
        text-decoration: none;
        font-weight: 600;
    }
    .auth-card .options .forgot:hover {
        text-decoration: underline;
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
            <span class="icon">🔐</span>
            <h3>{{ __('messages.auth_login_title') }}</h3>
            <p>{{ __('messages.auth_login_subtitle') }}</p>
        </div>

        <div class="alert error" id="errorAlert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <span id="errorMessage">{{ __('messages.auth_error') }}</span>
        </div>

        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> {{ __('messages.auth_email') }}</label>
                <input type="email" name="email" id="email" placeholder="{{ __('messages.auth_email_placeholder') }}" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> {{ __('messages.auth_password') }}</label>
                <input type="password" name="password" id="password" placeholder="{{ __('messages.auth_password_placeholder') }}" required>
            </div>

            <div class="options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    {{ __('messages.auth_remember') }}
                </label>
                <a href="#" class="forgot">{{ __('messages.auth_forgot') }}</a>
            </div>

            <button type="submit" class="btn-auth" id="loginBtn">
                <span class="btn-text"><i class="fas fa-sign-in-alt me-2"></i> {{ __('messages.auth_login_btn') }}</span>
                <span class="loader"></span>
            </button>
        </form>

        <div class="divider">{{ __('messages.auth_or') }}</div>

        <div class="footer-link">
            {{ __('messages.auth_no_account') }} <a href="{{ route('register') }}">{{ __('messages.auth_register') }} <i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('errorAlert');
            const message = document.getElementById('errorMessage');
            alert.className = 'alert error show';
            message.textContent = '{{ $errors->first() }}';
        });
    @endif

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