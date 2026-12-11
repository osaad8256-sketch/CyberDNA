<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\SecurityLog;
use App\Models\BehaviorLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('tickets')
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * ✅ عرض تفاصيل المستخدم (API)
     */
    public function details($id)
    {
        try {
            $user = User::with(['tickets', 'securityLogs'])->find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير موجود'
                ], 404);
            }

            // ===== حساب Trust Score =====
            $trustScore = 100;
            $lastSecurity = SecurityLog::where('user_id', $user->id)->latest()->first();
            if ($lastSecurity) {
                $trustScore = $lastSecurity->risk_score ?? 100;
            }

            // ===== آخر الأنشطة =====
            $recentActivities = BehaviorLog::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            // ===== آخر جهاز و IP =====
            $lastLog = SecurityLog::where('user_id', $user->id)->latest()->first();

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'security_level' => $user->security_level,
                    'email_verified_at' => $user->email_verified_at,
                    'created_at' => $user->created_at->toDateTimeString(),
                    'trust_score' => $trustScore,
                    'tickets_count' => $user->tickets->count(),
                    'security_logs_count' => $user->securityLogs->count(),
                    'last_activity' => $user->updated_at ? $user->updated_at->toDateTimeString() : null,
                    'last_ip' => $lastLog ? $lastLog->ip_address : null,
                    'last_device' => $lastLog ? $lastLog->device_type : null,
                    'recent_activities' => $recentActivities->map(function($activity) {
                        return [
                            'action' => $activity->action ?? 'زيارة صفحة',
                            'created_at' => $activity->created_at ? $activity->created_at->toDateTimeString() : now()->toDateTimeString(),
                        ];
                    }),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,admin,employee',
            'security_level' => 'required|in:low,medium,high',
        ]);

        $user->update([
            'role' => $request->role,
            'security_level' => $request->security_level,
        ]);

        return redirect()->route('admin.users')->with('success', '✅ تم تحديث بيانات المستخدم بنجاح!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', '❌ لا يمكنك حذف حسابك الخاص!');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', '✅ تم حذف المستخدم بنجاح!');
    }
}
