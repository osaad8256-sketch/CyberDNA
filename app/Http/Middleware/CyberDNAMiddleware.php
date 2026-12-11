<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CyberDNAController;

class CyberDNAMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $riskScore = CyberDNAController::calculateRiskScore($user);
        $riskLevel = CyberDNAController::getRiskLevel($riskScore);

        // تسجيل السلوك
        CyberDNAController::logSecurityAction('page_visit', $riskScore, $riskScore > 70);

        // إذا كان الخطر عالي، طلب تحقق إضافي
        if ($riskLevel === 'critical') {
            return redirect()->route('cyberdna.verify')
                ->with('warning', '🛡️ تم اكتشاف نشاط غير معتاد! يرجى تأكيد هويتك.');
        }

        return $next($request);
    }
}
