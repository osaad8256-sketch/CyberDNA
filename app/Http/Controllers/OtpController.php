<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    /**
     * عرض صفحة إدخال الـ OTP
     */
    public function showForm(Request $request)
    {
        $purpose = $request->purpose ?? 'verification';
        $email = $request->email ?? Auth::user()->email;

        return view('otp.verify', compact('purpose', 'email'));
    }

    /**
     * إرسال كود OTP
     */
    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'purpose' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // حذف الأكواد القديمة
        OtpCode::where('user_id', $user->id)
            ->where('is_used', false)
            ->delete();

        // توليد كود جديد
        $otp = OtpCode::generate($user->id, $request->purpose);

        // إرسال البريد الإلكتروني
        try {
            Mail::send('emails.otp', [
                'user' => $user,
                'code' => $otp->code,
                'purpose' => $request->purpose,
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('🔐 كود التحقق - CyberHeritage');
            });

            return response()->json([
                'success' => true,
                'message' => '📧 تم إرسال كود التحقق إلى بريدك الإلكتروني',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '❌ فشل إرسال البريد الإلكتروني: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * التحقق من كود OTP
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
            'purpose' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // التحقق من الكود
        if (OtpCode::verify($user->id, $request->code, $request->purpose)) {
            // تسجيل نجاح التحقق
            session([
                'otp_verified' => true,
                'otp_purpose' => $request->purpose,
                'otp_email' => $request->email,
            ]);

            return response()->json([
                'success' => true,
                'message' => '✅ تم التحقق بنجاح!',
                'redirect' => $this->getRedirectUrl($request->purpose),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '❌ كود التحقق غير صحيح أو منتهي الصلاحية',
        ], 422);
    }

    /**
     * صفحة نجاح التحقق
     */
    public function success()
    {
        if (!session('otp_verified')) {
            return redirect()->route('home');
        }

        $purpose = session('otp_purpose');
        session()->forget(['otp_verified', 'otp_purpose', 'otp_email']);

        $message = match($purpose) {
            'payment' => '✅ تم تأكيد عملية الدفع بنجاح!',
            'password_reset' => '✅ تم تغيير كلمة المرور بنجاح!',
            default => '✅ تم تأكيد الهوية بنجاح!',
        };

        return view('otp.success', compact('message'));
    }

    /**
     * تحديد رابط التوجيه حسب الغرض
     */
    private function getRedirectUrl($purpose)
    {
        return match($purpose) {
            'payment' => route('otp.success'),
            'password_reset' => route('otp.success'),
            default => route('otp.success'),
        };
    }
}
