<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'attraction'])
            ->latest()
            ->paginate(20);
            
        return view('admin.bookings.index', compact('bookings'));
    }
}