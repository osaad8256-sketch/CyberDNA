<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'risk_score',
        'risk_level',
        'behavior_data',
        'is_suspicious',
        'action',
        'location',
        'failed_attempts',
        'login_time',
        'logout_time',
    ];

    protected $casts = [
        'behavior_data' => 'array',
        'is_suspicious' => 'boolean',
        'risk_score' => 'integer',
        'failed_attempts' => 'integer',
        'login_time' => 'datetime',
        'logout_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRiskLevelLabel()
    {
        return match($this->risk_level) {
            'low' => '🟢 منخفض',
            'medium' => '🟡 متوسط',
            'high' => '🟠 عالي',
            'critical' => '🔴 حرج',
            default => '⚪ غير معروف',
        };
    }

    public function getDeviceIcon()
    {
        return match($this->device_type) {
            'Mobile' => '📱',
            'Tablet' => '📱',
            'Desktop' => '💻',
            default => '🖥️',
        };
    }

    public function getBrowserIcon()
    {
        return match($this->browser) {
            'Chrome' => '🌐',
            'Firefox' => '🦊',
            'Safari' => '🧭',
            'Edge' => '🔷',
            default => '🌐',
        };
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeLastDays($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
