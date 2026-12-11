@extends('layouts.app')

@section('title', $product->name . ' - CyberHeritage')

@section('content')
<style>
    .product-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .product-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
    }

    .product-card .image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 16px;
    }

    .product-card .name {
        font-size: 28px;
        font-weight: 800;
        color: #2d2d2d;
        margin-bottom: 6px;
    }
    .product-card .category {
        font-size: 14px;
        color: #999;
        font-weight: 600;
    }
    .product-card .price {
        font-size: 32px;
        font-weight: 900;
        color: #c0392b;
        margin: 12px 0;
    }
    .product-card .description {
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        margin: 12px 0;
    }
    .product-card .meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        padding: 12px 0;
        border-top: 1px solid #f0f0f0;
        margin-top: 12px;
    }
    .product-card .meta .item {
        font-size: 14px;
        color: #888;
        padding: 8px 12px;
        background: #f8f6f4;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .product-card .meta .item strong {
        color: #2d2d2d;
    }

    .btn-add-cart {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 14px 40px;
        border-radius: 50px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(192,57,43,0.25);
    }
    .btn-add-cart:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
    }

    .related-title {
        font-size: 22px;
        font-weight: 700;
        color: #2d2d2d;
        margin: 30px 0 20px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }
    .related-card {
        background: #fff;
        border-radius: 14px;
        padding: 14px;
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .related-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }
    .related-card img {
        width: 100%;
        height: 140px;
        object-fit: cover;
        border-radius: 10px;
    }
    .related-card .r-name {
        font-weight: 600;
        color: #2d2d2d;
        margin: 8px 0 2px;
        font-size: 14px;
    }
    .related-card .r-price {
        font-weight: 700;
        color: #c0392b;
        font-size: 16px;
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

    @media (max-width: 768px) {
        .product-card .name { font-size: 22px; }
        .product-card .price { font-size: 26px; }
        .product-card .meta { grid-template-columns: 1fr; }
        .related-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); }
    }
    @media (max-width: 576px) {
        .product-card { padding: 20px; }
        .product-card .image { max-height: 250px; }
        .btn-add-cart { padding: 12px; font-size: 14px; }
    }
</style>

<div class="product-page">
    <div class="container">
        <div class="row g-4">
            {{-- ===== صورة المنتج ===== --}}
            <div class="col-md-6">
                <div class="product-card">
                    <img src="{{ asset('storage/' . $product->image_url) }}" 
                         alt="{{ $product->name }}"
                         class="image"
                         onerror="this.src='https://via.placeholder.com/600x400?text={{ urlencode($product->name) }}'">
                </div>
            </div>

            {{-- ===== معلومات المنتج ===== --}}
            <div class="col-md-6">
                <div class="product-card">
                    <div class="category">
                        @if($product->category == 'تماثيل') 🏺
                        @elseif($product->category == 'برديات') 📜
                        @elseif($product->category == 'مشغولات فضية') 💍
                        @elseif($product->category == 'حرف يدوية') 🧺
                        @elseif($product->category == 'سبح ومجوهرات') 📿
                        @else 🛍️
                        @endif
                        {{ $product->category }}
                    </div>

                    <div class="name">{{ $product->name }}</div>

                    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                        <span style="color:#f39c12;font-size:14px;">
                            <i class="fas fa-star"></i> {{ $product->rating ?? 4.5 }}
                        </span>
                        <span style="color:#aaa;font-size:13px;">
                            ({{ $product->reviews_count ?? 0 }} تقييم)
                        </span>
                        <span style="color:#aaa;font-size:13px;">|</span>
                        <span style="color:#888;font-size:13px;">
                            🇪🇬 {{ $product->origin ?? 'مصر' }}
                        </span>
                    </div>

                    <div class="price">${{ number_format($product->price, 2) }}</div>

                    <div class="description">{{ $product->description }}</div>

                    {{-- ===== تفاصيل إضافية ===== --}}
                    <div class="meta">
                        <div class="item">
                            <strong>📦 المخزون:</strong> 
                            @if($product->stock > 10)
                                <span style="color:#27ae60;">✅ متوفر ({{ $product->stock }})</span>
                            @elseif($product->stock > 0)
                                <span style="color:#f39c12;">⚠️ محدود ({{ $product->stock }})</span>
                            @else
                                <span style="color:#e74c3c;">❌ غير متوفر</span>
                            @endif
                        </div>
                        <div class="item">
                            <strong>🏺 المادة:</strong> 
                            <span>{{ $product->material ?? 'غير محدد' }}</span>
                        </div>
                        <div class="item">
                            <strong>📐 الأبعاد:</strong> 
                            <span>{{ $product->dimensions ?? 'غير محدد' }}</span>
                        </div>
                        <div class="item">
                            <strong>⚖️ الوزن:</strong> 
                            <span>{{ $product->weight ?? 'غير محدد' }}</span>
                        </div>
                        <div class="item">
                            <strong>🏛️ العصر:</strong> 
                            <span>{{ $product->era ?? 'غير محدد' }}</span>
                        </div>
                        <div class="item">
                            <strong>🇪🇬 بلد المنشأ:</strong> 
                            <span>{{ $product->origin ?? 'مصر' }}</span>
                        </div>
                    </div>

                    {{-- ===== زر الإضافة ===== --}}
                    <div class="row g-2 mt-3">
                        <div class="col-12">
                            <button class="btn-add-cart" onclick="addToCart({{ $product->id }})" 
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <i class="fas fa-cart-plus me-2"></i> 
                                {{ $product->stock > 0 ? 'أضف إلى السلة' : 'غير متوفر' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== منتجات مشابهة ===== --}}
        @if($relatedProducts->count() > 0)
            <div class="related-title">🔄 منتجات مشابهة</div>
            <div class="related-grid">
                @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related) }}" class="related-card">
                    <img src="{{ asset('storage/' . $related->image_url) }}" 
                         alt="{{ $related->name }}"
                         onerror="this.src='https://via.placeholder.com/200x140?text={{ urlencode(substr($related->name, 0, 2)) }}'">
                    <div class="r-name">{{ $related->name }}</div>
                    <div class="r-price">${{ number_format($related->price, 2) }}</div>
                </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ===== زر السلة ===== --}}
@auth
<a href="{{ route('cart.index') }}" class="cart-badge">
    <i class="fas fa-shopping-cart"></i>
    السلة
    <span class="count" id="cartCount">{{ $cart ? $cart->getTotalItems() : 0 }}</span>
</a>
@endauth

<script>
    function addToCart(productId) {
        const btn = event.target.closest('.btn-add-cart');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> جاري...';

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
                btn.innerHTML = '<i class="fas fa-check me-2"></i> تم الإضافة';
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
                alert(data.message || '❌ حدث خطأ');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(() => {
            alert('❌ حدث خطأ في الاتصال');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
@endsection