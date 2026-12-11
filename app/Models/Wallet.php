<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // ============================================================
    // ===== العلاقات =====
    // ============================================================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // ============================================================
    // ===== دوال المحفظة =====
    // ============================================================

    // ===== إيداع =====
    public function deposit($amount, $description = null)
    {
        $balanceBefore = $this->balance;
        $this->balance += $amount;
        $this->save();

        $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'deposit',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'description' => $description ?? 'إيداع في المحفظة',
            'reference' => 'DEP-' . strtoupper(uniqid()),
            'status' => 'completed',
        ]);

        return $this;
    }

    // ===== سحب/دفع =====
    public function withdraw($amount, $description = null)
    {
        if ($this->balance < $amount) {
            throw new \Exception('رصيد غير كافي');
        }

        $balanceBefore = $this->balance;
        $this->balance -= $amount;
        $this->save();

        $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'payment',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'description' => $description ?? 'دفع من المحفظة',
            'reference' => 'PAY-' . strtoupper(uniqid()),
            'status' => 'completed',
        ]);

        return $this;
    }

    // ===== استرداد =====
    public function refund($amount, $description = null)
    {
        $balanceBefore = $this->balance;
        $this->balance += $amount;
        $this->save();

        $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'refund',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'description' => $description ?? 'استرداد مبلغ',
            'reference' => 'REF-' . strtoupper(uniqid()),
            'status' => 'completed',
        ]);

        return $this;
    }

    // ===== التحقق من الرصيد =====
    public function hasBalance($amount)
    {
        return $this->balance >= $amount;
    }

    // ===== الحصول على الرصيد المنسق =====
    public function getFormattedBalance()
    {
        return number_format($this->balance, 2) . ' ' . $this->currency;
    }
}
