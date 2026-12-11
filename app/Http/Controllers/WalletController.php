<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\Ticket;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    // ============================================================
    // ===== عرض صفحة المحفظة =====
    // ============================================================
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->getWallet();
        $transactions = $wallet->transactions()->latest()->paginate(10);

        // إحصائيات
        $totalDeposits = $wallet->transactions()->where('type', 'deposit')->sum('amount');
        $totalPayments = $wallet->transactions()->where('type', 'payment')->sum('amount');
        $totalRefunds = $wallet->transactions()->where('type', 'refund')->sum('amount');

        return view('wallet.index', compact(
            'wallet',
            'transactions',
            'totalDeposits',
            'totalPayments',
            'totalRefunds'
        ));
    }

    // ============================================================
    // ===== إيداع رصيد (تجريبي) =====
    // ============================================================
    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10|max:1000',
        ]);

        $user = Auth::user();
        $wallet = $user->getWallet();

        // محاكاة إيداع ناجح
        $wallet->deposit($request->amount, 'إيداع تجريبي في المحفظة');

        // تسجيل في سجلات الأمان
        SecurityLog::create([
            'user_id' => $user->id,
            'session_id' => session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'action' => 'wallet_deposit',
            'risk_score' => 0,
            'risk_level' => 'low',
            'behavior_data' => json_encode([
                'amount' => $request->amount,
                'balance_after' => $wallet->balance,
            ]),
        ]);

        return redirect()->route('wallet.index')
            ->with('success', '💰 تم إيداع $' . number_format($request->amount, 2) . ' في محفظتك بنجاح!');
    }

    // ============================================================
    // ===== إضافة رصيد تجريبي سريع (للـDemo) =====
    // ============================================================
    public function quickAddBalance()
    {
        $user = Auth::user();
        $wallet = $user->getWallet();

        $wallet->deposit(200, 'إيداع تجريبي سريع ($200)');

        return redirect()->route('wallet.index')
            ->with('success', '💰 تم إضافة $200 تجريبي إلى محفظتك!');
    }

    // ============================================================
    // ===== ✅ الدفع من المحفظة (جديد) =====
    // ============================================================
    public function payFromWallet(Ticket $ticket)
    {
        $user = Auth::user();
        $wallet = $user->getWallet();

        // التحقق من ملكية التذكرة
        if ($ticket->user_id !== $user->id) {
            return back()->with('error', '❌ هذه التذكرة لا تعود لك.');
        }

        // التحقق من الرصيد
        if (!$wallet->hasBalance($ticket->total_price)) {
            return back()->with('error', '❌ رصيد غير كافي. يرجى شحن المحفظة.');
        }

        // سحب المبلغ
        $wallet->withdraw($ticket->total_price, 'شراء تذكرة: ' . $ticket->attraction->name);

        // تحديث التذكرة
        $ticket->update([
            'is_paid' => true,
            'status' => 'confirmed',
        ]);

        // تسجيل في سجلات الأمان
        SecurityLog::create([
            'user_id' => $user->id,
            'session_id' => session()->getId(),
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
}
