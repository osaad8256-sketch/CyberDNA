<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'description',
        'image_url',
        'price',
        'rating',
        'type',
        'category',
        'opening_hours',
        'has_wheelchair_access',
        'is_active',
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'price' => 'decimal:2',
        'rating' => 'decimal:1',
        'has_wheelchair_access' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAccessible($query)
    {
        return $query->where('has_wheelchair_access', true);
    }
}
