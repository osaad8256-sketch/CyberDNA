@extends('layouts.app')

@section('title', __('messages.hotels_title') . ' - CyberHeritage')

@section('content')
<style>
    .hotels-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .page-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .page-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
    }
    .page-header p {
        color: #999;
        font-size: 16px;
        margin: 0;
    }

    .hotels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .hotel-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .hotel-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
        border-color: rgba(192,57,43,0.06);
    }

    .hotel-card .img-wrapper {
        height: 200px;
        overflow: hidden;
        background: #f0ebe6;
        position: relative;
    }
    .hotel-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }
    .hotel-card:hover .img-wrapper img {
        transform: scale(1.04);
    }
    .hotel-card .img-wrapper .badge-stars {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        background: rgba(0,0,0,0.6);
        color: #fbbf24;
    }

    .hotel-card .body {
        padding: 16px 18px 18px;
    }
    .hotel-card .body .name {
        font-weight: 700;
        font-size: 18px;
        color: #2d2d2d;
        margin: 0;
    }
    .hotel-card .body .location {
        color: #999;
        font-size: 13px;
        margin: 2px 0 6px;
    }
    .hotel-card .body .location i {
        color: #c0392b;
    }
    .hotel-card .body .amenities {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin: 8px 0;
    }
    .hotel-card .body .amenities span {
        padding: 2px 10px;
        border-radius: 50px;
        font-size: 11px;
        background: #f0ebe6;
        color: #555;
    }
    .hotel-card .body .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    .hotel-card .body .bottom .price {
        font-weight: 700;
        color: #c0392b;
        font-size: 18px;
    }
    .hotel-card .body .bottom .price small {
        font-weight: 400;
        color: #888;
        font-size: 13px;
    }
    .hotel-card .body .bottom .btn-book {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .hotel-card .body .bottom .btn-book:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(192,57,43,0.2);
    }

    .empty-state {
        text-align: center;
        padding: 60px 0;
        color: #aaa;
        grid-column: 1 / -1;
    }
    .empty-state .icon {
        font-size: 56px;
        opacity: 0.2;
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .page-header h2 { font-size: 26px; }
        .hotels-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
    }
    @media (max-width: 576px) {
        .page-header h2 { font-size: 22px; }
        .hotels-grid { grid-template-columns: 1fr; }
        .hotel-card .img-wrapper { height: 160px; }
    }
</style>

<div class="hotels-page">
    <div class="container">
        <div class="page-header" data-aos="fade-up">
            <h2>🏨 {{ __('messages.hotels_title') }}</h2>
            <p>{{ __('messages.hotels_subtitle') }}</p>
        </div>

        <div class="hotels-grid" data-aos="fade-up" data-aos-delay="100">
            @forelse($hotels as $hotel)
            <a href="{{ route('hotels.show', $hotel) }}" class="hotel-card">
                <div class="img-wrapper">
                    <img src="{{ asset('storage/' . $hotel->image_url) }}" 
                         alt="{{ $hotel->name }}"
                         onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text={{ urlencode($hotel->name) }}';"
                         loading="lazy">
                    <span class="badge-stars">{{ $hotel->getStarsDisplay() }}</span>
                </div>
                <div class="body">
                    <div class="name">{{ $hotel->name }}</div>
                    <div class="location"><i class="fas fa-map-marker-alt"></i> {{ $hotel->location }}</div>
                    <div class="amenities">
                        @if($hotel->has_wifi) <span>📶 {{ __('messages.hotel_wifi') }}</span> @endif
                        @if($hotel->has_parking) <span>🅿️ {{ __('messages.hotel_parking') }}</span> @endif
                        @if($hotel->has_restaurant) <span>🍽️ {{ __('messages.hotel_restaurant') }}</span> @endif
                        @if($hotel->has_pool) <span>🏊 {{ __('messages.hotel_pool') }}</span> @endif
                        @if($hotel->has_gym) <span>💪 {{ __('messages.hotel_gym') }}</span> @endif
                    </div>
                    <div class="bottom">
                        <span class="price">${{ number_format($hotel->price_per_night, 2) }} <small>/ {{ __('messages.hotel_per_night') }}</small></span>
                        <span class="btn-book">{{ __('messages.hotel_book_now') }}</span>
                    </div>
                </div>
            </a>
            @empty
            <div class="empty-state">
                <div class="icon">🏨</div>
                <p>{{ __('messages.hotels_empty') }}</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection