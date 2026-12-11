<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_reference',
        'total_price',
        'status',
        'payment_method',
        'shipping_address',
        'shipping_city',
        'shipping_phone',
        'notes',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    // ===== العلاقات =====
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ===== توليد رقم الطلب =====
    public static function generateReference()
    {
        return 'ORD-' . strtoupper(uniqid());
    }

    // ===== حالة الطلب =====
    public function getStatusLabel()
    {
        return match($this->status) {
            'pending' => '⏳ قيد الانتظار',
            'confirmed' => '✅ مؤكد',
            'processing' => '🔄 جاري التجهيز',
            'shipped' => '🚚 تم الشحن',
            'delivered' => '📦 تم التوصيل',
            'cancelled' => '❌ ملغي',
            default => '⏳ قيد الانتظار',
        };
    }

    public function getPaymentMethodLabel()
    {
        return match($this->payment_method) {
            'wallet' => '💰 المحفظة',
            'card' => '💳 بطاقة',
            default => '💰 المحفظة',
        };
    }
}
