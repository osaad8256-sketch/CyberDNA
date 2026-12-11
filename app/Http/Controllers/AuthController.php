<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // ===== صفحة تسجيل الدخول =====
    public function showLogin()
    {
        return view('auth.login');
    }

    // ===== صفحة التسجيل =====
    public function showRegister()
    {
        return view('auth.register');
    }

    // ===== معالجة التسجيل =====
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'security_level' => 'medium',
        ]);

        // ===== إرسال كود التحقق =====
        $this->sendVerificationCode($user);

        // ===== تسجيل الدخول المؤقت =====
        Auth::login($user);

        // ===== التوجيه لصفحة التحقق =====
        return redirect()->route('verify.email')
            ->with('success', '📧 تم إرسال كود التحقق إلى بريدك الإلكتروني');
    }

    // ===== معالجة تسجيل الدخول =====
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // ===== لو البريد مش مؤكد =====
            if (!$user->hasVerifiedEmail()) {
                // إرسال كود جديد
                $this->sendVerificationCode($user);

                // تسجيل خروج
                Auth::logout();

                // توجيه لصفحة التحقق
                return redirect()->route('verify.email')
                    ->with('error', '⚠️ يرجى تأكيد بريدك الإلكتروني أولاً. تم إرسال كود جديد.');
            }

            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ]);
    }

    // ===== تسجيل الخروج =====
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // ===== إرسال كود التحقق =====
    private function sendVerificationCode($user)
    {
        $code = rand(100000, 999999);

        // ===== طباعة الكود في التيرمينال للتجربة =====
        \Log::info('🔐 كود التحقق للمستخدم ' . $user->email . ': ' . $code);

        // ===== تخزين الكود في الجلسة =====
        session(['verification_code' => $code]);
        session(['verification_email' => $user->email]);

        // ===== إرسال البريد الإلكتروني =====
        try {
            Mail::send('emails.verification', [
                'user' => $user,
                'code' => $code
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('🔐 كود التحقق - CyberDNA');
            });

            return true;
        } catch (\Exception $e) {
            // لو فشل الإرسال، نخزن الكود مؤقتاً
            return false;
        }
    }

    // ===== صفحة التحقق =====
    public function showVerifyForm()
    {
        // لو المستخدم مؤكد فعلاً، يروح للداشبورد
        if (Auth::check() && Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify');
    }

    // ===== معالجة التحقق =====
    public function verify(Request $request)
    {
        $request->validate([
            'verification_code' => 'required|string|size:6',
        ]);

        $sessionCode = session('verification_code');
        $sessionEmail = session('verification_email');

        if (!$sessionCode || !$sessionEmail) {
            return back()->with('error', '⚠️ انتهت صلاحية الجلسة. يرجى طلب كود جديد.');
        }

        if ($request->verification_code != $sessionCode) {
            return back()->with('error', '❌ كود التحقق غير صحيح.');
        }

        // تأكيد البريد الإلكتروني
        $user = User::where('email', $sessionEmail)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();

            // مسح الجلسة
            session()->forget(['verification_code', 'verification_email']);

            // تسجيل الدخول
            Auth::login($user);

            return redirect()->route('dashboard')
                ->with('success', '✅ تم تأكيد بريدك الإلكتروني بنجاح!');
        }

        return back()->with('error', '❌ حدث خطأ، يرجى المحاولة مرة أخرى.');
    }

    // ===== إعادة إرسال كود التحقق =====
    public function resendVerification()
    {
        $user = Auth::user();

        if (!$user) {
            // لو مش مسجل دخول، خذ الإيميل من الجلسة
            $email = session('verification_email');
            if ($email) {
                $user = User::where('email', $email)->first();
            }
        }

        if (!$user) {
            return redirect()->route('login')
                ->with('error', '⚠️ يرجى تسجيل الدخول أولاً.');
        }

        $this->sendVerificationCode($user);

        return back()->with('success', '📧 تم إرسال كود تحقق جديد إلى بريدك الإلكتروني.');
    }
}
