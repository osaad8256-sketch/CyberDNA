<?php

namespace App\Http\Controllers\Admin;

use App\Models\HotelBooking;
use App\Http\Controllers\Controller;

class HotelBookingController extends Controller
{
    public function index()
    {
        $bookings = HotelBooking::with(['user', 'hotel'])
            ->latest()
            ->paginate(20);
            
        return view('admin.hotel-bookings.index', compact('bookings'));
    }

    public function update(Request $request, HotelBooking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.hotel-bookings')
            ->with('success', '✅ تم تحديث حالة الحجز بنجاح');
    }
}