<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'start_date', 'end_date',
        'budget', 'attractions', 'hotels', 'transportation', 'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'attractions' => 'array',
        'hotels' => 'array',
        'transportation' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTotalCost()
    {
        $total = 0;
        if ($this->attractions) {
            foreach ($this->attractions as $attraction) {
                $total += $attraction['price'] ?? 0;
            }
        }
        if ($this->hotels) {
            foreach ($this->hotels as $hotel) {
                $total += $hotel['price'] ?? 0;
            }
        }
        if ($this->transportation) {
            foreach ($this->transportation as $transport) {
                $total += $transport['price'] ?? 0;
            }
        }
        return $total;
    }
}
