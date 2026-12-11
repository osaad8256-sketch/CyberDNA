<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\SecurityLog;
use App\Models\BehaviorLog;
use App\Http\Controllers\Controller;

class SecurityController extends Controller
{
    public function index()
    {
        // ===== الإحصائيات الأساسية =====
        $totalUsers = User::count();
        $totalLogs = SecurityLog::count();
        $suspiciousLogs = SecurityLog::where('is_suspicious', true)->count();
        $criticalLogs = SecurityLog::where('risk_level', 'critical')->count();

        // ===== آخر السجلات (مع بيانات المستخدم) =====
        $recentLogs = SecurityLog::with('user')
            ->latest()
            ->take(20)
            ->get();

        return view('admin.security.index', compact(
            'totalUsers',
            'totalLogs',
            'suspiciousLogs',
            'criticalLogs',
            'recentLogs'
        ));
    }
}
