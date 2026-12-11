@extends('layouts.app')

@section('title', __('messages.shop_title') . ' - CyberHeritage')

@section('content')
<style>
    .shop-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .shop-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .shop-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
    }
    .shop-header p {
        color: #999;
        font-size: 16px;
        margin: 0;
    }

    .filter-section {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 25px;
    }
    .filter-section .btn-filter {
        padding: 6px 18px;
        border-radius: 50px;
        border: 1px solid #e8e4e0;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        color: #888;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-section .btn-filter:hover {
        border-color: #c0392b;
        color: #c0392b;
    }
    .filter-section .btn-filter.active {
        background: #c0392b;
        color: #fff;
        border-color: #c0392b;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
    }

    .product-card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        transition: all 0.3s ease;
    }
    .product-card-link:hover {
        transform: translateY(-6px);
    }

    .product-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        position: relative;
        height: 100%;
    }
    .product-card:hover {
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
        border-color: rgba(192,57,43,0.06);
    }

    .product-card .img-wrapper {
        height: 200px;
        overflow: hidden;
        background: #f0ebe6;
        position: relative;
    }
    .product-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }
    .product-card:hover .img-wrapper img {
        transform: scale(1.04);
    }
    .product-card .img-wrapper .badge-stock {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        color: #fff;
    }
    .product-card .img-wrapper .badge-stock.in-stock { background: rgba(39,174,96,0.85); }
    .product-card .img-wrapper .badge-stock.low-stock { background: rgba(243,156,18,0.85); }
    .product-card .img-wrapper .badge-stock.out-of-stock { background: rgba(231,76,60,0.85); }

    .product-card .body {
        padding: 16px 18px 18px;
    }
    .product-card .body .category {
        font-size: 12px;
        color: #999;
        font-weight: 600;
    }
    .product-card .body .name {
        font-weight: 700;
        font-size: 16px;
        color: #2d2d2d;
        margin: 2px 0;
    }
    .product-card .body .origin {
        font-size: 13px;
        color: #888;
    }
    .product-card .body .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    .product-card .body .bottom .price {
        font-weight: 700;
        color: #c0392b;
        font-size: 18px;
    }
    .product-card .body .bottom .btn-add {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .product-card .body .bottom .btn-add:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(192,57,43,0.2);
    }
    .product-card .body .bottom .btn-add:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
    }

    .product-card .body .rating {
        font-size: 13px;
        color: #f39c12;
        margin-top: 4px;
    }

    .cart-badge {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 999;
        background: #c0392b;
        color: #fff;
        padding: 15px 20px;
        border-radius: 50px;
        box-shadow: 0 4px 20px rgba(192,57,43,0.3);
        text-decoration: none;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
    }
    .cart-badge:hover {
        transform: scale(1.05);
        color: #fff;
    }
    .cart-badge .count {
        background: rgba(255,255,255,0.2);
        padding: 2px 10px;
        border-radius: 50px;
        font-size: 13px;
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
        .shop-header h2 { font-size: 26px; }
        .products-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
    }
    @media (max-width: 576px) {
        .shop-header h2 { font-size: 22px; }
        .products-grid { grid-template-columns: 1fr; }
        .product-card .img-wrapper { height: 160px; }
        .cart-badge { padding: 12px 16px; font-size: 14px; bottom: 20px; right: 20px; }
    }
</style>

<div class="shop-page">
    <div class="container">
        <div class="shop-header" data-aos="fade-up">
            <h2>🛍️ {{ __('messages.shop_title') }}</h2>
            <p>{{ __('messages.shop_subtitle') }}</p>
        </div>

        {{-- ===== الفلاتر ===== --}}
        <div class="filter-section" data-aos="fade-up" data-aos-delay="100">
            <button class="btn-filter active" data-filter="all" onclick="filterProducts('all')">🌍 {{ __('messages.shop_all') }}</button>
            <button class="btn-filter" data-filter="تماثيل" onclick="filterProducts('تماثيل')">🏺 {{ __('messages.shop_statues') }}</button>
            <button class="btn-filter" data-filter="برديات" onclick="filterProducts('برديات')">📜 {{ __('messages.shop_papyrus') }}</button>
            <button class="btn-filter" data-filter="مشغولات فضية" onclick="filterProducts('مشغولات فضية')">💍 {{ __('messages.shop_silver') }}</button>
            <button class="btn-filter" data-filter="حرف يدوية" onclick="filterProducts('حرف يدوية')">🧺 {{ __('messages.shop_handicrafts') }}</button>
            <button class="btn-filter" data-filter="سبح ومجوهرات" onclick="filterProducts('سبح ومجوهرات')">📿 {{ __('messages.shop_beads') }}</button>
            <button class="btn-filter" data-filter="تحف" onclick="filterProducts('تحف')">🏛️ {{ __('messages.shop_antiques') }}</button>
        </div>

        {{-- ===== المنتجات ===== --}}
        <div class="products-grid" id="productsGrid" data-aos="fade-up" data-aos-delay="150">
            @forelse($products as $product)
            <a href="{{ route('products.show', $product) }}" class="product-card-link">
                <div class="product-card" 
                     data-category="{{ $product->category }}"
                     data-aos="fade-up"
                     data-aos-delay="{{ $loop->index * 30 }}">
                    
                    <div class="img-wrapper">
                        <img src="{{ asset('storage/' . $product->image_url) }}" 
                             alt="{{ $product->name }}"
                             onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text={{ urlencode($product->name) }}';"
                             loading="lazy">
                        <span class="badge-stock {{ $product->stock > 10 ? 'in-stock' : ($product->stock > 0 ? 'low-stock' : 'out-of-stock') }}">
                            {{ $product->stock > 10 ? '✅ ' . __('messages.shop_in_stock') : ($product->stock > 0 ? '⚠️ ' . __('messages.shop_low_stock') : '❌ ' . __('messages.shop_out_of_stock')) }}
                        </span>
                    </div>

                    <div class="body">
                        <div class="category">
                            @if($product->category == 'تماثيل') 🏺
                            @elseif($product->category == 'برديات') 📜
                            @elseif($product->category == 'مشغولات فضية') 💍
                            @elseif($product->category == 'حرف يدوية') 🧺
                            @elseif($product->category == 'سبح ومجوهرات') 📿
                            @elseif($product->category == 'تحف') 🏛️
                            @else 🛍️
                            @endif
                            {{ $product->category }}
                        </div>
                        <div class="name">{{ $product->name }}</div>
                        <div class="origin">🇪🇬 {{ $product->origin ?? __('messages.shop_egypt') }}</div>
                        <div class="rating">
                            <i class="fas fa-star"></i> {{ $product->rating ?? 4.5 }}
                            <span style="color:#aaa;font-size:12px;">({{ $product->reviews_count ?? 0 }})</span>
                        </div>
                        <div class="bottom">
                            <span class="price">${{ number_format($product->price, 2) }}</span>
                            <button class="btn-add" onclick="event.preventDefault(); event.stopPropagation(); addToCart({{ $product->id }})" 
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <i class="fas fa-cart-plus me-1"></i> {{ __('messages.shop_add') }}
                            </button>
                        </div>
                    </div>
                </div>
            </a>
            @empty
            <div class="empty-state">
                <div class="icon">🛍️</div>
                <p>{{ __('messages.shop_no_products') }}</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ===== زر السلة ===== --}}
@auth
<a href="{{ route('cart.index') }}" class="cart-badge">
    <i class="fas fa-shopping-cart"></i>
    {{ __('messages.shop_cart') }}
    <span class="count" id="cartCount">{{ $cart ? $cart->getTotalItems() : 0 }}</span>
</a>
@endauth

<script>
    // ===== الفلتر =====
    function filterProducts(category) {
        const items = document.querySelectorAll('.product-card');
        const buttons = document.querySelectorAll('.btn-filter');
        
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        items.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.closest('.product-card-link').style.display = 'block';
            } else {
                item.closest('.product-card-link').style.display = 'none';
            }
        });
    }

    // ===== إضافة إلى السلة =====
    function addToCart(productId) {
        const btn = event.target.closest('.btn-add');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>';

        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-check me-1"></i> {{ __('messages.shop_added') }}';
                btn.style.background = '#27ae60';
                
                const countEl = document.getElementById('cartCount');
                if (countEl) {
                    countEl.textContent = data.cart_total || 0;
                }
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = '';
                    btn.disabled = false;
                }, 2000);
            } else {
                alert(data.message || '❌ {{ __('messages.shop_error') }}');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(() => {
            alert('❌ {{ __('messages.shop_connection_error') }}');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
@endsection