<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::where('is_active', true)->get();
        return view('hotels.index', compact('hotels'));
    }

    public function show(Hotel $hotel)
    {
        return view('hotels.show', compact('hotel'));
    }

    public function book(Request $request, Hotel $hotel)
    {
        $request->validate([
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'rooms' => 'required|integer|min:1|max:5',
            'guests' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:wallet,card',
        ]);

        $user = Auth::user();
        $nights = \Carbon\Carbon::parse($request->check_in)->diffInDays($request->check_out);
        $totalPrice = $hotel->price_per_night * $nights * $request->rooms;

        // ===== CyberDNA =====
        $riskScore = $this->calculateRiskScore();
        if ($riskScore > 70) {
            return redirect()->route('cyberdna.otp')
                ->with('warning', '🛡️ نشاط غير معتاد! يرجى تأكيد هويتك.');
        }

        // ===== الدفع =====
        if ($request->payment_method === 'wallet') {
            $wallet = $user->getWallet();
            if (!$wallet->hasBalance($totalPrice)) {
                return back()->with('error', '❌ رصيد غير كافي في المحفظة');
            }
            $wallet->withdraw($totalPrice, 'حجز فندق: ' . $hotel->name);
        }

        // ===== إنشاء الحجز =====
        $booking = HotelBooking::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'booking_reference' => HotelBooking::generateReference(),
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'rooms' => $request->rooms,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'payment_method' => $request->payment_method,
            'special_requests' => $request->special_requests,
        ]);

        // ===== تسجيل أمني =====
        SecurityLog::create([
            'user_id' => $user->id,
            'session_id' => Session::getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'action' => 'hotel_booking',
            'risk_score' => $riskScore,
            'behavior_data' => json_encode([
                'hotel' => $hotel->name,
                'booking_reference' => $booking->booking_reference,
                'total_price' => $totalPrice,
            ]),
        ]);

        return redirect()->route('hotels.my-bookings')
            ->with('success', '✅ تم حجز الفندق بنجاح! رقم الحجز: ' . $booking->booking_reference);
    }

    public function myBookings()
    {
        $bookings = HotelBooking::where('user_id', Auth::id())
            ->with('hotel')
            ->latest()
            ->paginate(10);
        return view('hotels.my-bookings', compact('bookings'));
    }

    /**
     * ✅ إلغاء حجز فندق
     */
    public function cancel(HotelBooking $booking)
    {
        // ===== التأكد من أن الحجز يخص المستخدم =====
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'غير مصرح لك بإلغاء هذا الحجز');
        }

        // ===== التأكد من أن الحجز قابل للإلغاء =====
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', '❌ لا يمكن إلغاء هذا الحجز');
        }

        // ===== تحديث حالة الحجز =====
        $booking->status = 'cancelled';
        $booking->save();

        return redirect()->route('hotels.my-bookings')
            ->with('success', '✅ تم إلغاء الحجز بنجاح');
    }

    private function calculateRiskScore()
    {
        $score = 0;
        $user = Auth::user();
        $lastLog = SecurityLog::where('user_id', $user->id)->latest()->first();

        if ($lastLog && $lastLog->ip_address !== request()->ip()) $score += 20;
        if ($lastLog && $lastLog->user_agent !== request()->userAgent()) $score += 25;
        $hour = now()->hour;
        if ($hour < 5 || $hour > 22) $score += 15;

        return min($score, 100);
    }
}