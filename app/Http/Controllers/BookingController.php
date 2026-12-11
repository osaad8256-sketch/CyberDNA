<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'destination' => 'required|string',
            'visit_date' => 'required|date',
            'guests' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
        ]);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'booking_reference' => 'BK-' . strtoupper(uniqid()),
            'destination' => $request->destination,
            'visit_date' => $request->visit_date,
            'guests' => $request->guests,
            'total_price' => $request->total_price,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'تم إنشاء الحجز بنجاح!');
    }
}
