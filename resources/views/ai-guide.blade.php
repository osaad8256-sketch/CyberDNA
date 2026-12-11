@extends('layouts.app')

@section('title', 'المرشد السياحي الذكي - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge-cyber mb-2">
            <i class="fas fa-robot me-1"></i> الذكاء الاصطناعي
        </span>
        <h2 class="fw-bold" style="font-size: 36px;">🤖 المرشد السياحي الذكي</h2>
        <p style="color: #aaa; font-size: 16px; max-width: 500px; margin: 0 auto;">
            احصل على توصيات ذكية حسب ميزانيتك ووقتك واهتماماتك
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-cyber" data-aos="fade-up">
                <div style="background: linear-gradient(135deg, rgba(192, 57, 43, 0.04), rgba(243, 156, 18, 0.04)); border-radius: 16px; padding: 25px; margin-bottom: 20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div style="font-size: 40px;">🤖</div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color: #2d2d2d;">مرحباً بك في المرشد الذكي</h5>
                            <p style="color: #888; font-size: 14px; margin: 0;">
                                أخبرني بميزانيتك ووقتك وسأقترح لك أفضل الوجهات
                            </p>
                        </div>
                    </div>
                </div>

                <form class="form-cyber" onsubmit="event.preventDefault(); showRecommendations();">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-wallet me-1" style="color: #c0392b;"></i> الميزانية ($)
                        </label>
                        <input type="number" id="budget" class="form-control" placeholder="أدخل ميزانيتك" min="0" step="10" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-clock me-1" style="color: #c0392b;"></i> مدة الرحلة (أيام)
                        </label>
                        <input type="number" id="days" class="form-control" placeholder="عدد الأيام" min="1" max="14" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-heart me-1" style="color: #c0392b;"></i> الاهتمامات
                        </label>
                        <select id="interests" class="form-control">
                            <option value="تاريخي">🏛️ تاريخي - متاحف وآثار</option>
                            <option value="طبيعي">🌿 طبيعي - بحار وجبال</option>
                            <option value="ثقافي">🎭 ثقافي - فنون وموسيقى</option>
                            <option value="ترفيهي">🎢 ترفيهي - أنشطة ومغامرات</option>
                            <option value="الكل">🌟 الكل</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cyber w-100 py-3">
                        <i class="fas fa-magic me-2"></i> احصل على توصياتي
                    </button>
                </form>

                <div id="recommendations" class="mt-4" style="display: none;">
                    <h6 class="fw-bold mb-3">🌟 التوصيات المقترحة</h6>
                    <div id="results" class="row g-3">
                        <!-- النتائج تظهر هنا -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showRecommendations() {
    const budget = document.getElementById('budget').value;
    const days = document.getElementById('days').value;
    const interests = document.getElementById('interests').value;

    if (!budget || !days) {
        alert('يرجى إدخال الميزانية وعدد الأيام');
        return;
    }

    const recommendations = [
        {
            name: 'المتحف المصري + أهرامات الجيزة',
            description: 'جولة تاريخية في قلب القاهرة',
            price: 170,
            days: 2,
            type: 'تاريخي'
        },
        {
            name: 'معبد الكرنك + وادي الملوك',
            description: 'استكشاف أعظم المعابد في الأقصر',
            price: 170,
            days: 2,
            type: 'تاريخي'
        },
        {
            name: 'معبد أبو سمبل + فيلة',
            description: 'رحلة إلى أعظم المعابد في أسوان',
            price: 185,
            days: 2,
            type: 'تاريخي'
        },
        {
            name: 'شرم الشيخ + الغردقة',
            description: 'استمتع بالبحر الأحمر والشواطئ الساحرة',
            price: 250,
            days: 3,
            type: 'طبيعي'
        },
        {
            name: 'مدينة الأقصر المتكاملة',
            description: 'كل معالم الأقصر في رحلة واحدة',
            price: 220,
            days: 3,
            type: 'ثقافي'
        }
    ];

    const filtered = recommendations.filter(r => {
        const budgetMatch = r.price <= budget;
        const daysMatch = r.days <= days;
        const interestMatch = interests === 'الكل' || r.type === interests;
        return budgetMatch && daysMatch && interestMatch;
    });

    const resultsDiv = document.getElementById('results');
    const recommendationsDiv = document.getElementById('recommendations');

    if (filtered.length === 0) {
        resultsDiv.innerHTML = `
            <div class="col-12 text-center py-4">
                <div style="font-size: 40px;">🔍</div>
                <p style="color: #aaa;">لا توجد توصيات تناسب معاييرك. جرب تعديل الميزانية أو عدد الأيام</p>
            </div>
        `;
    } else {
        resultsDiv.innerHTML = filtered.map(r => `
            <div class="col-md-6">
                <div style="background: rgba(0,0,0,0.02); border-radius: 12px; padding: 15px; border: 1px solid rgba(0,0,0,0.04);">
                    <h6 class="fw-bold mb-1">${r.name}</h6>
                    <p style="color: #888; font-size: 13px; margin: 0;">${r.description}</p>
                    <div class="d-flex justify-content-between mt-2">
                        <span style="color: #aaa; font-size: 12px;">
                            <i class="fas fa-clock me-1"></i> ${r.days} أيام
                        </span>
                        <span style="font-weight: 700; color: #c0392b;">$${r.price}</span>
                    </div>
                    <a href="{{ route('attractions') }}" class="btn btn-cyber btn-cyber-sm w-100 mt-2">
                        <i class="fas fa-map-marked-alt me-1"></i> استكشف
                    </a>
                </div>
            </div>
        `).join('');
    }

    recommendationsDiv.style.display = 'block';
    recommendationsDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
@endpush
@endsection
