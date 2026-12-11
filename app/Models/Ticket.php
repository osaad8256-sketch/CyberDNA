<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'attraction_id', 'ticket_reference', 'qr_code',
        'visit_date', 'visit_time', 'quantity', 'total_price',
        'status', 'is_paid', 'is_used', 'used_at'
    ];

    protected $casts = [
        'visit_date' => 'date',
        'total_price' => 'decimal:2',
        'is_paid' => 'boolean',
        'is_used' => 'boolean',
        'used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attraction()
    {
        return $this->belongsTo(Attraction::class);
    }

    public static function generateReference()
    {
        return 'TK-' . strtoupper(uniqid());
    }

    public static function generateQRCode()
    {
        return 'QR-' . strtoupper(uniqid());
    }
}
