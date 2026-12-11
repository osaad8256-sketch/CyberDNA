@extends('layouts.app')

@section('title', 'إتمام الدفع - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #2d2d2d;">💳 إتمام الدفع</h2>
                <p style="color: #888;">تأكيد عملية الدفع لتذكرة {{ $ticket->attraction->name ?? '' }}</p>
            </div>

            <div class="card" style="border: none; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); background: #fff;">

                <!-- ===== معلومات التذكرة ===== -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="color: #888; font-size: 12px;">رقم التذكرة</div>
                            <div style="font-weight: 600; color: #2d2d2d;">{{ $ticket->ticket_reference ?? '' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="color: #888; font-size: 12px;">الوجهة</div>
                            <div style="font-weight: 600; color: #2d2d2d;">{{ $ticket->attraction->name ?? '' }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="color: #888; font-size: 12px;">التاريخ</div>
                            <div style="font-weight: 600; color: #2d2d2d;">{{ $ticket->visit_date ?? '' }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="color: #888; font-size: 12px;">العدد</div>
                            <div style="font-weight: 600; color: #2d2d2d;">{{ $ticket->quantity ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px;">
                            <div style="color: #888; font-size: 12px;">السعر</div>
                            <div style="font-weight: 700; color: #c0392b; font-size: 18px;">
                                ${{ $ticket->total_price ?? 0 }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== CyberDNA Risk Score ===== -->
                <div style="background: #f8f6f4; border-radius: 12px; padding: 12px 16px; margin-top: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <span style="font-size: 20px;">🛡️</span>
                            <div>
                                <div style="font-size: 13px; font-weight: 600; color: #2d2d2d;">تقييم المخاطر</div>
                                <div style="font-size: 12px; color: #888;">CyberDNA Trust Score</div>
                            </div>
                        </div>
                        <div>
                            <span class="badge" style="background:
                                {{ $riskLevel == 'low' ? '#d4edda' : ($riskLevel == 'medium' ? '#fff3cd' : ($riskLevel == 'high' ? '#ffe5d0' : '#f8d7da')) }};
                                color: {{ $riskLevel == 'low' ? '#155724' : ($riskLevel == 'medium' ? '#856404' : ($riskLevel == 'high' ? '#e67e22' : '#721c24')) }};
                                padding: 6px 14px; font-size: 13px;">
                                {{ $riskLevel == 'low' ? '🟢 منخفض - ' . $riskScore . '%' : ($riskLevel == 'medium' ? '🟡 متوسط - ' . $riskScore . '%' : ($riskLevel == 'high' ? '🟠 عالي - ' . $riskScore . '%' : '🔴 حرج - ' . $riskScore . '%')) }}
                            </span>
                        </div>
                    </div>
                    <div class="progress mt-2" style="height: 4px; background: #e8e4e0;">
                        <div class="progress-bar" style="width: {{ $riskScore ?? 0 }}%; background:
                            {{ $riskLevel == 'low' ? '#27ae60' : ($riskLevel == 'medium' ? '#f39c12' : ($riskLevel == 'high' ? '#e67e22' : '#e74c3c')) }}">
                        </div>
                    </div>
                </div>

                <!-- ===== طريقة الدفع ===== -->
                <div class="mt-4">
                    <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                        <i class="fas fa-credit-card me-2" style="color: #c0392b;"></i> طريقة الدفع
                    </label>
                    <div class="d-flex gap-4 flex-wrap">
                        <div class="form-check">
                            <input type="radio" name="payment_method" value="card" id="payCard" checked
                                   style="width: 18px; height: 18px; accent-color: #c0392b;">
                            <label for="payCard" style="font-weight: 600; color: #555;">
                                💳 بطاقة ائتمان
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="payment_method" value="wallet" id="payWallet"
                                   style="width: 18px; height: 18px; accent-color: #27ae60;">
                            <label for="payWallet" style="font-weight: 600; color: #555;">
                                💰 المحفظة (رصيد:
                                @php
                                    $walletBalance = Auth::user()->getWalletBalance();
                                @endphp
                                ${{ number_format($walletBalance, 2) }}
                                )
                            </label>
                        </div>
                    </div>
                </div>

                <!-- ===== نموذج الدفع ===== -->
                <form method="POST" action="{{ route('tickets.payment.process', $ticket) }}" id="paymentForm" class="mt-3">
                    @csrf

                    <!-- ===== حقل طريقة الدفع ===== -->
                    <input type="hidden" name="payment_method" id="paymentMethod" value="card">

                    <!-- ===== قسم البطاقة ===== -->
                    <div id="cardSection">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                <i class="fas fa-user" style="color: #c0392b;"></i> اسم صاحب البطاقة
                            </label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly
                                   style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0; background: #f8f6f4;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                <i class="fas fa-credit-card" style="color: #c0392b;"></i> رقم البطاقة
                            </label>
                            <input type="text" class="form-control" value="4242 4242 4242 4242" readonly
                                   style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0; background: #f8f6f4;">
                            <small style="color: #888; font-size: 12px;">
                                🔒 بيئة محاكاة - لن يتم خصم أي مبلغ
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                    تاريخ الانتهاء
                                </label>
                                <input type="text" class="form-control" value="12/25" readonly
                                       style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0; background: #f8f6f4;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                    CVV
                                </label>
                                <input type="text" class="form-control" value="***" readonly
                                       style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0; background: #f8f6f4;">
                            </div>
                        </div>
                    </div>

                    <!-- ===== قسم المحفظة ===== -->
                    <div id="walletSection" style="display: none;">
                        <div style="background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="font-size: 32px;">💰</span>
                                <div>
                                    <div style="font-weight: 700; color: #2d2d2d; font-size: 16px;">الدفع من المحفظة</div>
                                    <div style="color: #555; font-size: 14px;">
                                        رصيد المحفظة: <strong style="color: #27ae60;">${{ number_format($walletBalance, 2) }}</strong>
                                    </div>
                                    <div style="color: #888; font-size: 13px;">
                                        سيتم خصم <strong>${{ number_format($ticket->total_price, 2) }}</strong> من محفظتك
                                    </div>
                                    @if($walletBalance < $ticket->total_price)
                                        <div style="color: #e74c3c; font-size: 13px; margin-top: 4px;">
                                            ⚠️ رصيد غير كافي. يرجى شحن المحفظة أو استخدام البطاقة.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100 py-3 mt-3"
                            style="background: #27ae60; color: #fff; border: none; border-radius: 50px; font-weight: 700; font-size: 16px; transition: all 0.3s ease;"
                            id="submitBtn">
                        <i class="fas fa-check-circle me-2"></i>
                        تأكيد الدفع - ${{ $ticket->total_price ?? 0 }}
                    </button>
                </form>

                <p class="text-center mt-3" style="color: #888; font-size: 12px;">
                    <i class="fas fa-lock me-1" style="color: #27ae60;"></i>
                    مدفوعات آمنة بواسطة CyberDNA
                </p>
            </div>

        </div>
    </div>
</div>

<script>
    // ===== تبديل طريقة الدفع =====
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const cardSection = document.getElementById('cardSection');
            const walletSection = document.getElementById('walletSection');
            const paymentMethod = document.getElementById('paymentMethod');
            const submitBtn = document.getElementById('submitBtn');

            if (this.value === 'wallet') {
                cardSection.style.display = 'none';
                walletSection.style.display = 'block';
                paymentMethod.value = 'wallet';
                submitBtn.innerHTML = '<i class="fas fa-wallet me-2"></i> الدفع من المحفظة - ${{ $ticket->total_price ?? 0 }}';
            } else {
                cardSection.style.display = 'block';
                walletSection.style.display = 'none';
                paymentMethod.value = 'card';
                submitBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i> تأكيد الدفع - ${{ $ticket->total_price ?? 0 }}';
            }
        });
    });

    // ===== التحقق من الرصيد قبل الدفع =====
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const paymentMethod = document.getElementById('paymentMethod').value;
        const walletBalance = {{ $walletBalance ?? 0 }};
        const totalPrice = {{ $ticket->total_price ?? 0 }};

        if (paymentMethod === 'wallet' && walletBalance < totalPrice) {
            e.preventDefault();
            alert('❌ رصيد غير كافي. يرجى شحن المحفظة أو استخدام البطاقة.');
        }
    });
</script>
@endsection
