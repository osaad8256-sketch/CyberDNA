@extends('layouts.app')

@section('title', '✅ تم التحقق - CyberHeritage')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card-cyber text-center">
                <div style="font-size: 64px; margin-bottom: 15px;">✅</div>
                <h3 class="fw-bold" style="color: #27ae60;">تم التحقق بنجاح!</h3>
                <p style="color: #555; font-size: 16px;">
                    {{ $message ?? '✅ تم تأكيد هويتك بنجاح!' }}
                </p>
                <div class="mt-4">
                    <a href="{{ route('home') }}" class="btn btn-cyber">
                        <i class="fas fa-home me-2"></i> العودة للرئيسية
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
