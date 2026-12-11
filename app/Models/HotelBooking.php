<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hotel_id',
        'booking_reference',
        'check_in',
        'check_out',
        'rooms',
        'guests',
        'total_price',
        'status',
        'payment_method',
        'special_requests',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public static function generateReference()
    {
        return 'HB-' . strtoupper(uniqid());
    }

    public function getStatusLabel()
    {
        return match($this->status) {
            'confirmed' => '✅ مؤكد',
            'pending' => '⏳ قيد الانتظار',
            'cancelled' => '❌ ملغي',
            'completed' => '📋 مكتمل',
            default => '⏳ قيد الانتظار',
        };
    }
}