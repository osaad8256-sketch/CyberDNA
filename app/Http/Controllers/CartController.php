<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // ===== عرض السلة =====
    public function index()
    {
        $cart = $this->getCart();
        return view('cart.index', compact('cart'));
    }

    // ===== إضافة إلى السلة =====
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $product = Product::findOrFail($request->product_id);

        // ===== التحقق من المخزون =====
        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => '❌ الكمية المطلوبة غير متوفرة في المخزون',
            ], 422);
        }

        $cart = $this->getCart();

        // ===== البحث عن المنتج في السلة =====
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // ===== تحديث الكمية =====
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => '❌ الكمية المطلوبة غير متوفرة في المخزون',
                ], 422);
            }
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            // ===== إضافة منتج جديد =====
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => '✅ تم إضافة المنتج إلى السلة',
            'cart_total' => $cart->getTotalItems(),
        ]);
    }

    // ===== تحديث الكمية =====
    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $cartItem = CartItem::findOrFail($itemId);
        $product = Product::findOrFail($cartItem->product_id);

        if ($request->quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => '❌ الكمية غير متوفرة في المخزون',
            ], 422);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $cart = $this->getCart();

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث الكمية',
            'cart_total' => $cart->getTotalItems(),
            'total_price' => $cart->getTotalPrice(),
        ]);
    }

    // ===== حذف من السلة =====
    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cartItem->delete();

        $cart = $this->getCart();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف المنتج من السلة',
            'cart_total' => $cart->getTotalItems(),
            'total_price' => $cart->getTotalPrice(),
        ]);
    }

    // ===== تفريغ السلة =====
    public function clear()
    {
        $cart = $this->getCart();
        $cart->clear();

        return redirect()->route('cart.index')
            ->with('success', '🗑️ تم تفريغ السلة');
    }

    // ===== إتمام الطلب =====
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:wallet,card',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
            'shipping_phone' => 'required|string',
        ]);

        $user = Auth::user();
        $cart = $this->getCart();

        if ($cart->items->isEmpty()) {
            return back()->with('error', '❌ السلة فارغة');
        }

        $totalPrice = $cart->getTotalPrice();

        // ===== CyberDNA Security Check =====
        $riskScore = $this->calculateRiskScore();

        if ($riskScore > 70) {
            return redirect()->route('cyberdna.otp')
                ->with('warning', '🛡️ نشاط غير معتاد! يرجى تأكيد هويتك.');
        }

        // ===== الدفع =====
        if ($request->payment_method === 'wallet') {
            $wallet = $user->getWallet();
            if (!$wallet->hasBalance($totalPrice)) {
                return back()->with('error', '❌ رصيد غير كافي في المحفظة');
            }
            $wallet->withdraw($totalPrice, 'شراء منتجات من المتجر');
        }

        // ===== إنشاء الطلب =====
        $order = Order::create([
            'user_id' => $user->id,
            'order_reference' => Order::generateReference(),
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'payment_method' => $request->payment_method,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_phone' => $request->shipping_phone,
            'notes' => $request->notes,
        ]);

        // ===== نقل عناصر السلة إلى الطلب =====
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]);

            // ===== تحديث المخزون =====
            $product = Product::find($item->product_id);
            $product->stock -= $item->quantity;
            $product->save();
        }

        // ===== تفريغ السلة =====
        $cart->clear();

        // ===== تسجيل في سجلات الأمان =====
        SecurityLog::create([
            'user_id' => $user->id,
            'session_id' => Session::getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'action' => 'order_placed',
            'risk_score' => $riskScore,
            'behavior_data' => json_encode([
                'order_reference' => $order->order_reference,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
            ]),
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', '✅ تم إنشاء الطلب بنجاح! رقم الطلب: ' . $order->order_reference);
    }

    // ===== الحصول على السلة =====
    private function getCart()
    {
        $user = Auth::user();
        $sessionId = Session::getId();

        $cart = Cart::where('user_id', $user->id)
            ->orWhere('session_id', $sessionId)
            ->first();

        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $user->id,
                'session_id' => $sessionId,
            ]);
        }

        return $cart;
    }

    // ===== حساب Risk Score =====
    private function calculateRiskScore()
    {
        $score = 0;
        $user = Auth::user();
        $lastLog = SecurityLog::where('user_id', $user->id)->latest()->first();

        if ($lastLog && $lastLog->ip_address !== request()->ip()) {
            $score += 20;
        }
        if ($lastLog && $lastLog->user_agent !== request()->userAgent()) {
            $score += 25;
        }
        $hour = now()->hour;
        if ($hour < 5 || $hour > 22) {
            $score += 15;
        }

        return min($score, 100);
    }
}
