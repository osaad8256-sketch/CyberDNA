<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'security_level',
        'loyalty_points',
        'behavioral_signature',
        'last_login_at',
        'last_login_ip',
        'email_verified_at',
        'is_locked',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'loyalty_points' => 'integer',
            'is_locked' => 'boolean',
        ];
    }

    // ============================================================
    // ===== العلاقات =====
    // ============================================================

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function securityLogs()
    {
        return $this->hasMany(SecurityLog::class);
    }

    public function behaviorLogs()
    {
        return $this->hasMany(BehaviorLog::class);
    }

    public function otpCodes()
    {
        return $this->hasMany(OtpCode::class);
    }

    // ===== علاقات المحفظة =====
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // ============================================================
    // ===== دوال المساعدة =====
    // ============================================================

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isEmployee()
    {
        return $this->role === 'employee';
    }

    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    public function getTotalTickets()
    {
        return $this->tickets()->count();
    }

    public function getTotalSpent()
    {
        return $this->tickets()->where('is_paid', true)->sum('total_price');
    }

    // ===== ✅ دوال المحفظة (معدلة) =====
    public function getWalletBalance()
    {
        if (!$this->wallet) {
            // إنشاء محفظة إذا لم تكن موجودة
            $wallet = Wallet::create([
                'user_id' => $this->id,
                'balance' => 0,
                'currency' => 'EGP',
                'is_active' => true,
            ]);
            return $wallet->balance;
        }
        return $this->wallet->balance;
    }

    public function getWallet()
    {
        if (!$this->wallet) {
            return Wallet::create([
                'user_id' => $this->id,
                'balance' => 0,
                'currency' => 'EGP',
                'is_active' => true,
            ]);
        }
        return $this->wallet;
    }

    // ============================================================
    // ===== دوال الأمان (CyberDNA) =====
    // ============================================================

    public function getSecurityRiskLevel()
    {
        $lastLog = $this->securityLogs()->latest()->first();
        return $lastLog ? $lastLog->risk_level : 'low';
    }

    public function getSecurityRiskScore()
    {
        $lastLog = $this->securityLogs()->latest()->first();
        return $lastLog ? $lastLog->risk_score : 0;
    }

    public function getSecurityRiskColor()
    {
        $level = $this->getSecurityRiskLevel();
        return match($level) {
            'low' => 'rgba(39,174,96,0.2)',
            'medium' => 'rgba(243,156,18,0.2)',
            'high' => 'rgba(230,126,34,0.2)',
            'critical' => 'rgba(231,76,60,0.2)',
            default => 'rgba(39,174,96,0.2)',
        };
    }

    public function getSecurityRiskLabel()
    {
        $level = $this->getSecurityRiskLevel();
        $score = $this->getSecurityRiskScore();
        return match($level) {
            'low' => '🟢 منخفض - ' . $score . '%',
            'medium' => '🟡 متوسط - ' . $score . '%',
            'high' => '🟠 عالي - ' . $score . '%',
            'critical' => '🔴 حرج - ' . $score . '%',
            default => '🟢 منخفض - ' . $score . '%',
        };
    }
}
