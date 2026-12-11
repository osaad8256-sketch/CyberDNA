@extends('layouts.app')

@section('title', 'جدول الرحلة - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge-cyber mb-2">
            <i class="fas fa-route me-1"></i> خطط لرحلتك
        </span>
        <h2 class="fw-bold" style="font-size: 36px;">🗺️ جدول الرحلة المخصص</h2>
        <p style="color: #aaa; font-size: 16px; max-width: 500px; margin: 0 auto;">
            خطط لرحلتك حسب ميزانيتك ووقتك واهتماماتك
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-cyber" data-aos="fade-up">
                <div style="background: linear-gradient(135deg, rgba(192, 57, 43, 0.04), rgba(243, 156, 18, 0.04)); border-radius: 16px; padding: 25px; margin-bottom: 20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div style="font-size: 40px;">🗺️</div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color: #2d2d2d;">أنشئ جدول رحلتك</h5>
                            <p style="color: #888; font-size: 14px; margin: 0;">
                                حدد التواريخ والميزانية وسنقترح لك أفضل خطة
                            </p>
                        </div>
                    </div>
                </div>

                <form class="form-cyber" onsubmit="event.preventDefault(); createItinerary();">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar-alt me-1" style="color: #c0392b;"></i> تاريخ البداية
                        </label>
                        <input type="date" id="startDate" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar-check me-1" style="color: #c0392b;"></i> تاريخ النهاية
                        </label>
                        <input type="date" id="endDate" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-wallet me-1" style="color: #c0392b;"></i> الميزانية ($)
                        </label>
                        <input type="number" id="itineraryBudget" class="form-control" placeholder="أدخل ميزانيتك" min="0" step="10" required>
                    </div>

                    <button type="submit" class="btn btn-cyber w-100 py-3">
                        <i class="fas fa-magic me-2"></i> إنشاء جدول الرحلة
                    </button>
                </form>

                <div id="itineraryResult" class="mt-4" style="display: none;">
                    <h6 class="fw-bold mb-3">📋 جدول رحلتك</h6>
                    <div id="itineraryContent" style="background: rgba(0,0,0,0.02); border-radius: 12px; padding: 20px;">
                        <!-- المحتوى يظهر هنا -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function createItinerary() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const budget = document.getElementById('itineraryBudget').value;

    if (!startDate || !endDate || !budget) {
        alert('يرجى إدخال جميع البيانات');
        return;
    }

    const start = new Date(startDate);
    const end = new Date(endDate);
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays < 1) {
        alert('يجب أن تكون مدة الرحلة يوم واحد على الأقل');
        return;
    }

    const attractions = [
        { name: '🏛️ المتحف المصري', price: 50, location: 'القاهرة' },
        { name: '🔺 أهرامات الجيزة', price: 120, location: 'الجيزة' },
        { name: '🏛️ معبد الكرنك', price: 80, location: 'الأقصر' },
        { name: '⚰️ وادي الملوك', price: 90, location: 'الأقصر' },
        { name: '🏰 قلعة صلاح الدين', price: 60, location: 'القاهرة' },
        { name: '🏛️ معبد أبو سمبل', price: 100, location: 'أسوان' }
    ];

    // اختيار الوجهات حسب الميزانية
    let selected = [];
    let remainingBudget = budget;
    const shuffled = attractions.sort(() => 0.5 - Math.random());

    for (const attr of shuffled) {
        if (attr.price <= remainingBudget) {
            selected.push(attr);
            remainingBudget -= attr.price;
        }
        if (selected.length >= diffDays) break;
    }

    if (selected.length === 0) {
        document.getElementById('itineraryContent').innerHTML = `
            <div class="text-center py-4">
                <p style="color: #aaa;">ميزانيتك غير كافية لأي وجهة. جرب زيادة الميزانية</p>
            </div>
        `;
    } else {
        const totalCost = selected.reduce((sum, a) => sum + a.price, 0);
        document.getElementById('itineraryContent').innerHTML = `
            <div style="margin-bottom: 15px;">
                <div class="d-flex justify-content-between">
                    <span style="color: #888;">📅 المدة</span>
                    <span style="font-weight: 600;">${diffDays} أيام</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: #888;">💰 الميزانية</span>
                    <span style="font-weight: 600;">$${budget}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: #888;">💵 التكلفة المتوقعة</span>
                    <span style="font-weight: 700; color: #c0392b;">$${totalCost}</span>
                </div>
                <hr style="border-color: rgba(0,0,0,0.04); margin: 12px 0;">
            </div>
            <div style="background: rgba(0,0,0,0.02); border-radius: 12px; padding: 15px;">
                <h6 class="fw-bold mb-2">📍 الوجهات المقترحة</h6>
                ${selected.map((a, i) => `
                    <div class="d-flex justify-content-between align-items-center p-2" style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                        <div>
                            <span style="font-weight: 600; font-size: 14px;">${a.name}</span>
                            <br>
                            <small style="color: #aaa; font-size: 12px;">📌 ${a.location}</small>
                        </div>
                        <span style="font-weight: 700; color: #c0392b; font-size: 14px;">$${a.price}</span>
                    </div>
                `).join('')}
            </div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('attractions') }}" class="btn btn-cyber btn-cyber-sm flex-grow-1">
                    <i class="fas fa-map-marked-alt me-1"></i> استكشف الوجهات
                </a>
                <button class="btn btn-cyber-outline btn-cyber-sm" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> طباعة
                </button>
            </div>
        `;
    }

    document.getElementById('itineraryResult').style.display = 'block';
    document.getElementById('itineraryResult').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
@endpush
@endsection
