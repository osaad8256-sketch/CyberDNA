@extends('layouts.app')

@section('title', 'حجز تذكرة - ' . ($attraction->name ?? ''))

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- ===== العنوان ===== -->
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #2d2d2d;">🎫 حجز تذكرة</h2>
                <p style="color: #888;">{{ $attraction->name ?? '' }} · {{ $attraction->location ?? '' }}</p>
            </div>

            <div class="row g-4">
                <!-- ===== معلومات الوجهة ===== -->
                <div class="col-md-5">
                    <div class="card" style="border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); background: #fff;">
                        <img src="{{ asset('storage/' . $attraction->image_url) }}"
                             class="img-fluid"
                             style="height: 200px; width: 100%; object-fit: cover;"
                             alt="{{ $attraction->name }}"
                             onerror="this.src='https://via.placeholder.com/600x400?text={{ urlencode($attraction->name) }}'">
                        <div style="padding: 20px;">
                            <h5 class="fw-bold" style="color: #2d2d2d;">{{ $attraction->name }}</h5>
                            <p style="color: #888; font-size: 14px;">
                                <i class="fas fa-map-marker-alt" style="color: #c0392b;"></i> {{ $attraction->location }}
                            </p>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge" style="background: #f8f6f4; color: #555; padding: 4px 12px;">
                                    ⭐ {{ $attraction->rating }}
                                </span>
                                <span class="badge" style="background: #f8f6f4; color: #555; padding: 4px 12px;">
                                    🏛️ {{ $attraction->type }}
                                </span>
                                @if($attraction->has_wheelchair_access)
                                    <span class="badge" style="background: #e8f4fd; color: #2980b9; padding: 4px 12px;">
                                        ♿ مناسب للكراسي
                                    </span>
                                @endif
                            </div>
                            <div style="background: #f8f6f4; border-radius: 12px; padding: 15px; margin-top: 15px;">
                                <div style="color: #888; font-size: 13px;">سعر التذكرة</div>
                                <div style="font-size: 24px; font-weight: 700; color: #c0392b;">
                                    ${{ $attraction->price }}
                                    <small style="font-size: 14px; color: #aaa;">/ للشخص</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== نموذج الحجز ===== -->
                <div class="col-md-7">
                    <div class="card" style="border: none; border-radius: 16px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); background: #fff;">
                        <h5 class="fw-bold" style="color: #2d2d2d; margin-bottom: 20px;">
                            <i class="fas fa-ticket-alt" style="color: #c0392b;"></i> بيانات الحجز
                        </h5>

                        <form method="POST" action="{{ route('tickets.store') }}" id="ticketForm">
                            @csrf
                            <input type="hidden" name="attraction_id" value="{{ $attraction->id ?? '' }}">

                            <div class="mb-3">
                                <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                    <i class="fas fa-calendar-day" style="color: #c0392b;"></i> تاريخ الزيارة
                                </label>
                                <input type="date" name="visit_date" class="form-control"
                                       style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0;"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                @error('visit_date')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                    <i class="fas fa-clock" style="color: #c0392b;"></i> الوقت (اختياري)
                                </label>
                                <input type="time" name="visit_time" class="form-control"
                                       style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0;">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold" style="color: #555; font-size: 14px;">
                                    <i class="fas fa-users" style="color: #c0392b;"></i> عدد التذاكر
                                </label>
                                <input type="number" name="quantity" class="form-control"
                                       style="border-radius: 12px; padding: 12px 16px; border: 2px solid #e8e4e0;"
                                       value="1" min="1" max="10" required id="quantityInput">
                                @error('quantity')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ===== السعر الإجمالي ===== -->
                            <div style="background: #f8f6f4; border-radius: 12px; padding: 15px; margin: 20px 0;">
                                <div class="d-flex justify-content-between" style="color: #888; font-size: 14px;">
                                    <span>سعر التذكرة</span>
                                    <span>${{ $attraction->price ?? 0 }}</span>
                                </div>
                                <div class="d-flex justify-content-between mt-1" style="color: #888; font-size: 14px;">
                                    <span>العدد</span>
                                    <span id="quantityDisplay">1</span>
                                </div>
                                <hr style="border-color: #ddd; margin: 10px 0;">
                                <div class="d-flex justify-content-between">
                                    <span style="font-weight: 700; color: #2d2d2d;">الإجمالي</span>
                                    <span style="font-weight: 700; color: #c0392b; font-size: 20px;" id="totalPrice">
                                        ${{ $attraction->price ?? 0 }}
                                    </span>
                                </div>
                            </div>

                            <!-- ===== ✅ طريقة الدفع (جديد) ===== -->
                            <div class="mb-3">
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
                                            💰 المحفظة
                                            <span style="color: #888; font-size: 13px;">
                                                (رصيد: ${{ number_format(Auth::user()->getWalletBalance(), 2) }})
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                @error('payment_method')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ===== ✅ رسالة تحذير للمحفظة (جديد) ===== -->
                            <div id="walletWarning" style="display: none; background: #fef6f5; border: 1px solid #fde8e4; border-radius: 12px; padding: 12px 16px; margin-bottom: 15px;">
                                <div class="d-flex align-items-center gap-3">
                                    <span style="font-size: 20px;">⚠️</span>
                                    <div style="font-size: 13px; color: #888;">
                                        رصيد محفظتك: <strong style="color: #27ae60;">${{ number_format(Auth::user()->getWalletBalance(), 2) }}</strong>
                                        <br>
                                        سعر التذكرة: <strong style="color: #c0392b;">${{ $attraction->price ?? 0 }}</strong>
                                        @php
                                            $walletBalance = Auth::user()->getWalletBalance();
                                            $ticketPrice = $attraction->price ?? 0;
                                        @endphp
                                        @if($walletBalance < $ticketPrice)
                                            <br>
                                            <span style="color: #e74c3c; font-weight: 600;">
                                                ❌ رصيد غير كافي! يرجى شحن المحفظة أو اختيار بطاقة.
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- ===== CyberDNA ===== -->
                            <div style="background: #fef6f5; border: 1px solid #fde8e4; border-radius: 12px; padding: 12px 16px; margin-bottom: 20px;">
                                <div class="d-flex align-items-center gap-3">
                                    <span style="font-size: 24px;">🛡️</span>
                                    <div>
                                        <div style="font-size: 14px; font-weight: 700; color: #2d2d2d;">محمي بواسطة CyberDNA</div>
                                        <div style="font-size: 12px; color: #888;">
                                            سيتم تحليل سلوكك أثناء الحجز لاكتشاف أي نشاط مشبوه
                                        </div>
                                    </div>
                                    <span class="badge" style="background: #d4edda; color: #155724; padding: 4px 12px; margin-right: auto;">
                                        ✅ نشط
                                    </span>
                                </div>
                            </div>

                            <button type="submit" class="btn w-100 py-3"
                                    style="background: #c0392b; color: #fff; border: none; border-radius: 50px; font-weight: 700; font-size: 16px; transition: all 0.3s ease;">
                                <i class="fas fa-ticket-alt me-2"></i>
                                تأكيد الحجز
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantityInput');
    const quantityDisplay = document.getElementById('quantityDisplay');
    const totalPrice = document.getElementById('totalPrice');
    const pricePerTicket = {{ $attraction->price ?? 0 }};

    quantityInput.addEventListener('input', function() {
        const qty = parseInt(this.value) || 1;
        const total = qty * pricePerTicket;
        quantityDisplay.textContent = qty;
        totalPrice.textContent = '$' + total.toFixed(2);
    });

    // ===== ✅ تبديل طريقة الدفع (جديد) =====
    const walletWarning = document.getElementById('walletWarning');
    const payCard = document.getElementById('payCard');
    const payWallet = document.getElementById('payWallet');

    function togglePaymentMethod() {
        if (payWallet.checked) {
            walletWarning.style.display = 'block';
        } else {
            walletWarning.style.display = 'none';
        }
    }

    payCard.addEventListener('change', togglePaymentMethod);
    payWallet.addEventListener('change', togglePaymentMethod);
});
</script>
@endsection
