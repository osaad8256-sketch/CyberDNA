@extends('layouts.app')

@section('title', $hotel->name . ' - CyberHeritage')

@section('content')
<style>
    .hotel-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .hotel-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
    }

    .hotel-card .image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 16px;
    }

    .hotel-card .name {
        font-size: 28px;
        font-weight: 800;
        color: #2d2d2d;
        margin-bottom: 6px;
    }
    .hotel-card .location {
        font-size: 14px;
        color: #999;
    }
    .hotel-card .location i {
        color: #c0392b;
    }
    .hotel-card .price {
        font-size: 28px;
        font-weight: 900;
        color: #c0392b;
        margin: 12px 0;
    }
    .hotel-card .price small {
        font-weight: 400;
        color: #888;
        font-size: 16px;
    }
    .hotel-card .description {
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        margin: 12px 0;
    }
    .hotel-card .stars {
        font-size: 20px;
        color: #fbbf24;
        margin: 6px 0;
    }

    .amenities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        padding: 12px 0;
        border-top: 1px solid #f0f0f0;
        margin-top: 12px;
    }
    .amenities-grid .item {
        padding: 8px 12px;
        background: #f8f6f4;
        border-radius: 10px;
        font-size: 14px;
        color: #555;
        text-align: center;
    }
    .amenities-grid .item.active {
        color: #27ae60;
    }
    .amenities-grid .item.inactive {
        color: #ccc;
    }

    .booking-form {
        background: #f8f6f4;
        border-radius: 16px;
        padding: 20px;
        margin-top: 20px;
    }
    .booking-form .form-control {
        border-radius: 10px;
        padding: 10px 14px;
        border: 2px solid #e8e4e0;
    }
    .booking-form .form-control:focus {
        border-color: #c0392b;
        box-shadow: 0 0 0 3px rgba(192,57,43,0.06);
    }

    .btn-book-now {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-book-now:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(192,57,43,0.25);
    }

    @media (max-width: 768px) {
        .hotel-card .name { font-size: 22px; }
        .hotel-card .price { font-size: 22px; }
        .amenities-grid { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); }
    }
</style>

<div class="hotel-page">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="hotel-card">
                    <img src="{{ asset('storage/' . $hotel->image_url) }}" 
                         alt="{{ $hotel->name }}"
                         class="image"
                         onerror="this.src='https://via.placeholder.com/600x400?text={{ urlencode($hotel->name) }}'">
                </div>
            </div>

            <div class="col-md-6">
                <div class="hotel-card">
                    <div class="stars">{{ $hotel->getStarsDisplay() }}</div>
                    <div class="name">{{ $hotel->name }}</div>
                    <div class="location"><i class="fas fa-map-marker-alt"></i> {{ $hotel->location }}</div>
                    <div class="price">${{ number_format($hotel->price_per_night, 2) }} <small>/ لليلة</small></div>
                    <div class="description">{{ $hotel->description }}</div>

                    <div class="amenities-grid">
                        <div class="item {{ $hotel->has_wifi ? 'active' : 'inactive' }}">📶 WiFi</div>
                        <div class="item {{ $hotel->has_parking ? 'active' : 'inactive' }}">🅿️ موقف</div>
                        <div class="item {{ $hotel->has_restaurant ? 'active' : 'inactive' }}">🍽️ مطعم</div>
                        <div class="item {{ $hotel->has_pool ? 'active' : 'inactive' }}">🏊 مسبح</div>
                        <div class="item {{ $hotel->has_gym ? 'active' : 'inactive' }}">💪 نادي رياضي</div>
                    </div>

                    <div class="booking-form">
                        <form method="POST" action="{{ route('hotels.book', $hotel) }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label">تاريخ الدخول</label>
                                    <input type="date" name="check_in" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">تاريخ الخروج</label>
                                    <input type="date" name="check_out" class="form-control" min="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">عدد الغرف</label>
                                    <input type="number" name="rooms" class="form-control" value="1" min="1" max="5" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">عدد الضيوف</label>
                                    <input type="number" name="guests" class="form-control" value="2" min="1" max="10" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">طريقة الدفع</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input type="radio" name="payment_method" value="wallet" id="payWallet" checked>
                                            <label for="payWallet">💰 المحفظة</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" name="payment_method" value="card" id="payCard">
                                            <label for="payCard">💳 بطاقة</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">طلبات خاصة</label>
                                    <textarea name="special_requests" class="form-control" rows="2" placeholder="أي طلبات إضافية..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-book-now">
                                        <i class="fas fa-check-circle me-2"></i> تأكيد الحجز
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection