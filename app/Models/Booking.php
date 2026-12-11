<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'attraction_id',
        'booking_reference',
        'visit_date',
        'visit_time',
        'guests',
        'total_price',
        'status',
        'special_requests',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'visit_time' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    // ===== العلاقات =====
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ===== ✅ أضف العلاقة دي =====
    public function attraction()
    {
        return $this->belongsTo(Attraction::class);
    }

    public static function generateReference()
    {
        return 'BK-' . strtoupper(uniqid());
    }
}