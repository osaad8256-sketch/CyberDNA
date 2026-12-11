<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Order;
use App\Models\HotelBooking;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ===== التذاكر =====
        $recentTickets = Ticket::where('user_id', $user->id)
            ->with('attraction')
            ->latest()
            ->take(5)
            ->get();

        $totalTickets = Ticket::where('user_id', $user->id)->count();
        $totalSpent = Ticket::where('user_id', $user->id)->where('is_paid', true)->sum('total_price');

        // ===== المنتجات (الطلبات) =====
        $recentOrders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalOrderSpent = Order::where('user_id', $user->id)->sum('total_price');

        // ===== حجوزات الفنادق =====
        $recentHotelBookings = HotelBooking::where('user_id', $user->id)
            ->with('hotel')
            ->latest()
            ->take(5)
            ->get();

        $totalHotelBookings = HotelBooking::where('user_id', $user->id)->count();
        $totalHotelSpent = HotelBooking::where('user_id', $user->id)->sum('total_price');

        // ===== المحفظة =====
        $wallet = $user->getWallet();
        $walletBalance = $wallet ? $wallet->balance : 0;

        // ===== نقاط الولاء =====
        $loyaltyPoints = $user->loyalty_points ?? 0;

        return view('dashboard', compact(
            'user',
            'recentTickets',
            'totalTickets',
            'totalSpent',
            'recentOrders',
            'totalOrders',
            'totalOrderSpent',
            'recentHotelBookings',
            'totalHotelBookings',
            'totalHotelSpent',
            'walletBalance',
            'loyaltyPoints'
        ));
    }

    public function loyalty()
    {
        $user = Auth::user();
        return view('loyalty', compact('user'));
    }
}