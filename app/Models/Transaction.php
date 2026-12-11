<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'description',
        'reference',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    // ============================================================
    // ===== العلاقات =====
    // ============================================================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    // ============================================================
    // ===== دوال مساعدة =====
    // ============================================================
    public function getTypeLabel()
    {
        return match($this->type) {
            'deposit' => '💰 إيداع',
            'payment' => '💳 دفع',
            'refund' => '🔄 استرداد',
            default => '📋 معاملة',
        };
    }

    public function getTypeIcon()
    {
        return match($this->type) {
            'deposit' => '💰',
            'payment' => '💳',
            'refund' => '🔄',
            default => '📋',
        };
    }

    public function getStatusLabel()
    {
        return match($this->status) {
            'completed' => '✅ مكتمل',
            'pending' => '⏳ قيد الانتظار',
            'failed' => '❌ فشل',
            'cancelled' => '🚫 ملغي',
            default => '📋 غير معروف',
        };
    }

    public function getAmountFormatted()
    {
        $sign = $this->type === 'deposit' || $this->type === 'refund' ? '+' : '-';
        return $sign . number_format($this->amount, 2);
    }

    public function getAmountColor()
    {
        return match($this->type) {
            'deposit' => 'text-success',
            'payment' => 'text-danger',
            'refund' => 'text-warning',
            default => 'text-secondary',
        };
    }
}
