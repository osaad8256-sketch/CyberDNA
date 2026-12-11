<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'type',
        'purpose',
        'expires_at',
        'is_used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isValid()
    {
        return !$this->is_used && $this->expires_at->isFuture();
    }

    public static function generate($userId, $purpose = 'verification')
    {
        $code = rand(100000, 999999);

        return self::create([
            'user_id' => $userId,
            'code' => $code,
            'type' => 'email',
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
            'is_used' => false,
        ]);
    }

    public static function verify($userId, $code, $purpose = 'verification')
    {
        $otp = self::where('user_id', $userId)
            ->where('code', $code)
            ->where('purpose', $purpose)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();

        if ($otp) {
            $otp->is_used = true;
            $otp->save();
            return true;
        }

        return false;
    }
}
