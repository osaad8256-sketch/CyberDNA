<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SecurityLog;
use App\Models\BehaviorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class CyberDNAController extends Controller
{
    // ===== لوحة التحكم الرئيسية =====
    public function dashboard()
    {
        $user = Auth::user();
        $trustScore = $this->calculateTrustScore($user);
        $riskLevel = $this->getRiskLevel($trustScore);
        $action = $this->getActionForScore($trustScore);

        // ===== إحصائيات =====
        $totalLogs = SecurityLog::where('user_id', $user->id)->count();
        $suspiciousCount = SecurityLog::where('user_id', $user->id)->where('is_suspicious', true)->count();
        $highRiskCount = SecurityLog::where('user_id', $user->id)->whereIn('risk_level', ['high', 'critical'])->count();
        $verifiedCount = SecurityLog::where('user_id', $user->id)->where('action', 'otp_verified')->count();
        $behaviorCount = BehaviorLog::where('user_id', $user->id)->count();

        // ===== آخر السلوكيات =====
        $recentBehaviors = BehaviorLog::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        // ===== آخر السجلات الأمنية =====
        $recentSecurityLogs = SecurityLog::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        // ===== تحليل السلوك =====
        $behaviorAnalysis = $this->analyzeBehavior($user);

        // ===== التوصيات =====
        $recommendations = $this->getRecommendations($user);

        return view('cyberdna.dashboard', compact(
            'user',
            'trustScore',
            'riskLevel',
            'action',
            'totalLogs',
            'suspiciousCount',
            'highRiskCount',
            'verifiedCount',
            'behaviorCount',
            'recentBehaviors',
            'recentSecurityLogs',
            'behaviorAnalysis',
            'recommendations'
        ));
    }

    // ===== تحليل السلوك =====
    private function analyzeBehavior($user)
    {
        $last7Days = BehaviorLog::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        $today = BehaviorLog::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->count();

        $averageDaily = $last7Days > 0 ? round($last7Days / 7) : 0;

        $mostVisited = BehaviorLog::where('user_id', $user->id)
            ->select('page_visited')
            ->groupBy('page_visited')
            ->orderByRaw('COUNT(*) DESC')
            ->first();

        return [
            'total_behavior' => $last7Days,
            'today_behavior' => $today,
            'average_daily' => $averageDaily,
            'most_visited' => $mostVisited ? $mostVisited->page_visited : 'لا يوجد',
            'is_active' => $today > 0,
            'activity_level' => $this->getActivityLevel($averageDaily),
        ];
    }

    private function getActivityLevel($average)
    {
        if ($average >= 20) return 'مرتفع جداً 🔥';
        if ($average >= 10) return 'مرتفع 📈';
        if ($average >= 5) return 'متوسط 📊';
        if ($average >= 1) return 'منخفض 📉';
        return 'خامل 🥱';
    }

    // ===== التوصيات الأمنية =====
    private function getRecommendations($user)
    {
        $recommendations = [];

        if (!$user->email_verified_at) {
            $recommendations[] = '📧 قم بتأكيد بريدك الإلكتروني لزيادة الـ Trust Score';
        }

        $lastOTP = SecurityLog::where('user_id', $user->id)
            ->where('action', 'otp_verified')
            ->latest()
            ->first();

        if (!$lastOTP) {
            $recommendations[] = '🔐 قم بتفعيل المصادقة الثنائية (2FA) لحماية حسابك';
        }

        $suspiciousCount = SecurityLog::where('user_id', $user->id)
            ->where('is_suspicious', true)
            ->count();

        if ($suspiciousCount > 5) {
            $recommendations[] = '⚠️ تم اكتشاف نشاط مشبوه متكرر. يرجى تغيير كلمة المرور';
        }

        $lastLogin = $user->last_login_at;
        if (!$lastLogin || $lastLogin->diffInDays(now()) > 30) {
            $recommendations[] = '🔑 قم بتحديث كلمة المرور بانتظام للحفاظ على أمان حسابك';
        }

        return $recommendations;
    }

    // ===== حساب Trust Score =====
    public function calculateTrustScore($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }

        $score = 100;
        $lastSecurity = SecurityLog::where('user_id', $user->id)->latest()->first();

        // IP تغير
        if ($lastSecurity && $lastSecurity->ip_address !== request()->ip()) {
            $score -= 15;
        }

        // جهاز جديد
        if ($lastSecurity && $lastSecurity->user_agent !== request()->userAgent()) {
            $score -= 20;
        }

        // وقت غير معتاد
        $hour = now()->hour;
        if ($hour >= 1 && $hour < 6) {
            $score -= 15;
        }

        // نشاط سريع
        $recentActivity = BehaviorLog::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMinutes(2))
            ->count();
        if ($recentActivity > 10) {
            $score -= 20;
        }

        // محاولات فاشلة
        $failedAttempts = SecurityLog::where('user_id', $user->id)
            ->where('action', 'failed_login')
            ->where('created_at', '>=', now()->subHours(1))
            ->count();
        if ($failedAttempts >= 3) {
            $score -= 20;
        }

        // إيجابيات
        if ($user->email_verified_at) {
            $score += 15;
        }

        $successfulBookings = SecurityLog::where('user_id', $user->id)
            ->where('action', 'booking_success')
            ->count();
        $score += min($successfulBookings * 2, 20);

        $otpSuccess = SecurityLog::where('user_id', $user->id)
            ->where('action', 'otp_verified')
            ->exists();
        if ($otpSuccess) {
            $score += 20;
        }

        return max(0, min(100, $score));
    }

    // ===== تحديد مستوى المخاطر =====
    public function getRiskLevel($score)
    {
        if ($score >= 70) return 'low';
        if ($score >= 50) return 'medium';
        if ($score >= 30) return 'high';
        return 'critical';
    }

    public function getRiskLevelLabel($level)
    {
        return match($level) {
            'low' => '🟢 منخفض',
            'medium' => '🟡 متوسط',
            'high' => '🟠 عالي',
            'critical' => '🔴 حرج',
            default => '⚪ غير معروف',
        };
    }

    public function getRiskLevelColor($level)
    {
        return match($level) {
            'low' => '#27ae60',
            'medium' => '#f39c12',
            'high' => '#e67e22',
            'critical' => '#e74c3c',
            default => '#95a5a6',
        };
    }

    // ===== الإجراء المناسب =====
    public function getActionForScore($score)
    {
        if ($score >= 70) {
            return [
                'action' => 'allow',
                'message' => '✅ سماح كامل',
                'icon' => '🟢',
                'color' => '#27ae60',
                'level' => 1,
                'title' => 'أمان عالي',
            ];
        } elseif ($score >= 50) {
            return [
                'action' => 'monitor',
                'message' => '📊 مراقبة',
                'icon' => '🟡',
                'color' => '#f39c12',
                'level' => 2,
                'title' => 'أمان متوسط',
            ];
        } elseif ($score >= 30) {
            return [
                'action' => 'verify',
                'message' => '🛡️ طلب تحقق',
                'icon' => '🟠',
                'color' => '#e67e22',
                'level' => 3,
                'title' => 'أمان مرتفع',
            ];
        } else {
            return [
                'action' => 'block',
                'message' => '🚫 منع العملية',
                'icon' => '🔴',
                'color' => '#e74c3c',
                'level' => 4,
                'title' => 'أمان حرج',
            ];
        }
    }

    // ===== صفحة التحقق =====
    public function showVerifyForm()
    {
        $score = session('cyberdna_score', 50);
        return view('cyberdna.verify', compact('score'));
    }

    // ===== صفحة الحظر =====
    public function showBlockedPage()
    {
        return view('cyberdna.blocked');
    }

    // ===== OTP =====
    public function showOtpForm()
    {
        $score = session('cyberdna_score', 50);
        return view('cyberdna.otp', compact('score'));
    }

    public function sendOtp(Request $request)
    {
        $user = Auth::user();
        $code = rand(100000, 999999);

        session(['otp_code' => $code]);
        session(['otp_expires' => now()->addMinutes(5)]);

        try {
            Mail::send('emails.otp', [
                'user' => $user,
                'code' => $code,
                'purpose' => 'cyberdna_verification',
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('🔐 كود التحقق - CyberDNA');
            });

            return response()->json([
                'success' => true,
                'message' => '📧 تم إرسال كود التحقق إلى بريدك الإلكتروني',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '❌ فشل إرسال البريد: ' . $e->getMessage(),
            ]);
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $sessionCode = session('otp_code');
        $expires = session('otp_expires');

        if (!$sessionCode || now()->gt($expires)) {
            return response()->json([
                'success' => false,
                'message' => '⏳ انتهت صلاحية الكود. يرجى طلب كود جديد.',
            ]);
        }

        if ($request->code != $sessionCode) {
            return response()->json([
                'success' => false,
                'message' => '❌ كود OTP غير صحيح.',
            ]);
        }

        session()->forget(['otp_code', 'otp_expires']);
        session(['otp_verified' => true]);

        $user = Auth::user();
        $newScore = $this->calculateTrustScore($user) + 20;
        $newScore = min(100, $newScore);

        SecurityLog::create([
            'user_id' => $user->id,
            'session_id' => Session::getId(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'device_type' => $this->getDeviceType(request()->userAgent()),
            'browser' => $this->getBrowser(request()->userAgent()),
            'risk_score' => $newScore,
            'risk_level' => $this->getRiskLevel($newScore),
            'action' => 'otp_verified',
            'is_suspicious' => false,
            'behavior_data' => json_encode([
                'previous_score' => session('cyberdna_score', 50),
                'new_score' => $newScore,
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ تم التحقق بنجاح!',
            'new_score' => $newScore,
            'redirect' => route('cyberdna.dashboard'),
        ]);
    }

    // ===== دوال مساعدة =====
    private function getDeviceType($userAgent)
    {
        if (str_contains($userAgent, 'Mobile')) return '📱 موبايل';
        if (str_contains($userAgent, 'Tablet')) return '📱 تابليت';
        return '💻 كمبيوتر';
    }

    private function getBrowser($userAgent)
    {
        if (str_contains($userAgent, 'Chrome')) return 'Chrome';
        if (str_contains($userAgent, 'Firefox')) return 'Firefox';
        if (str_contains($userAgent, 'Safari')) return 'Safari';
        if (str_contains($userAgent, 'Edge')) return 'Edge';
        return 'آخر';
    }
}
