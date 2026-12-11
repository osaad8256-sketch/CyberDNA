<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Attraction;
use App\Models\Booking;
use App\Models\Order;
use App\Models\HotelBooking;
use App\Models\SecurityLog;
use App\Models\BehaviorLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================================================
        // ===== 1. الإحصائيات الأساسية =====
        // ============================================================
        
        // المستخدمين
        $totalUsers = User::count();
        $newUsersToday = User::whereDate('created_at', Carbon::today())->count();
        $newUsersWeek = User::whereDate('created_at', '>=', Carbon::now()->subDays(7))->count();
        $activeUsers = User::where('last_login_at', '>=', Carbon::now()->subDays(30))->count();
        
        // التذاكر
        $totalTickets = Ticket::count();
        $ticketsToday = Ticket::whereDate('created_at', Carbon::today())->count();
        $pendingTickets = Ticket::where('status', 'pending')->count();
        $confirmedTickets = Ticket::where('status', 'confirmed')->count();
        $cancelledTickets = Ticket::where('status', 'cancelled')->count();
        
        // الوجهات
        $totalAttractions = Attraction::where('is_active', true)->count();
        
        // الحجوزات
        $totalBookings = Booking::count();
        $bookingsToday = Booking::whereDate('created_at', Carbon::today())->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        
        // حجوزات الفنادق
        $totalHotelBookings = HotelBooking::count();
        $hotelBookingsToday = HotelBooking::whereDate('created_at', Carbon::today())->count();
        
        // الطلبات
        $totalOrders = Order::count();
        $ordersToday = Order::whereDate('created_at', Carbon::today())->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $confirmedOrders = Order::where('status', 'confirmed')->count();
        
        // الإيرادات
        $totalRevenue = Transaction::where('type', 'deposit')->sum('amount') - Transaction::where('type', 'payment')->sum('amount');
        $revenueToday = Transaction::where('type', 'deposit')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount') - Transaction::where('type', 'payment')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');
        
        $ticketRevenue = Ticket::where('is_paid', true)->sum('total_price');
        $orderRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
        $hotelRevenue = HotelBooking::where('status', '!=', 'cancelled')->sum('total_price');
        
        // ============================================================
        // ===== 2. الأمان =====
        // ============================================================
        $totalSecurityLogs = SecurityLog::count();
        $suspiciousLogs = SecurityLog::where('is_suspicious', true)->count();
        $criticalLogs = SecurityLog::where('risk_level', 'critical')->count();
        $highRiskLogs = SecurityLog::where('risk_level', 'high')->count();
        
        // ============================================================
        // ===== 3. آخر البيانات =====
        // ============================================================
        $recentTickets = Ticket::with(['user', 'attraction'])
            ->latest()
            ->take(10)
            ->get();
            
        $recentBookings = Booking::with(['user', 'attraction'])
            ->latest()
            ->take(10)
            ->get();
            
        $recentOrders = Order::with(['user'])
            ->latest()
            ->take(10)
            ->get();
            
        $recentHotelBookings = HotelBooking::with(['user', 'hotel'])
            ->latest()
            ->take(10)
            ->get();
            
        $recentUsers = User::latest()
            ->take(10)
            ->get();
            
        $recentSecurityLogs = SecurityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        // ============================================================
        // ===== 4. الرسوم البيانية =====
        // ============================================================
        
        // ===== 4.1 إحصائيات الأيام السبعة الأخيرة =====
        $chartDays = [];
        $chartTickets = [];
        $chartBookings = [];
        $chartOrders = [];
        $chartRevenue = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartDays[] = $date->format('d/m');
            
            $chartTickets[] = Ticket::whereDate('created_at', $date)->count();
            $chartBookings[] = Booking::whereDate('created_at', $date)->count();
            $chartOrders[] = Order::whereDate('created_at', $date)->count();
            
            $revenue = Transaction::where('type', 'deposit')
                ->whereDate('created_at', $date)
                ->sum('amount') - Transaction::where('type', 'payment')
                ->whereDate('created_at', $date)
                ->sum('amount');
            $chartRevenue[] = round($revenue, 2);
        }
        
        // ===== 4.2 توزيع التذاكر حسب الحالة =====
        $ticketStatusData = [
            'pending' => Ticket::where('status', 'pending')->count(),
            'confirmed' => Ticket::where('status', 'confirmed')->count(),
            'cancelled' => Ticket::where('status', 'cancelled')->count(),
        ];
        
        // ===== 4.3 توزيع المستخدمين حسب الدور =====
        $userRoles = [
            'admin' => User::where('role', 'admin')->count(),
            'user' => User::where('role', 'user')->count(),
            'employee' => User::where('role', 'employee')->count(),
        ];
        
        // ===== 4.4 الوجهات الأكثر حجزاً =====
        $topAttractions = Attraction::withCount('tickets')
            ->orderBy('tickets_count', 'desc')
            ->take(5)
            ->get();
            
        $topAttractionNames = $topAttractions->pluck('name')->toArray();
        $topAttractionCounts = $topAttractions->pluck('tickets_count')->toArray();
        
        // ============================================================
        // ===== 5. نسبة النمو =====
        // ============================================================
        $growthRate = 0;
        if ($totalUsers > 0 && $newUsersWeek > 0) {
            $growthRate = round(($newUsersWeek / $totalUsers) * 100, 1);
        }
        
        // ============================================================
        // ===== 6. تحليلات إضافية =====
        // ============================================================
        
        // عدد الزيارات اليوم
        $todayVisits = BehaviorLog::whereDate('created_at', Carbon::today())->count();
        $weekVisits = BehaviorLog::whereDate('created_at', '>=', Carbon::now()->subDays(7))->count();
        
        // المتوسط اليومي
        $avgDailyVisits = $weekVisits > 0 ? round($weekVisits / 7) : 0;
        
        // أكثر الصفحات زيارة
        $topPages = BehaviorLog::select('page_visited', DB::raw('count(*) as total'))
            ->groupBy('page_visited')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
            
        $topPageNames = $topPages->pluck('page_visited')->toArray();
        $topPageCounts = $topPages->pluck('total')->toArray();
        
        // متوسط وقت الجلسة (تقديري)
        $avgSessionTime = BehaviorLog::whereNotNull('time_on_page')->avg('time_on_page');
        $avgSessionTime = $avgSessionTime ? round($avgSessionTime / 60, 1) : 0;

        return view('admin.dashboard', compact(
            // الإحصائيات الأساسية
            'totalUsers',
            'newUsersToday',
            'newUsersWeek',
            'activeUsers',
            'totalTickets',
            'ticketsToday',
            'pendingTickets',
            'confirmedTickets',
            'cancelledTickets',
            'totalAttractions',
            'totalBookings',
            'bookingsToday',
            'pendingBookings',
            'confirmedBookings',
            'totalHotelBookings',
            'hotelBookingsToday',
            'totalOrders',
            'ordersToday',
            'pendingOrders',
            'confirmedOrders',
            'totalRevenue',
            'revenueToday',
            'ticketRevenue',
            'orderRevenue',
            'hotelRevenue',
            
            // الأمان
            'totalSecurityLogs',
            'suspiciousLogs',
            'criticalLogs',
            'highRiskLogs',
            
            // آخر البيانات
            'recentTickets',
            'recentBookings',
            'recentOrders',
            'recentHotelBookings',
            'recentUsers',
            'recentSecurityLogs',
            
            // الرسوم البيانية
            'chartDays',
            'chartTickets',
            'chartBookings',
            'chartOrders',
            'chartRevenue',
            'ticketStatusData',
            'userRoles',
            'topAttractionNames',
            'topAttractionCounts',
            
            // النمو
            'growthRate',
            
            // تحليلات إضافية
            'todayVisits',
            'weekVisits',
            'avgDailyVisits',
            'topPageNames',
            'topPageCounts',
            'avgSessionTime'
        ));
    }
}