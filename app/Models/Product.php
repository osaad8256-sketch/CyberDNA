<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image_url',
        'price',
        'category',
        'origin',
        'stock',
        'weight',
        'dimensions',
        'material',
        'era',
        'rating',
        'reviews_count',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'weight' => 'string', // ✅ غيرنا من decimal إلى string
        'rating' => 'decimal:1',
        'is_active' => 'boolean',
    ];

    // ===== العلاقات =====
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ===== دوال مساعدة =====
    public function getFormattedPrice()
    {
        return '$' . number_format($this->price, 2);
    }

    public function getStockStatus()
    {
        if ($this->stock > 10) return '🟢 متوفر';
        if ($this->stock > 0) return '🟡 محدود';
        return '🔴 غير متوفر';
    }

    public function getCategoryIcon()
    {
        return match($this->category) {
            'تماثيل' => '🏺',
            'برديات' => '📜',
            'مشغولات فضية' => '💍',
            'لوحات' => '🎨',
            'حرف يدوية' => '🧺',
            'سبح ومجوهرات' => '📿',
            'تحف' => '🏛️',
            default => '🛍️',
        };
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}