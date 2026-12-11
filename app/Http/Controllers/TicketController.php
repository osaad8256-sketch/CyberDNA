<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Ticket;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TicketController extends Controller
{
    // ===== عرض جميع تذاكر المستخدم =====
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->with('attraction')
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    // ===== صفحة إنشاء تذكرة جديدة =====
    public function create($attractionId)
    {
        $attraction = Attraction::findOrFail($attractionId);
        return view('tickets.create', compact('attraction'));
    }

    // ===== ✅ حفظ التذكرة (معدل) =====
    public function store(Request $request)
    {
        $request->validate([
            'attraction_id' => 'required|exists:attractions,id',
            'visit_date' => 'required|date|after:today',
            'visit_time' => 'nullable',
            'quantity' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:card,wallet', // ✅ جديد
        ]);

        $attraction = Attraction::findOrFail($request->attraction_id);
        $totalPrice = $attraction->price * $request->quantity;
        $user = Auth::user();

        // ===== CyberDNA Security Check =====
        $riskScore = $this->calculateRiskScore();
        $riskLevel = $this->getRiskLevel($riskScore);

        // تسجيل سجل الأمان
        SecurityLog::create([
            'user_id' => Auth::id(),
            'session_id' => Session::getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_type' => $this->getDeviceType($request->userAgent()),
            'browser' => $this->getBrowser($request->userAgent()),
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'behavior_data' => json_encode([
                'action' => 'booking_ticket',
                'attraction' => $attraction->name,
                'quantity' => $request->quantity,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
            ]),
            'is_suspicious' => $riskScore > 70,
            'action' => 'ticket_booking',
        ]);

        // إذا كان الخطر عالي، نطلب تحقق إضافي
        if ($riskScore > 70) {
            return redirect()->route('tickets.verify', ['attractionId' => $attraction->id])
                ->with('warning', '🛡️ تم اكتشاف نشاط غير معتاد! يرجى تأكيد هويتك.');
        }

        // ===== إنشاء التذكرة =====
        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'attraction_id' => $attraction->id,
            'ticket_reference' => Ticket::generateReference(),
            'qr_code' => Ticket::generateQRCode(),
            'visit_date' => $request->visit_date,
            'visit_time' => $request->visit_time ?? null,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'is_paid' => false,
            'is_used' => false,
        ]);

        // ===== ✅ الدفع حسب الطريقة المختارة =====
        if ($request->payment_method === 'wallet') {
            // ✅ الدفع من المحفظة
            return $this->payFromWallet($ticket);
        }

        // ✅ الدفع بالبطاقة
        return redirect()->route('tickets.payment', $ticket)
            ->with('success', '🎫 تم إنشاء التذكرة! يرجى إتمام الدفع.');
    }

    // ===== ✅ الدفع من المحفظة (جديد) =====
    private function payFromWallet(Ticket $ticket)
    {
        $user = Auth::user();
        $wallet = $user->getWallet();

        // ===== التحقق من الرصيد =====
        if (!$wallet->hasBalance($ticket->total_price)) {
            return redirect()->route('tickets.payment', $ticket)
                ->with('error', '❌ رصيد غير كافي في المحفظة. يرجى شحن المحفظة أو استخدام البطاقة.');
        }

        // ===== خصم المبلغ =====
        $wallet->withdraw($ticket->total_price, 'شراء تذكرة: ' . $ticket->attraction->name);

        // ===== تحديث التذكرة =====
        $ticket->update([
            'is_paid' => true,
            'status' => 'confirmed',
        ]);

        // ===== تسجيل في سجلات الأمان =====
        SecurityLog::create([
            'user_id' => $user->id,
            'session_id' => Session::getId(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'action' => 'wallet_payment',
            'risk_score' => 0,
            'risk_level' => 'low',
            'behavior_data' => json_encode([
                'ticket_id' => $ticket->id,
                'amount' => $ticket->total_price,
                'balance_after' => $wallet->balance,
            ]),
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', '✅ تم الدفع من المحفظة بنجاح! 🎫 تذكرتك جاهزة.');
    }

    // ===== صفحة الدفع =====
    public function payment(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $riskScore = $this->calculateRiskScore();
        $riskLevel = $this->getRiskLevel($riskScore);
        $walletBalance = Auth::user()->getWalletBalance();

        return view('tickets.payment', compact('ticket', 'riskScore', 'riskLevel', 'walletBalance'));
    }

    // ===== معالجة الدفع بالبطاقة =====
    public function processPayment(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        // محاكاة الدفع
        $ticket->update([
            'is_paid' => true,
            'status' => 'confirmed',
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', '✅ تم الدفع بنجاح! تذكرتك جاهزة.');
    }

    // ===== عرض التذكرة =====
    public function show(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }

    // ===== صفحة التحقق الأمني =====
    public function verify($attractionId)
    {
        $attraction = Attraction::findOrFail($attractionId);
        return view('tickets.verify', compact('attraction'));
    }

    // ===== تأكيد التحقق =====
    public function verifySubmit(Request $request)
    {
        $request->validate([
            'attraction_id' => 'required|exists:attractions,id',
            'verification_code' => 'required|string',
        ]);

        // التحقق من الكود (مبسط)
        if ($request->verification_code === '123456') {
            return redirect()->route('tickets.create', $request->attraction_id)
                ->with('success', '✅ تم تأكيد الهوية! يمكنك الآن حجز التذاكر.');
        }

        return back()->with('error', '❌ كود التحقق غير صحيح. يرجى المحاولة مرة أخرى.');
    }

    // ================================================================
    // ===== دوال CyberDNA لحساب المخاطر =====
    // ================================================================

    /**
     * حساب درجة المخاطر بناءً على سلوك المستخدم
     */
    private function calculateRiskScore()
    {
        $score = 0;
        $user = Auth::user();
        $lastLog = SecurityLog::where('user_id', $user->id)->latest()->first();

        // 1. تغيير الـ IP Address
        if ($lastLog && $lastLog->ip_address !== request()->ip()) {
            $score += 20;
        }

        // 2. تغيير الجهاز
        if ($lastLog && $lastLog->user_agent !== request()->userAgent()) {
            $score += 25;
        }

        // 3. وقت غير معتاد (من 5 صباحاً إلى 10 مساءً)
        $hour = now()->hour;
        if ($hour < 5 || $hour > 22) {
            $score += 15;
        }

        // 4. نشاط سريع (أكثر من 3 عمليات في 5 دقائق)
        $recentActivity = SecurityLog::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->count();
        if ($recentActivity > 3) {
            $score += 20;
        }

        // 5. محاولات فاشلة كثيرة
        $failedAttempts = SecurityLog::where('user_id', $user->id)
            ->where('action', 'failed_login')
            ->where('created_at', '>=', now()->subHours(1))
            ->count();
        if ($failedAttempts > 3) {
            $score += 20;
        }

        // الحد الأقصى 100%
        return min($score, 100);
    }

    /**
     * تحديد مستوى المخاطر بناءً على الدرجة
     */
    private function getRiskLevel($score)
    {
        if ($score >= 70) return 'critical';
        if ($score >= 50) return 'high';
        if ($score >= 25) return 'medium';
        return 'low';
    }

    /**
     * تحديد نوع الجهاز
     */
    private function getDeviceType($userAgent)
    {
        if (str_contains($userAgent, 'Mobile')) return 'Mobile';
        if (str_contains($userAgent, 'Tablet')) return 'Tablet';
        return 'Desktop';
    }

    /**
     * تحديد المتصفح
     */
    private function getBrowser($userAgent)
    {
        if (str_contains($userAgent, 'Chrome')) return 'Chrome';
        if (str_contains($userAgent, 'Firefox')) return 'Firefox';
        if (str_contains($userAgent, 'Safari')) return 'Safari';
        if (str_contains($userAgent, 'Edge')) return 'Edge';
        return 'Other';
    }
}
