<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BehaviorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'page_visited',
        'action',
        'behavior_data',
        'risk_score',
        'is_suspicious',
        'mouse_movements',
        'keyboard_typing_speed',
        'scroll_depth',
        'time_on_page',
    ];

    protected $casts = [
        'behavior_data' => 'array',
        'mouse_movements' => 'array',
        'is_suspicious' => 'boolean',
        'risk_score' => 'integer',
        'scroll_depth' => 'integer',
        'time_on_page' => 'integer',
    ];

    // ===== العلاقات =====
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ===== دوال مساعدة =====
    public function getRiskLevelLabel()
    {
        if ($this->risk_score >= 70) return '🟢 منخفض';
        if ($this->risk_score >= 50) return '🟡 متوسط';
        if ($this->risk_score >= 30) return '🟠 عالي';
        return '🔴 حرج';
    }

    public function getRiskLevelColor()
    {
        if ($this->risk_score >= 70) return 'success';
        if ($this->risk_score >= 50) return 'warning';
        if ($this->risk_score >= 30) return 'danger';
        return 'danger';
    }

    public function scopeSuspicious($query)
    {
        return $query->where('is_suspicious', true);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
