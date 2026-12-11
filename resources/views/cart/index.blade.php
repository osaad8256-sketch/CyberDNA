@extends('layouts.app')

@section('title', __('messages.shop_cart') . ' - CyberHeritage')

@section('content')
<style>
    .cart-page {
        background: #f8f6f4;
        padding: 30px 0 50px;
        min-height: 80vh;
    }

    .cart-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .cart-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
    }
    .cart-header p {
        color: #999;
        font-size: 16px;
        margin: 0;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .cart-item:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }
    .cart-item img {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .cart-item .info { flex: 1; }
    .cart-item .info .name { font-weight: 700; font-size: 16px; color: #2d2d2d; }
    .cart-item .info .category { font-size: 13px; color: #999; }
    .cart-item .info .price { font-weight: 700; color: #c0392b; font-size: 16px; }
    .cart-item .quantity { display: flex; align-items: center; gap: 10px; }
    .cart-item .quantity input {
        width: 60px;
        padding: 6px 10px;
        border: 2px solid #e8e4e0;
        border-radius: 8px;
        text-align: center;
        font-size: 14px;
    }
    .cart-item .quantity input:focus {
        border-color: #c0392b;
        outline: none;
    }
    .cart-item .btn-remove {
        background: transparent;
        border: none;
        color: #e74c3c;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .cart-item .btn-remove:hover {
        transform: scale(1.1);
    }

    .cart-summary {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        margin-top: 20px;
    }
    .cart-summary .row-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .cart-summary .row-item:last-child {
        border-bottom: none;
    }
    .cart-summary .total {
        font-size: 22px;
        font-weight: 700;
        color: #c0392b;
        padding-top: 12px;
        border-top: 2px solid #ddd;
        margin-top: 8px;
        display: flex;
        justify-content: space-between;
    }

    .empty-cart {
        text-align: center;
        padding: 60px 0;
        color: #aaa;
    }
    .empty-cart .icon { font-size: 56px; opacity: 0.2; margin-bottom: 12px; }

    .btn-checkout {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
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
    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(39,174,96,0.25);
    }

    .btn-cyber {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    .btn-cyber:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 30px rgba(192,57,43,0.2);
        color: #fff;
    }

    @media (max-width: 768px) {
        .cart-item { flex-wrap: wrap; }
        .cart-item img { width: 60px; height: 60px; }
        .cart-item .quantity input { width: 50px; }
    }
    @media (max-width: 576px) {
        .cart-header h2 { font-size: 24px; }
        .cart-item { flex-direction: column; text-align: center; }
        .cart-item img { width: 80px; height: 80px; margin: 0 auto; }
        .cart-item .quantity { justify-content: center; }
    }
</style>

<div class="cart-page">
    <div class="container">
        <div class="cart-header">
            <h2>🛒 {{ __('messages.shop_cart') }}</h2>
            <p>{{ __('messages.cart_subtitle') }}</p>
        </div>

        @if(isset($cart) && $cart && $cart->items->count() > 0)
            <div id="cartItems">
                @foreach($cart->items as $item)
                <div class="cart-item" id="cart-item-{{ $item->id }}">
                    <img src="{{ asset('storage/' . $item->product->image_url) }}" 
                         alt="{{ $item->product->name }}"
                         onerror="this.src='https://via.placeholder.com/80x80?text={{ urlencode(substr($item->product->name, 0, 2)) }}'">
                    <div class="info">
                        <div class="name">{{ $item->product->name }}</div>
                        <div class="category">{{ $item->product->category }}</div>
                        <div class="price">${{ number_format($item->price, 2) }}</div>
                    </div>
                    <div class="quantity">
                        <input type="number" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                               onchange="updateCart({{ $item->id }}, this.value)">
                    </div>
                    <button class="btn-remove" onclick="removeFromCart({{ $item->id }})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                @endforeach
            </div>

            <div class="cart-summary">
                <div class="row-item">
                    <span>{{ __('messages.cart_items_count') }}</span>
                    <span>{{ $cart->getTotalItems() }}</span>
                </div>
                <div class="row-item">
                    <span>{{ __('messages.cart_subtotal') }}</span>
                    <span>${{ number_format($cart->getTotalPrice(), 2) }}</span>
                </div>
                <div class="total">
                    <span>{{ __('messages.cart_total') }}</span>
                    <span>${{ number_format($cart->getTotalPrice(), 2) }}</span>
                </div>

                <form method="POST" action="{{ route('cart.checkout') }}" id="checkoutForm">
                    @csrf
                    <input type="hidden" name="payment_method" value="wallet" id="paymentMethod">

                    <div class="mt-3">
                        <label class="form-label">{{ __('messages.cart_payment_method') }}</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input type="radio" name="payment_method_radio" value="wallet" id="payWallet" checked 
                                       onchange="document.getElementById('paymentMethod').value='wallet'">
                                <label for="payWallet">💰 {{ __('messages.cart_wallet') }}</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="payment_method_radio" value="card" id="payCard"
                                       onchange="document.getElementById('paymentMethod').value='card'">
                                <label for="payCard">💳 {{ __('messages.cart_card') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">{{ __('messages.cart_shipping_address') }}</label>
                        <input type="text" name="shipping_address" class="form-control" placeholder="{{ __('messages.cart_shipping_address_placeholder') }}" required>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">{{ __('messages.cart_city') }}</label>
                        <input type="text" name="shipping_city" class="form-control" placeholder="{{ __('messages.cart_city_placeholder') }}" required>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">{{ __('messages.cart_phone') }}</label>
                        <input type="text" name="shipping_phone" class="form-control" placeholder="{{ __('messages.cart_phone_placeholder') }}" required>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">{{ __('messages.cart_notes') }}</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="{{ __('messages.cart_notes_placeholder') }}"></textarea>
                    </div>

                    <button type="submit" class="btn-checkout mt-3">
                        <i class="fas fa-check-circle me-2"></i> {{ __('messages.shop_checkout') }}
                    </button>
                </form>
            </div>
        @else
            <div class="empty-cart">
                <div class="icon">🛒</div>
                <h5 style="color: #2d2d2d;">{{ __('messages.cart_empty') }}</h5>
                <p style="color: #888;">{{ __('messages.cart_empty_sub') }}</p>
                <a href="{{ route('products.index') }}" class="btn-cyber mt-2">
                    <i class="fas fa-shopping-bag me-2"></i> {{ __('messages.cart_explore') }}
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    function updateCart(itemId, quantity) {
        fetch(`/cart/${itemId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || '❌ {{ __('messages.cart_error') }}');
            }
        })
        .catch(() => alert('❌ {{ __('messages.cart_connection_error') }}'));
    }

    function removeFromCart(itemId) {
        if (!confirm('{{ __('messages.cart_remove_confirm') }}')) return;

        fetch(`/cart/${itemId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cart-item-' + itemId).remove();
                location.reload();
            } else {
                alert(data.message || '❌ {{ __('messages.cart_error') }}');
            }
        })
        .catch(() => alert('❌ {{ __('messages.cart_connection_error') }}'));
    }
</script>
@endsection