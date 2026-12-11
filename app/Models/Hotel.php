<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'description',
        'image_url',
        'price_per_night',
        'rating',
        'stars',
        'amenities',
        'rooms_available',
        'has_wifi',
        'has_parking',
        'has_restaurant',
        'has_pool',
        'has_gym',
        'is_active',
    ];

    protected $casts = [
        'amenities' => 'array',
        'price_per_night' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_active' => 'boolean',
        'has_wifi' => 'boolean',
        'has_parking' => 'boolean',
        'has_restaurant' => 'boolean',
        'has_pool' => 'boolean',
        'has_gym' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(HotelBooking::class);
    }

    public function getStarsDisplay()
    {
        return str_repeat('⭐', $this->stars);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}