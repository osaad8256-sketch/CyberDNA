@extends('layouts.app')

@section('title', __('messages.planner_title') . ' - CyberHeritage')

@section('content')
<style>
    .planner-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .planner-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .planner-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
    }
    .planner-header p {
        color: #999;
        font-size: 16px;
        margin: 0;
    }

    .planner-card {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
    }

    .planner-card .form-label {
        font-weight: 600;
        color: #555;
        font-size: 14px;
        margin-bottom: 5px;
    }
    .planner-card .form-label i {
        color: #c0392b;
        margin-left: 4px;
    }

    .planner-card .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        border: 2px solid #e8e4e0;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #faf8f7;
    }
    .planner-card .form-control:focus {
        border-color: #c0392b;
        box-shadow: 0 0 0 4px rgba(192,57,43,0.04);
        background: #fff;
    }
    .planner-card .form-control:disabled {
        background: #f0ece8;
        cursor: not-allowed;
    }

    .planner-card select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left 16px center;
        padding-left: 40px;
    }

    .planner-card .btn-planner {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        transition: all 0.3s ease;
        width: 100%;
        cursor: pointer;
    }
    .planner-card .btn-planner:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(192,57,43,0.15);
    }
    .planner-card .btn-planner:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .interest-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 18px;
        border-radius: 50px;
        border: 2px solid #e8e4e0;
        background: #fff;
        font-size: 14px;
        font-weight: 600;
        color: #888;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 4px;
    }
    .interest-btn:hover {
        border-color: #c0392b;
        color: #c0392b;
    }
    .interest-btn.active {
        background: #c0392b;
        color: #fff;
        border-color: #c0392b;
    }
    .interest-btn input {
        display: none;
    }

    .result-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-top: 25px;
        animation: slideUp 0.5s ease both;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .day-card {
        background: #faf8f7;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 14px;
        border-right: 4px solid #c0392b;
    }
    .day-card h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 12px;
    }
    .day-card .attraction-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        border-bottom: 1px solid #eee;
    }
    .day-card .attraction-item:last-child {
        border-bottom: none;
    }
    .day-card .attraction-item img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .day-card .attraction-item .info {
        flex: 1;
    }
    .day-card .attraction-item .info .name {
        font-weight: 600;
        color: #2d2d2d;
        font-size: 14px;
    }
    .day-card .attraction-item .info .location {
        font-size: 12px;
        color: #999;
    }
    .day-card .attraction-item .price {
        font-weight: 700;
        color: #c0392b;
        font-size: 15px;
        white-space: nowrap;
    }

    .cost-summary {
        background: #faf8f7;
        border-radius: 14px;
        padding: 18px 20px;
    }
    .cost-summary .row-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .cost-summary .row-item:last-child {
        border-bottom: none;
    }
    .cost-summary .row-item .label {
        color: #888;
    }
    .cost-summary .row-item .value {
        font-weight: 600;
        color: #2d2d2d;
    }
    .cost-summary .row-item .value.highlight {
        color: #c0392b;
    }
    .cost-summary .total {
        font-size: 20px;
        font-weight: 700;
        color: #c0392b;
        padding-top: 10px;
        border-top: 2px solid #ddd;
        margin-top: 8px;
        display: flex;
        justify-content: space-between;
    }

    .btn-print {
        background: transparent;
        border: 2px solid #c0392b;
        color: #c0392b;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-print:hover {
        background: #c0392b;
        color: #fff;
    }

    .alert-custom {
        padding: 12px 18px;
        border-radius: 12px;
        margin-bottom: 16px;
        font-size: 14px;
    }
    .alert-custom.error {
        background: #fdedec;
        color: #a93226;
        border: 1px solid #f5c6cb;
    }
    .alert-custom.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .no-results {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }
    .no-results .icon {
        font-size: 56px;
        opacity: 0.2;
        margin-bottom: 10px;
    }

    .summary-box {
        background: #f8f6f4;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }
    .summary-box .row-summary {
        display: flex;
        justify-content: space-around;
        text-align: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .summary-box .row-summary .col-summary {
        flex: 1;
        min-width: 80px;
    }
    .summary-box .row-summary .col-summary .label {
        font-size: 12px;
        color: #888;
    }
    .summary-box .row-summary .col-summary .value {
        font-weight: 700;
        color: #2d2d2d;
        font-size: 16px;
    }
    .summary-box .row-summary .col-summary .value.highlight {
        color: #c0392b;
    }
    .summary-box .row-summary .col-summary .value.green {
        color: #27ae60;
    }

    .badge-accessible {
        background: #e8f4fd;
        color: #2980b9;
        font-size: 10px;
        padding: 2px 10px;
        border-radius: 50px;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .planner-header h2 { font-size: 26px; }
        .planner-card { padding: 20px; }
        .interest-btn { font-size: 12px; padding: 6px 14px; }
        .summary-box .row-summary .col-summary { flex: 0 0 50%; }
    }
    @media (max-width: 576px) {
        .planner-header h2 { font-size: 22px; }
        .planner-card { padding: 16px; }
        .day-card { padding: 14px; }
        .day-card .attraction-item { flex-wrap: wrap; }
        .day-card .attraction-item img { width: 40px; height: 40px; }
        .summary-box .row-summary .col-summary { flex: 0 0 100%; }
        .cost-summary .total { font-size: 17px; }
    }

    @media print {
        .planner-card { display: none; }
        .btn-print { display: none; }
        .result-card { box-shadow: none; border: 1px solid #ddd; }
        .planner-header { margin-bottom: 15px; }
        .planner-header h2 { font-size: 24px; }
        .day-card { break-inside: avoid; }
        .cost-summary { break-inside: avoid; }
    }
</style>

<div class="planner-page">
    <div class="container">

        <div class="planner-header">
            <h2>🗺️ {{ __('messages.planner_title') }}</h2>
            <p>{{ __('messages.planner_subtitle') }}</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- ===== رسائل التنبيه ===== --}}
                @if(session('error'))
                    <div class="alert-custom error">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert-custom success">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif

                {{-- ===== نموذج التخطيط ===== --}}
                <div class="planner-card" data-aos="fade-up">
                    <form method="POST" action="{{ route('trip-planner.plan') }}" id="plannerForm">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> {{ __('messages.planner_location') }}</label>
                            <input type="text" name="location" class="form-control" placeholder="{{ __('messages.planner_location_placeholder') }}" value="{{ old('location', $location ?? '') }}" required>
                            <small style="color:#aaa; font-size:12px;">💡 {{ __('messages.planner_location_hint') }}</small>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-calendar-day"></i> {{ __('messages.planner_days') }}</label>
                                <input type="number" name="days" class="form-control" min="1" max="14" value="{{ old('days', $daysCount ?? 3) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-wallet"></i> {{ __('messages.planner_budget') }}</label>
                                <input type="number" name="budget" class="form-control" min="0" step="100" placeholder="{{ __('messages.planner_budget_placeholder') }}" value="{{ old('budget', $budget ?? '') }}" required>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label"><i class="fas fa-users"></i> {{ __('messages.planner_travelers') }}</label>
                            <select name="travelers" class="form-control" required>
                                @for($i = 1; $i <= 20; $i++)
                                    <option value="{{ $i }}" {{ old('travelers', $travelers ?? 1) == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? __('messages.planner_traveler_single') : __('messages.planner_traveler_plural') }}
                                    </option>
                                @endfor
                            </select>
                            <small style="color:#aaa; font-size:12px;">{{ __('messages.planner_travelers_hint') }}</small>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label"><i class="fas fa-heart"></i> {{ __('messages.planner_interests') }}</label>
                            <div class="d-flex flex-wrap">
                                @php
                                    $oldInterests = old('interests', ['تاريخي']);
                                @endphp
                                <label class="interest-btn {{ in_array('تاريخي', $oldInterests) ? 'active' : '' }}">
                                    <input type="checkbox" name="interests[]" value="تاريخي" {{ in_array('تاريخي', $oldInterests) ? 'checked' : '' }}> 🏛️ {{ __('messages.planner_interest_historical') }}
                                </label>
                                <label class="interest-btn {{ in_array('طبيعي', $oldInterests) ? 'active' : '' }}">
                                    <input type="checkbox" name="interests[]" value="طبيعي" {{ in_array('طبيعي', $oldInterests) ? 'checked' : '' }}> 🌿 {{ __('messages.planner_interest_nature') }}
                                </label>
                                <label class="interest-btn {{ in_array('ثقافي', $oldInterests) ? 'active' : '' }}">
                                    <input type="checkbox" name="interests[]" value="ثقافي" {{ in_array('ثقافي', $oldInterests) ? 'checked' : '' }}> 🎭 {{ __('messages.planner_interest_cultural') }}
                                </label>
                                <label class="interest-btn {{ in_array('مغامرات', $oldInterests) ? 'active' : '' }}">
                                    <input type="checkbox" name="interests[]" value="مغامرات" {{ in_array('مغامرات', $oldInterests) ? 'checked' : '' }}> 🧗 {{ __('messages.planner_interest_adventure') }}
                                </label>
                                <label class="interest-btn {{ in_array('بحر', $oldInterests) ? 'active' : '' }}">
                                    <input type="checkbox" name="interests[]" value="بحر" {{ in_array('بحر', $oldInterests) ? 'checked' : '' }}> 🌊 {{ __('messages.planner_interest_beach') }}
                                </label>
                            </div>
                            @error('interests')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="accessible" class="form-check-input" id="accessible" {{ old('accessible') ? 'checked' : '' }}>
                                <label class="form-check-label" for="accessible" style="color:#555;">
                                    ♿ {{ __('messages.planner_accessible') }}
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn-planner mt-2" id="submitBtn">
                            <i class="fas fa-magic me-2"></i> {{ __('messages.planner_btn') }}
                        </button>
                    </form>
                </div>

                {{-- ===== النتائج ===== --}}
                @if(isset($hasResults) && $hasResults && isset($days) && count($days) > 0)
                <div class="result-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold" style="color: #2d2d2d; margin: 0;">
                            <i class="fas fa-route" style="color: #c0392b;"></i> {{ __('messages.planner_result_title') }} - {{ $location ?? '' }}
                        </h4>
                        <button onclick="window.print()" class="btn-print">
                            <i class="fas fa-print me-2"></i> {{ __('messages.planner_print') }}
                        </button>
                    </div>

                    {{-- ===== ملخص ===== --}}
                    <div class="summary-box">
                        <div class="row-summary">
                            <div class="col-summary">
                                <div class="label">🗓️ {{ __('messages.planner_summary_days') }}</div>
                                <div class="value">{{ $daysCount ?? 0 }} {{ __('messages.planner_days_unit') }}</div>
                            </div>
                            <div class="col-summary">
                                <div class="label">💰 {{ __('messages.planner_summary_budget') }}</div>
                                <div class="value">{{ number_format($budget ?? 0) }} ج</div>
                            </div>
                            <div class="col-summary">
                                <div class="label">👥 {{ __('messages.planner_summary_travelers') }}</div>
                                <div class="value highlight">{{ $travelers ?? 1 }} {{ __('messages.planner_person_unit') }}</div>
                            </div>
                            <div class="col-summary">
                                <div class="label">🏛️ {{ __('messages.planner_summary_attractions') }}</div>
                                <div class="value highlight">
                                    {{ $totalAttractions ?? 0 }}
                                </div>
                            </div>
                            @if(isset($accessibleCount) && $accessibleCount > 0)
                            <div class="col-summary">
                                <div class="label">♿ {{ __('messages.planner_summary_accessible') }}</div>
                                <div class="value green">{{ $accessibleCount }}</div>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if(isset($accessibleCount) && $accessibleCount > 0)
                        <div class="alert alert-success mb-3">
                            ♿ {{ __('messages.planner_accessible_found', ['count' => $accessibleCount]) }}
                        </div>
                    @endif

                    {{-- ===== الأيام ===== --}}
                    @foreach($days as $day)
                    <div class="day-card">
                        <h5>📅 {{ __('messages.planner_day') }} {{ $day['day'] }}</h5>
                        @foreach($day['attractions'] as $attraction)
                        <div class="attraction-item">
                            @if($attraction->image_url)
                                <img src="{{ asset('storage/' . $attraction->image_url) }}" alt="{{ $attraction->name }}" onerror="this.src='https://via.placeholder.com/50x50?text={{ urlencode(substr($attraction->name, 0, 2)) }}'" loading="lazy">
                            @else
                                <img src="https://via.placeholder.com/50x50?text={{ urlencode(substr($attraction->name, 0, 2)) }}" alt="{{ $attraction->name }}">
                            @endif
                            <div class="info">
                                <div class="name">{{ $attraction->name }}</div>
                                <div class="location"><i class="fas fa-map-marker-alt" style="color:#c0392b;"></i> {{ $attraction->location }}</div>
                                @if($attraction->has_wheelchair_access)
                                    <span class="badge-accessible">♿ {{ __('messages.planner_accessible_badge') }}</span>
                                @endif
                            </div>
                            <div class="price">${{ $attraction->price }}</div>
                        </div>
                        @endforeach
                    </div>
                    @endforeach

                    {{-- ===== التكلفة ===== --}}
                    <div class="cost-summary">
                        <div class="row-item">
                            <span class="label">🏨 {{ __('messages.planner_cost_hotel', ['travelers' => $travelers ?? 1, 'days' => $daysCount ?? 0]) }}</span>
                            <span class="value">${{ number_format($hotelCost ?? 0, 2) }}</span>
                        </div>
                        <div class="row-item">
                            <span class="label">🍔 {{ __('messages.planner_cost_food', ['travelers' => $travelers ?? 1, 'days' => $daysCount ?? 0]) }}</span>
                            <span class="value">${{ number_format($foodCost ?? 0, 2) }}</span>
                        </div>
                        <div class="row-item">
                            <span class="label">🚕 {{ __('messages.planner_cost_transport', ['travelers' => $travelers ?? 1]) }}</span>
                            <span class="value">${{ number_format($transportCost ?? 0, 2) }}</span>
                        </div>
                        <div class="row-item">
                            <span class="label">🎫 {{ __('messages.planner_cost_tickets', ['travelers' => $travelers ?? 1, 'attractions' => $totalAttractions ?? 0]) }}</span>
                            <span class="value highlight">${{ number_format($totalCost ?? 0, 2) }}</span>
                        </div>
                        <div class="total">
                            <span>💰 {{ __('messages.planner_cost_total') }}</span>
                            <span>${{ number_format(($totalCost ?? 0) + ($hotelCost ?? 0) + ($foodCost ?? 0) + ($transportCost ?? 0), 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="{{ route('trip-planner.index') }}" class="btn btn-secondary" style="border-radius:50px; padding:10px 30px; border:2px solid #ddd; color:#888; text-decoration:none; display:inline-block;">
                            <i class="fas fa-redo me-2"></i> {{ __('messages.planner_new_plan') }}
                        </a>
                    </div>
                </div>
                @elseif(isset($hasResults) && !$hasResults)
                    <div class="result-card" style="text-align:center; padding:40px;">
                        <div class="no-results">
                            <div class="icon">🔍</div>
                            <h5 style="color:#2d2d2d;">{{ __('messages.planner_no_results_title') }}</h5>
                            <p style="color:#888;">
                                @if($location)
                                    {{ __('messages.planner_no_results_location', ['location' => $location]) }}
                                @else
                                    {{ __('messages.planner_no_results_general') }}
                                @endif
                            </p>
                            <p style="color:#aaa; font-size:13px; margin-top:4px;">
                                💡 {{ __('messages.planner_no_results_hint') }}
                            </p>
                            <a href="{{ route('trip-planner.index') }}" class="btn btn-secondary" style="border-radius:50px; padding:10px 30px; border:2px solid #ddd; color:#888; text-decoration:none; display:inline-block; margin-top:12px;">
                                <i class="fas fa-redo me-2"></i> {{ __('messages.planner_try_again') }}
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>

<script>
    // ===== أزرار الاهتمامات =====
    document.querySelectorAll('.interest-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const checkbox = this.querySelector('input[type="checkbox"]');
            checkbox.checked = !checkbox.checked;
            this.classList.toggle('active');
        });
    });

    // ===== إرسال النموذج =====
    document.getElementById('plannerForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> {{ __('messages.planner_loading') }}';
        btn.disabled = true;
    });
</script>
@endsection